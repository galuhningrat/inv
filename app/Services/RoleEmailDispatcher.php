<?php

namespace App\Services;

use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\BorrowingEvent;
use App\Models\EmailNotificationLog;
use App\Models\IntangibleAsset;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Throwable;

class RoleEmailDispatcher
{
    public function __construct(private readonly EmailJobEnqueuer $enqueuer) {}

    public function assetRequestPending(AssetRequest $request): void
    {
        $this->dispatchToRoles(
            $request, ['PJ Pengadaan'], 'request_pending', 'request_pending', (string) $request->id,
            'Pengajuan baru menunggu verifikasi', 'Ada pengajuan barang atau jasa yang menunggu pemeriksaan.',
        );
    }

    public function assetRequestVerified(AssetRequest $request, string|int $transitionId): void
    {
        $this->dispatchToRoles(
            $request, ['Rektor'], 'request_verified', 'request_verified', (string) $transitionId,
            'Pengajuan menunggu keputusan', 'Pengajuan telah diverifikasi dan menunggu keputusan berikutnya.',
        );
    }

    public function assetRequestRequesterDecision(
        AssetRequest $request,
        string|int $transitionId,
        string $decision,
        ?string $itemName = null,
    ): void {
        $requester = $request->requester;
        if (! $requester) {
            return;
        }

        $title = match ($decision) {
            'rejected' => 'Keputusan pengajuan: ditolak',
            'deferred' => 'Keputusan pengajuan: ditangguhkan',
            default => 'Pengajuan memerlukan tindak lanjut',
        };
        $summary = $itemName
            ? "Keputusan untuk item {$itemName} telah dicatat. Buka SINADAS untuk melihat alasan dan tindak lanjut."
            : 'Keputusan atas pengajuan telah dicatat. Buka SINADAS untuk melihat alasan dan tindak lanjut.';

        $this->dispatchToUsers(
            $request, new EloquentCollection([$requester]), 'request_'.$decision, 'requests', (string) $transitionId,
            $title, $summary,
        );
    }

    public function assetRequestApprovedForDisbursement(AssetRequest $request, string|int $transitionId): void
    {
        $this->dispatchToRoles(
            $request, ['Keuangan'], 'request_approved_for_disbursement', 'request_approved', (string) $transitionId,
            'Pengajuan disetujui dan menunggu pencairan', 'Ada pengajuan yang telah disetujui dan menunggu proses pencairan.',
        );
    }

    public function assetRequestDisbursed(AssetRequest $request, string|int $transitionId): void
    {
        $this->dispatchToRoles(
            $request, ['PJ Pengadaan', 'Sarpras'], 'request_disbursed', 'request_disbursed', (string) $transitionId,
            'Dana pengajuan telah cair', 'Dana pengajuan telah dicairkan dan proses pengadaan dapat dilanjutkan.',
        );
    }

