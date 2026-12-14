<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use App\Models\User;
use App\Notifications\BorrowingOverdueReminder;
use App\Services\RoleEmailDispatcher;
use App\Support\NotificationDeduplicator;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class RemindOverdueBorrowings extends Command
{
    protected $signature = 'borrowings:remind-overdue {--dry-run : Simulasikan pemeriksaan tanpa mengirim notifikasi}';

    protected $description = 'Kirim pengingat untuk peminjaman yang masih terlambat dan belum tuntas';

    public function handle(NotificationDeduplicator $deduplicator, RoleEmailDispatcher $emailDispatcher): int
    {
        $today = Carbon::today('Asia/Jakarta');
        $dryRun = (bool) $this->option('dry-run');
        $borrowings = Borrowing::query()
            ->whereNull('actual_return_date')
            ->whereNotNull('return_date')
            ->whereDate('return_date', '<', $today->toDateString())
            ->whereIn('status', ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian', 'Perlu Tindak Lanjut'])
            ->with(['items.returnItems.borrowingReturn', 'items.asset.batch', 'asset.batch', 'requesterUnit', 'requester'])
            ->get();

        $stats = [
            'checked' => $borrowings->count(),
            'eligible' => 0,
            'recipients' => 0,
            'sent' => 0,
            'duplicates' => 0,
            'without_recipients' => 0,
            'failures' => 0,
        ];
        $activeSarpras = User::query()->where('level', 'Sarpras')->where('status', 'Aktif')->get()->keyBy('id');

        foreach ($borrowings as $borrowing) {
            if (! $borrowing->isOverdue()) {
                continue;
            }

            $outstandingItems = $this->outstandingItems($borrowing);
            if ($outstandingItems === []) {
                continue;
            }
            $stats['eligible']++;

            $recipients = collect();
            if ($borrowing->requester && $borrowing->requester->status === 'Aktif') {
                $recipients->put($borrowing->requester->id, $borrowing->requester);
            }
            $activeSarpras->each(fn (User $user) => $recipients->put($user->id, $user));

            if ($recipients->isEmpty()) {
                $stats['without_recipients']++;
                continue;
            }

            $stats['recipients'] += $recipients->count();
            $daysOverdue = (int) Carbon::parse($borrowing->return_date, 'Asia/Jakarta')
                ->startOfDay()
                ->diffInDays($today, false);

            foreach ($recipients as $recipient) {
                if ($dryRun) {
                    continue;
                }

                $dedupeKey = sprintf(
                    'borrowing-overdue:%d:%s:%d:%s',
                    $borrowing->id,
                    $borrowing->return_date->toDateString(),
                    $recipient->id,
                    $today->toDateString(),
                );
                try {
                    $result = $deduplicator->send(
                        $recipient,
                        new BorrowingOverdueReminder($borrowing, $outstandingItems, $daysOverdue, $dedupeKey),
                        $dedupeKey,
                    );
                    $emailDispatcher->borrowingOverdueReminder($borrowing, $outstandingItems, $daysOverdue, $recipient, $dedupeKey);
                    $stats[$result === 'sent' ? 'sent' : 'duplicates']++;
                } catch (Throwable $exception) {
                    $stats['failures']++;
                    $this->logSafely(fn () => Log::error('Failed to send overdue borrowing reminder.', [
                        'borrowing_id' => $borrowing->id,
                        'recipient_id' => $recipient->id,
                        'exception' => $exception->getMessage(),
                    ]));
                }
            }
        }

        $summary = sprintf(
            'Overdue borrowing reminder: diperiksa %d, memenuhi kriteria %d, penerima %d, terkirim %d, duplikat %d, tanpa penerima %d, gagal %d%s.',
            $stats['checked'], $stats['eligible'], $stats['recipients'], $stats['sent'], $stats['duplicates'],
            $stats['without_recipients'], $stats['failures'], $dryRun ? ' (dry-run)' : '',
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

    /** @return array<int, array{name:string, quantity:int}> */
    private function outstandingItems(Borrowing $borrowing): array
    {
        if ($borrowing->items->isEmpty()) {
            if (! $borrowing->asset) {
                return [];
            }

            return [[
                'name' => $borrowing->asset->batch?->name ?? $borrowing->asset->asset_id ?? 'Aset legacy',
                'quantity' => 1,
            ]];
        }

        return $borrowing->items->map(function ($item) use ($borrowing): ?array {
            $validReturns = $item->returnItems->filter(
                fn ($returnItem) => $returnItem->borrowingReturn?->borrowing_id === $borrowing->id,
            );
            $returnedFromEvents = (int) $validReturns->sum('quantity_returned');
            $lostFromEvents = (int) $validReturns->sum('quantity_lost');
            $returned = max((int) $item->returned_quantity, $returnedFromEvents);
            $lost = max((int) $item->lost_quantity, $lostFromEvents);
            $remaining = max(0, (int) $item->handed_over_quantity - $returned - $lost);

            if ($remaining === 0) {
                return null;
            }

            return [
                'name' => $item->asset_name_snapshot
                    ?? $item->asset_code_snapshot
                    ?? $item->asset?->batch?->name
                    ?? 'Aset '.$item->asset_id,
                'quantity' => $remaining,
            ];
        })->filter()->values()->all();
    }
}
