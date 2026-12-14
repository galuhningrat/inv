<?php

namespace App\Console\Commands;

use App\Models\IntangibleAsset;
use App\Models\User;
use App\Notifications\IntangibleAssetExpiryReminder;
use App\Services\RoleEmailDispatcher;
use App\Support\NotificationDeduplicator;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckIntangibleAssetExpiry extends Command
{
    protected $signature = 'intangible:check-expiry {--dry-run : Simulasikan pemeriksaan tanpa mengubah data atau mengirim notifikasi}';

    protected $description = 'Periksa kedaluwarsa dan kirim pengingat aset non-fisik';

    public function handle(NotificationDeduplicator $deduplicator, RoleEmailDispatcher $emailDispatcher): int
    {
        $today = Carbon::today('Asia/Jakarta');
        $dryRun = (bool) $this->option('dry-run');
        $expiredQuery = IntangibleAsset::query()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', $today->toDateString())
            ->where('status', 'Aktif');
        $changedIds = $expiredQuery->pluck('id');
        $changedCount = $changedIds->count();

        if (! $dryRun && $changedCount > 0) {
            $changedCount = IntangibleAsset::whereIn('id', $changedIds)
                ->where('status', 'Aktif')
                ->update(['status' => 'Kadaluarsa']);
        }

        $assets = IntangibleAsset::query()
            ->whereNotNull('expiry_date')
            ->where(function ($query) use ($dryRun, $changedIds) {
                $query->where('status', 'Aktif');
                if ($changedIds->isNotEmpty()) {
                    $query->orWhereIn('id', $changedIds);
                }
                if (! $dryRun) {
                    $query->orWhere(function ($expiredToday) {
                        $expiredToday->where('status', 'Kadaluarsa')
                            ->whereDate('expiry_date', '<', Carbon::today('Asia/Jakarta')->toDateString())
                            ->whereDate('updated_at', Carbon::today('Asia/Jakarta')->toDateString());
                    });
                }
            })
            ->with(['pic', 'unit'])
            ->get();

        $stats = [
            'checked' => $assets->count(),
            'eligible' => 0,
            'recipients' => 0,
            'sent' => 0,
            'duplicates' => 0,
            'without_recipients' => 0,
            'failures' => 0,
        ];
        $activeSarpras = User::query()->where('level', 'Sarpras')->where('status', 'Aktif')->get()->keyBy('id');

        foreach ($assets as $asset) {
            $daysUntilExpiry = (int) $today->diffInDays(Carbon::parse($asset->expiry_date, 'Asia/Jakarta')->startOfDay(), false);
            $reminderDays = $asset->reminder_days === null ? 30 : (int) $asset->reminder_days;

            if ($reminderDays <= 0) {
                continue;
            }

            $eventType = match (true) {
                $daysUntilExpiry < 0 => 'expired',
                $daysUntilExpiry === 0 => 'expires_today',
                $daysUntilExpiry <= $reminderDays => 'expiring_soon',
                default => null,
            };

            if ($eventType === null) {
                continue;
            }

            $stats['eligible']++;
            $recipients = collect();
            if ($asset->pic && $asset->pic->status === 'Aktif') {
                $recipients->put($asset->pic->id, $asset->pic);
            }
            $activeSarpras->each(fn (User $user) => $recipients->put($user->id, $user));

            if ($recipients->isEmpty()) {
                $stats['without_recipients']++;
                continue;
            }

            $stats['recipients'] += $recipients->count();
            foreach ($recipients as $recipient) {
                if ($dryRun) {
                    continue;
                }

                $dedupeKey = sprintf('intangible-expiry:%d:%s:%d:%s', $asset->id, $eventType, $recipient->id, $today->toDateString());
                try {
                    $result = $deduplicator->send(
                        $recipient,
                        new IntangibleAssetExpiryReminder($asset, $eventType, $daysUntilExpiry, $dedupeKey),
                        $dedupeKey,
                    );
                    $emailDispatcher->intangibleExpiryReminder($asset, $eventType, $daysUntilExpiry, $recipient, $dedupeKey);
                    $stats[$result === 'sent' ? 'sent' : 'duplicates']++;
                } catch (Throwable $exception) {
                    $stats['failures']++;
                    $this->logSafely(fn () => Log::error('Failed to send intangible expiry reminder.', [
                        'asset_id' => $asset->id,
                        'recipient_id' => $recipient->id,
                        'event_type' => $eventType,
                        'exception' => $exception->getMessage(),
                    ]));
                }
            }
        }

        $stats['status_changes'] = $dryRun ? 0 : $changedCount;
        $summary = sprintf(
            'Expiry check: diperiksa %d, memenuhi kriteria %d, penerima %d, terkirim %d, duplikat %d, tanpa penerima %d, gagal %d, status berubah %d%s.',
            $stats['checked'], $stats['eligible'], $stats['recipients'], $stats['sent'], $stats['duplicates'],
            $stats['without_recipients'], $stats['failures'], $stats['status_changes'], $dryRun ? ' (dry-run)' : '',
        );

        $this->info($summary);
        $this->logSafely(fn () => Log::info($summary, $stats + ['dry_run' => $dryRun]));

        return $stats['failures'] > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    private function logSafely(callable $write): void
    {
        try {
            $write();
        } catch (Throwable) {
            $this->warn('Ringkasan command tampil di output; channel log tidak tersedia pada sesi ini.');
        }
    }
}