    public function borrowingTransition(Borrowing $borrowing, BorrowingEvent $event): void
    {
        $borrowing->loadMissing(['items', 'requesterUnit', 'requester']);
        [$title, $summary] = $this->borrowingMessage($borrowing, $event);
        if ($title === null) {
            return;
        }

        if ($event->event === 'SARPRAS_FORWARDED') {
            if ($borrowing->status === 'Menunggu Persetujuan Kalab/Aslab') {
                $this->dispatchToBorrowingKalabs($borrowing, $event, $title, $summary);
            } else {
                $this->dispatchToBorrowingRoles($borrowing, $event, ['Rektor'], $title, $summary);
            }

            return;
        }

        if (in_array($event->event, ['REQUESTED', 'RESUBMITTED'], true)) {
            $this->dispatchToBorrowingRoles($borrowing, $event, ['Sarpras'], $title, $summary);
            return;
        }

        if ($event->event === 'KALAB_CLEARED') {
            $this->dispatchToBorrowingRoles($borrowing, $event, ['Rektor'], $title, $summary);
            return;
        }

        if (in_array($event->event, ['REKTOR_APPROVED', 'REKTOR_REJECTED'], true)) {
            $recipients = collect([$borrowing->requester]);
            if ($event->event === 'REKTOR_APPROVED') {
                $recipients = $recipients->merge($this->borrowingRoleRecipients($borrowing, ['Sarpras']));
            }
            $this->dispatchToBorrowingUsers($borrowing, $event, $recipients, $title, $summary);
            return;
        }

        if ($event->event === 'ASSETS_RETURNED'
            && $borrowing->status === 'Proses Pengembalian'
            && blank($event->notes)) {
            return;
        }

        if (in_array($event->event, ['RETURNED_FOR_REVISION', 'KALAB_REJECTED', 'HANDED_OVER', 'COMPENSATION_DECIDED', 'ACADEMIC_SANCTION_UPDATED', 'CLOSED'], true)) {
            $recipients = collect([$borrowing->requester]);
            if ($event->event === 'CLOSED'
                || (in_array($event->event, ['COMPENSATION_DECIDED', 'ACADEMIC_SANCTION_UPDATED'], true) && $borrowing->status === 'Selesai')) {
                $recipients = $recipients->merge($this->borrowingRoleRecipients($borrowing, ['Sarpras']));
            }
            $this->dispatchToBorrowingUsers($borrowing, $event, $recipients, $title, $summary);
            return;
        }

        if ($event->event === 'CANCELLED') {
            $this->dispatchToBorrowingRoles($borrowing, $event, ['Sarpras'], $title, $summary);
            return;
        }

        if ($event->event === 'ASSETS_RETURNED') {
            $recipients = collect([$borrowing->requester]);
            if (in_array($borrowing->status, ['Perlu Tindak Lanjut', 'Proses Pengembalian'], true)) {
                $recipients = $recipients->merge($this->borrowingRoleRecipients($borrowing, ['Sarpras']));
            }
            $this->dispatchToBorrowingUsers($borrowing, $event, $recipients, $title, $summary);
        }
    }

