<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BorrowingOverdueReminder extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Borrowing $borrowing,
        private readonly array $outstandingItems,
        private readonly int $daysOverdue,
        public ?string $dedupeKey = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Peminjaman aset melewati batas pengembalian',
            'message' => sprintf('%s terlambat %d hari.', $this->borrowing->borrowing_id, $this->daysOverdue),
            'borrowing_id' => $this->borrowing->id,
            'borrowing_number' => $this->borrowing->borrowing_id,
            'borrower_name' => $this->borrowing->borrower_name,
            'return_date' => $this->borrowing->return_date?->toDateString(),
            'days_overdue' => $this->daysOverdue,
            'outstanding_items' => $this->outstandingItems,
            'unit_name' => $this->borrowing->requester_unit_snapshot
                ?? $this->borrowing->requesterUnit?->name
                ?? $this->borrowing->organization_name,
            'dedupe_key' => $this->dedupeKey,
            'url' => route('borrowings.show', $this->borrowing),
        ];
    }
}