    public function maintenanceTransition(Maintenance $maintenance, string $event, string|int $transitionId): void
    {
        $maintenance->loadMissing(['asset.unit', 'recorder', 'incident']);
        $title = match ($event) {
            'created' => $maintenance->type === 'Emergensi' ? 'Laporan emergency baru' : 'Tiket pemeliharaan baru',
            'verified' => $maintenance->status === 'Diterima' ? 'Tiket pemeliharaan diterima' : 'Tiket pemeliharaan ditolak',
            'emergency_confirmed' => 'Emergency terkonfirmasi',
            'emergency_activated' => 'Respons emergency diaktifkan',
            'status_changed' => 'Status pemeliharaan diperbarui',
            'emergency_review' => 'Laporan emergency menunggu keputusan',
            'emergency_decided' => 'Keputusan emergency dicatat',
            default => null,
        };
        if ($title === null) {
            return;
        }

        $summary = match ($event) {
            'created' => $maintenance->type === 'Emergensi'
                ? 'Laporan emergency menunggu konfirmasi unit terkait.'
                : 'Tiket pemeliharaan baru menunggu verifikasi.',
            'verified' => $maintenance->status === 'Diterima'
                ? 'Tiket diterima dan dapat ditindaklanjuti sesuai kewenangan.'
                : 'Tiket pemeliharaan tidak diterima. Buka SINADAS untuk melihat catatan.',
            'emergency_confirmed' => 'Unit telah mengonfirmasi insiden; respons Sarpras diperlukan.',
            'emergency_activated' => 'Respons darurat telah diaktifkan dan memerlukan penanganan.',
            'emergency_review' => 'Laporan penanganan emergency menunggu keputusan pimpinan.',
            'emergency_decided' => 'Keputusan atas laporan emergency telah dicatat.',
            default => 'Status tiket pemeliharaan berubah menjadi '.$maintenance->status.'.',
        };

        $details = array_filter([
            'Nomor tiket' => $maintenance->maintenance_id,
            'Jenis' => $maintenance->type,
            'Aset' => $maintenance->asset?->batch?->name ?? $maintenance->asset?->asset_id,
            'Unit' => $maintenance->asset?->unit?->name,
            'Status' => $maintenance->status,
            'Tanggal' => $maintenance->maintenance_date?->format('d-m-Y'),
        ], fn ($value): bool => filled($value));
        $recipients = collect();

        if ($event === 'created' && $maintenance->type === 'Emergensi') {
            $recipients = $this->maintenanceRoleRecipients($maintenance, ['Kalab', 'Kaprodi', 'Sarpras', 'Admin'], 'confirmEmergency');
        } elseif ($event === 'created') {
            $recipients = $this->maintenanceRoleRecipients($maintenance, ['Kalab', 'Kaprodi', 'Sarpras', 'Admin'], 'verify');
        } elseif ($event === 'verified') {
            $recipients = $maintenance->status === 'Diterima'
                ? $this->maintenanceRoleRecipients($maintenance, ['Sarpras', 'Admin', 'Tim Pemeliharaan', 'Kalab', 'Kaprodi'], 'update')
                : collect([$maintenance->recorder]);
        } elseif ($event === 'emergency_confirmed') {
            $recipients = $this->maintenanceRoleRecipients($maintenance, ['Sarpras', 'Admin'], 'activateEmergency');
        } elseif ($event === 'emergency_activated') {
            $recipients = $this->maintenanceRoleRecipients($maintenance, ['Tim Pemeliharaan'], 'view');
        } elseif ($event === 'emergency_review') {
            $recipients = $this->maintenanceRoleRecipients($maintenance, ['Rektor'], 'decideEmergency');
        } elseif ($event === 'emergency_decided') {
            $recipients = collect([$maintenance->recorder])->merge(
                $this->maintenanceRoleRecipients($maintenance, ['Sarpras', 'Admin', 'Tim Pemeliharaan'], 'view')
            );
        } else {
            $recipients = collect([$maintenance->recorder]);
            if ($maintenance->type === 'Emergensi' && in_array($maintenance->status, ['Dalam Penanganan', 'Menunggu Komponen'], true)) {
                $recipients = $recipients->merge($this->maintenanceRoleRecipients($maintenance, ['Tim Pemeliharaan'], 'manageEmergency'));
            } elseif ($maintenance->type !== 'Emergensi' && $maintenance->status !== 'Selesai') {
                $recipients = $recipients->merge($this->maintenanceRoleRecipients(
                    $maintenance, ['Sarpras', 'Admin', 'Tim Pemeliharaan', 'Kalab', 'Kaprodi'], 'update'
                ));
            }
            if ($maintenance->status === 'Selesai') {
                $recipients = $recipients->merge($this->maintenanceRoleRecipients($maintenance, ['Sarpras', 'Admin'], 'view'));
            }
        }

        foreach ($recipients->filter()->unique('id') as $recipient) {
            $this->queueReferenceForRecipient(
                $recipient, 'maintenance', (string) $maintenance->id, 'maintenance_'.$event, 'maintenances',
                (string) $transitionId, $title, $summary, $details,
                route('maintenances.show', $maintenance), 'Buka tiket pemeliharaan',
            );
        }
    }

    public function intangibleExpiryReminder(IntangibleAsset $asset, string $event, int $daysUntilExpiry, User $recipient, string $periodKey): void
    {
        // Existing policy grants detail access to managers only; avoid emailing PICs a blocked deep link.
        if (! Gate::forUser($recipient)->allows('view', $asset)) {
            return;
        }

        $title = match ($event) {
            'expires_today' => 'Aset non-fisik kedaluwarsa hari ini',
            'expired' => 'Aset non-fisik telah kedaluwarsa',
            default => 'Masa berlaku aset non-fisik segera berakhir',
        };
        $summary = $daysUntilExpiry < 0
            ? 'Masa berlaku aset telah berakhir '.abs($daysUntilExpiry).' hari yang lalu.'
            : ($daysUntilExpiry === 0 ? 'Masa berlaku aset berakhir hari ini.' : 'Masa berlaku aset akan berakhir dalam '.$daysUntilExpiry.' hari.');

        $this->queueReferenceForRecipient(
            $recipient, 'intangible_asset', (string) $asset->id, 'intangible_expiry_'.$event, 'intangible',
            $periodKey, $title, $summary,
            array_filter([
                'Nama aset' => $asset->name,
                'Kode aset' => $asset->asset_code,
                'Unit' => $asset->unit?->name,
                'Tanggal kedaluwarsa' => $asset->expiry_date?->toDateString(),
                'Sisa hari' => $daysUntilExpiry,
            ], fn ($value): bool => filled($value)),
            route('intangible-assets.show', $asset), 'Buka aset non-fisik',
        );
    }

    public function borrowingOverdueReminder(Borrowing $borrowing, array $outstandingItems, int $daysOverdue, User $recipient, string $periodKey): void
    {
        $borrowing->loadMissing(['requesterUnit']);
        $items = collect($outstandingItems)->take(5)->map(fn ($item): string => ($item['name'] ?? 'Aset').': '.(int) ($item['quantity'] ?? 0))->implode('; ');
        $this->queueReferenceForRecipient(
            $recipient, 'borrowing', (string) $borrowing->id, 'borrowing_overdue_reminder', 'borrowings',
            $periodKey, 'Pengingat peminjaman terlambat',
            'Peminjaman melewati tanggal pengembalian dan masih memiliki aset yang belum kembali.',
            array_filter([
                'Nomor peminjaman' => $borrowing->borrowing_id,
                'Peminjam' => $borrowing->borrower_name,
                'Unit' => $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name,
                'Tanggal kembali' => $borrowing->return_date?->toDateString(),
                'Hari terlambat' => $daysOverdue,
                'Aset belum kembali' => $items ?: null,
                'Item lainnya' => count($outstandingItems) > 5 ? count($outstandingItems) - 5 : null,
            ], fn ($value): bool => filled($value)),
            route('borrowings.show', $borrowing), 'Buka peminjaman',
        );
    }

    public function canStillReceive(User $recipient, EmailNotificationLog $log): bool
    {
        if (! $log->reference_id) {
            return false;
        }

        if ($log->reference_type === 'asset_request') {
            $request = AssetRequest::query()->find($log->reference_id);

            return $request !== null
                && Gate::forUser($recipient)->allows('access-module', 'requests')
                && Gate::forUser($recipient)->allows('view', $request);
        }

        if ($log->reference_type === 'borrowing') {
            $borrowing = Borrowing::query()->find($log->reference_id);

            return $borrowing !== null
                && Gate::forUser($recipient)->allows('access-module', 'borrowing')
                && Gate::forUser($recipient)->allows('view', $borrowing);
        }

        if ($log->reference_type === 'maintenance') {
            $maintenance = Maintenance::query()->with('asset')->find($log->reference_id);

            return $maintenance !== null
                && Gate::forUser($recipient)->allows('access-module', 'maintenance')
                && Gate::forUser($recipient)->allows('view', $maintenance);
        }

        if ($log->reference_type === 'intangible_asset') {
            $asset = IntangibleAsset::query()->find($log->reference_id);
            if (! $asset) {
                return false;
            }

            $isCurrentPic = $asset->pic_id === $recipient->id;
            $isEligibleSarpras = $recipient->level === 'Sarpras'
                && Gate::forUser($recipient)->allows('manage-intangible-assets');

            return ($isCurrentPic || $isEligibleSarpras)
                && ($asset->status === 'Aktif' || str_starts_with($log->event_type, 'intangible_expiry_expired'));
        }

        return false;
    }

    private function borrowingMessage(Borrowing $borrowing, BorrowingEvent $event): array
    {
        return match ($event->event) {
            'REQUESTED' => ['Pengajuan peminjaman baru', 'Ada pengajuan peminjaman yang menunggu pemeriksaan Sarpras.'],
            'RETURNED_FOR_REVISION' => ['Pengajuan peminjaman perlu diperbaiki', 'Pengajuan peminjaman dikembalikan untuk diperbaiki.'],
            'SARPRAS_FORWARDED' => $borrowing->status === 'Menunggu Persetujuan Kalab/Aslab'
                ? ['Peminjaman menunggu clearance unit', 'Pengajuan lintas-unit menunggu pemeriksaan Kalab pemilik aset.']
                : ['Peminjaman menunggu keputusan Rektor', 'Pengajuan peminjaman telah diperiksa dan menunggu keputusan Rektor.'],
            'RESUBMITTED' => ['Perbaikan pengajuan peminjaman', 'Pemohon telah mengirim kembali perbaikan pengajuan untuk diperiksa.'],
            'KALAB_CLEARED' => ['Peminjaman menunggu keputusan Rektor', 'Clearance unit selesai; pengajuan menunggu keputusan Rektor.'],
            'KALAB_REJECTED' => ['Pengajuan peminjaman ditolak', 'Kalab menolak pengajuan peminjaman lintas-unit.'],
            'REKTOR_APPROVED' => ['Pengajuan peminjaman disetujui', 'Rektor menyetujui pengajuan; Sarpras akan menyiapkan serah terima.'],
            'REKTOR_REJECTED' => ['Pengajuan peminjaman ditolak', 'Rektor telah menolak pengajuan peminjaman.'],
            'HANDED_OVER' => ['Aset peminjaman telah diserahterimakan', 'Serah terima aset peminjaman telah dicatat.'],
            'ASSETS_RETURNED' => match ($borrowing->status) {
                'Perlu Tindak Lanjut' => ['Pengembalian perlu tindak lanjut', 'Pengembalian aset memerlukan tindak lanjut.'],
                'Proses Pengembalian' => ['Pengembalian peminjaman berlanjut', 'Sebagian aset telah dicatat kembali; proses pengembalian masih berlangsung.'],
                default => ['Pengembalian peminjaman selesai', 'Pengembalian aset telah dicatat.'],
            },
            'COMPENSATION_DECIDED' => $borrowing->status === 'Selesai'
                ? ['Tindak lanjut peminjaman selesai', 'Keputusan tindak lanjut telah menyelesaikan peminjaman.']
                : ['Pembaruan tindak lanjut peminjaman', 'Keputusan tindak lanjut peminjaman telah dicatat.'],
            'ACADEMIC_SANCTION_UPDATED' => $borrowing->status === 'Selesai'
                ? ['Tindak lanjut peminjaman selesai', 'Pembaruan tindak lanjut telah menyelesaikan peminjaman.']
                : ['Pembaruan tindak lanjut peminjaman', 'Pembaruan tindak lanjut akademik telah dicatat.'],
            'CLOSED' => ['Tindak lanjut peminjaman selesai', 'Seluruh tindak lanjut peminjaman telah diselesaikan.'],
            'CANCELLED' => ['Pengajuan peminjaman dibatalkan', 'Pemohon telah membatalkan pengajuan peminjaman.'],
            default => [null, null],
        };
    }

    private function dispatchToBorrowingRoles(Borrowing $borrowing, BorrowingEvent $event, array $levels, string $title, string $summary): void
    {
        $this->dispatchToBorrowingUsers($borrowing, $event, $this->borrowingRoleRecipients($borrowing, $levels), $title, $summary);
    }

    private function borrowingRoleRecipients(Borrowing $borrowing, array $levels): EloquentCollection
    {
        $moduleRoles = array_values(array_filter(array_intersect($levels, config('permissions.levels', [])), fn (string $level): bool =>
            in_array('borrowing', config('permissions.roles.'.$level, []), true)
        ));

        return User::query()->whereIn('level', $moduleRoles)->where('status', 'Aktif')->get()
            ->filter(fn (User $user): bool => Gate::forUser($user)->allows('view', $borrowing))
            ->values();
    }

    private function dispatchToBorrowingKalabs(Borrowing $borrowing, BorrowingEvent $event, string $title, string $summary): void
    {
        $unitIds = $borrowing->items->pluck('owner_unit_id')->filter()->unique()->values();
        $users = User::query()->where('level', 'Kalab')->where('status', 'Aktif')->whereIn('unit_id', $unitIds)->get()
            ->filter(fn (User $user): bool => in_array('borrowing', config('permissions.roles.'.$user->level, []), true)
                && Gate::forUser($user)->allows('view', $borrowing))
            ->unique('id')->values();

        $this->dispatchToBorrowingUsers($borrowing, $event, $users, $title, $summary);
    }

    private function dispatchToBorrowingUsers(Borrowing $borrowing, BorrowingEvent $event, iterable $recipients, string $title, string $summary): void
    {
        $items = $borrowing->items->map(fn ($item): ?string => $item->asset_name_snapshot ?: $item->asset_code_snapshot)
            ->filter()->values();
        $itemSummary = $items->take(5)->implode(', ');
        if ($items->count() > 5) {
            $itemSummary .= ' dan '.($items->count() - 5).' aset lainnya';
        }
        $details = array_filter([
            'Nomor peminjaman' => $borrowing->borrowing_id,
            'Peminjam' => $borrowing->borrower_name,
            'Unit' => $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name,
            'Aset' => $itemSummary ?: null,
            'Tanggal pinjam' => $borrowing->borrow_date?->format('d-m-Y'),
            'Tanggal kembali' => $borrowing->return_date?->format('d-m-Y'),
        ], fn ($value): bool => filled($value));
        $actionUrl = route('borrowings.show', $borrowing);
        $eventType = 'borrowing_'.strtolower($event->event);

        foreach (collect($recipients)->filter()->unique('id') as $recipient) {
            $this->queueBorrowingForRecipient($recipient, $borrowing, $eventType, (string) $event->id, $title, $summary, $details, $actionUrl);
        }
    }

    private function queueBorrowingForRecipient(User $recipient, Borrowing $borrowing, string $eventType, string $eventId, string $title, string $summary, array $details, string $actionUrl): void
    {
        $dedupeKey = hash('sha256', implode('|', [$eventType, $borrowing->id, $eventId, $recipient->id]));
        $eligible = $recipient->wantsEmailNotification('borrowings');
        $skipCode = $eligible ? null : $this->skipReason($recipient, 'borrowings');
        $now = now();
        $attributes = [
            'user_id' => $recipient->id,
            'recipient_email' => $recipient->email,
            'event_type' => $eventType,
            'category' => 'borrowings',
            'subject' => '[SINADAS] '.$title,
            'reference_type' => 'borrowing',
            'reference_id' => (string) $borrowing->id,
            'dedupe_key' => $dedupeKey,
            'status' => $eligible ? 'queued' : 'skipped',
            'attempts' => 0,
            'enqueue_attempts' => 0,
            'error_code' => $skipCode,
            'error_message' => $skipCode ? 'Penerima tidak memenuhi syarat pengiriman.' : null,
            'metadata' => json_encode(['title' => $title, 'summary' => $summary, 'details' => $details], JSON_THROW_ON_ERROR),
            'action_url' => $actionUrl,
            'action_label' => 'Buka peminjaman',
            'queued_at' => $eligible ? $now : null,
            'queue_connection' => config('queue.default'),
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (! $eligible) {
            DB::table('email_notification_logs')->insertOrIgnore($attributes);
            return;
        }

        try {
            DB::transaction(function () use ($attributes, $dedupeKey): void {
                if (! DB::table('email_notification_logs')->insertOrIgnore($attributes)) {
                    return;
                }
                $log = EmailNotificationLog::query()->where('dedupe_key', $dedupeKey)->lockForUpdate()->firstOrFail();
                $this->enqueuer->enqueue($log);
            });
        } catch (Throwable) {
            DB::table('email_notification_logs')->insertOrIgnore(array_merge($attributes, [
                'error_code' => 'enqueue_pending',
                'error_message' => 'Email job belum berhasil masuk antrean.',
                'enqueue_attempts' => 1,
                'updated_at' => now(),
            ]));
        }
    }

    /** @param iterable<User> $recipients */
    private function maintenanceRoleRecipients(Maintenance $maintenance, array $levels, string $ability): EloquentCollection
    {
        $allowed = array_values(array_filter(array_intersect($levels, config('permissions.levels', [])), fn (string $level): bool =>
            in_array('maintenance', config('permissions.roles.'.$level, []), true)
        ));

        return User::query()->whereIn('level', $allowed)->where('status', 'Aktif')->get()
            ->filter(fn (User $user): bool => Gate::forUser($user)->allows('access-module', 'maintenance')
                && Gate::forUser($user)->allows($ability, $maintenance))
            ->values();
    }

    private function queueReferenceForRecipient(
        User $recipient,
        string $referenceType,
        string $referenceId,
        string $eventType,
        string $category,
        string $eventIdentity,
        string $title,
        string $summary,
        array $details,
        string $actionUrl,
        string $actionLabel,
    ): void {
        $dedupeKey = hash('sha256', implode('|', [$eventType, $referenceType, $referenceId, $eventIdentity, $recipient->id]));
        $eligible = $recipient->wantsEmailNotification($category);
        $skipCode = $eligible ? null : $this->skipReason($recipient, $category);
        $now = now();
        $attributes = [
            'user_id' => $recipient->id,
            'recipient_email' => $recipient->email,
            'event_type' => $eventType,
            'category' => $category,
            'subject' => '[SINADAS] '.$title,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'dedupe_key' => $dedupeKey,
            'status' => $eligible ? 'queued' : 'skipped',
            'attempts' => 0,
            'enqueue_attempts' => 0,
            'error_code' => $skipCode,
            'error_message' => $skipCode ? 'Penerima tidak memenuhi syarat pengiriman.' : null,
            'metadata' => json_encode(['title' => $title, 'summary' => $summary, 'details' => $details], JSON_THROW_ON_ERROR),
            'action_url' => $actionUrl,
            'action_label' => $actionLabel,
            'queued_at' => $eligible ? $now : null,
            'queue_connection' => config('queue.default'),
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (! $eligible) {
            DB::table('email_notification_logs')->insertOrIgnore($attributes);
            return;
        }

        try {
            DB::transaction(function () use ($attributes, $dedupeKey): void {
                if (! DB::table('email_notification_logs')->insertOrIgnore($attributes)) {
                    return;
                }
                $log = EmailNotificationLog::query()->where('dedupe_key', $dedupeKey)->lockForUpdate()->firstOrFail();
                $this->enqueuer->enqueue($log);
            });
        } catch (Throwable) {
            DB::table('email_notification_logs')->insertOrIgnore(array_merge($attributes, [
                'error_code' => 'enqueue_pending',
                'error_message' => 'Email job belum berhasil masuk antrean.',
                'enqueue_attempts' => 1,
                'updated_at' => now(),
            ]));
        }
    }

    private function dispatchToRoles(
        AssetRequest $request,
        array $levels,
        string $eventType,
        string $transition,
        string $transitionId,
        string $title,
        string $summary,
    ): void {
        $allowedLevels = array_values(array_intersect($levels, config('permissions.levels', [])));
        $moduleRoles = collect($allowedLevels)->filter(fn (string $level): bool =>
            in_array('requests', config('permissions.roles.'.$level, []), true)
        )->values()->all();

        $users = User::query()
            ->whereIn('level', $moduleRoles)
            ->where('status', 'Aktif')
            ->get()
            ->filter(fn (User $user): bool => Gate::forUser($user)->allows('view', $request))
            ->values();

        $this->dispatchToUsers($request, new EloquentCollection($users), $eventType, $transition, $transitionId, $title, $summary);
    }

    private function dispatchToUsers(
        AssetRequest $request,
        EloquentCollection $users,
        string $eventType,
        string $transition,
        string $transitionId,
        string $title,
        string $summary,
    ): void {
        $unitName = $request->unit?->name;
        $details = array_filter([
            'Nomor pengajuan' => $request->request_id,
            'Jenis' => $request->request_type === 'jasa' ? 'Jasa' : 'Barang',
            'Unit' => $unitName,
        ], fn ($value): bool => filled($value));
        $actionUrl = route('requests.show', $request);

        foreach ($users->unique('id') as $recipient) {
            $this->queueForRecipient(
                $recipient, $request, $eventType, 'requests', $transition.':'.$request->id.':'.$transitionId,
                $title, $summary, $details, $actionUrl, 'Buka pengajuan',
            );
        }
    }

    private function queueForRecipient(
        User $recipient,
        AssetRequest $request,
        string $eventType,
        string $category,
        string $transitionKey,
        string $title,
        string $summary,
        array $details,
        string $actionUrl,
        string $actionLabel,
    ): void {
        $dedupeKey = hash('sha256', implode('|', [$eventType, $request->id, $transitionKey, $recipient->id]));
        $eligible = $recipient->wantsEmailNotification($category);
        $skipCode = $eligible ? null : $this->skipReason($recipient, $category);
        $now = now();

        $attributes = [
            'user_id' => $recipient->id,
            'recipient_email' => $recipient->email,
            'event_type' => $eventType,
            'category' => $category,
            'subject' => '[SINADAS] '.$title,
            'reference_type' => 'asset_request',
            'reference_id' => (string) $request->id,
            'dedupe_key' => $dedupeKey,
            'status' => $eligible ? 'queued' : 'skipped',
            'attempts' => 0,
            'enqueue_attempts' => 0,
            'error_code' => $skipCode,
            'error_message' => $skipCode ? 'Penerima tidak memenuhi syarat pengiriman.' : null,
            'metadata' => json_encode(['title' => $title, 'summary' => $summary, 'details' => $details], JSON_THROW_ON_ERROR),
            'action_url' => $actionUrl,
            'action_label' => $actionLabel,
            'queued_at' => $eligible ? $now : null,
            'queue_connection' => config('queue.default'),
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (! $eligible) {
            DB::table('email_notification_logs')->insertOrIgnore($attributes);
            return;
        }

        try {
            DB::transaction(function () use ($attributes, $dedupeKey): void {
                $inserted = DB::table('email_notification_logs')->insertOrIgnore($attributes);
                if (! $inserted) {
                    return;
                }

                $log = EmailNotificationLog::query()->where('dedupe_key', $dedupeKey)->lockForUpdate()->firstOrFail();
                $this->enqueuer->enqueue($log);
            });
        } catch (Throwable) {
            $this->persistEnqueueRecoveryRecord($attributes);
        }
    }

    private function persistEnqueueRecoveryRecord(array $attributes): void
    {
        DB::table('email_notification_logs')->insertOrIgnore(array_merge($attributes, [
            'error_code' => 'enqueue_pending',
            'error_message' => 'Email job belum berhasil masuk antrean.',
            'enqueue_attempts' => 1,
            'updated_at' => now(),
        ]));
    }

    private function skipReason(User $recipient, string $category): string
    {
        if ($recipient->status !== 'Aktif') return 'account_inactive';
        if (! filter_var($recipient->email, FILTER_VALIDATE_EMAIL)) return 'email_invalid';
        if ($recipient->email_verified_at === null) return 'email_unverified';
        if ($recipient->email_notifications_enabled !== true) return 'email_disabled';
        if (! in_array($category, config('email_notifications.categories', []), true)) return 'category_invalid';

        return 'preference_disabled';
    }
}
