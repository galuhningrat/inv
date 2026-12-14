<?php

namespace App\Jobs;

use App\Mail\SinadasActionMail;
use App\Models\EmailNotificationLog;
use App\Services\RoleEmailDispatcher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendSinadasEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public array $backoff = [30, 120, 300];

    public function __construct(public int $emailNotificationLogId) {}

    public function handle(RoleEmailDispatcher $dispatcher): void
    {
        Cache::store('database')->lock('email-notification-send:'.$this->emailNotificationLogId, 120)
            ->block(10, function () use ($dispatcher): void {
                $log = EmailNotificationLog::query()->find($this->emailNotificationLogId);
                if (! $log || $log->status !== 'queued') {
                    return;
                }

                $recipient = $log->user;
                if (! $recipient
                    || $recipient->email !== $log->recipient_email
                    || ! $recipient->wantsEmailNotification($log->category)
                    || ! $dispatcher->canStillReceive($recipient, $log)) {
                    $log->update([
                        'status' => 'skipped',
                        'error_code' => 'recipient_no_longer_eligible',
                        'error_message' => 'Kondisi penerima berubah sebelum email diproses.',
                    ]);
                    return;
                }

                $log->increment('attempts');
                $log->refresh();
                $metadata = $log->metadata ?? [];
                $this->markPreTransportInProgress($log);

                try {
                    $message = $this->makeMessage($recipient, $log, $metadata);
                } catch (Throwable $exception) {
                    $this->recordPreTransportFailure($log, $exception);
                    throw $exception;
                }

                try {
                    $this->markTransportOutcomeUnknown($log);
                    $this->sendToTransport($log->recipient_email, $message);
                    $this->markSent($log);
                } catch (Throwable $exception) {
                    $this->preserveTransportOutcomeUnknown($log);

                    throw $exception;
                }
            });
    }

    protected function makeMessage(\App\Models\User $recipient, EmailNotificationLog $log, array $metadata): Mailable
    {
        return new SinadasActionMail(
            recipientName: $recipient->name,
            title: (string) ($metadata['title'] ?? $log->subject),
            categoryLabel: match ($log->category) {
                'requests' => 'Pengajuan',
                'borrowings' => 'Peminjaman',
                'maintenances' => 'Pemeliharaan',
                'intangible' => 'Aset Non-Fisik',
                default => 'SINADAS',
            },
            summary: (string) ($metadata['summary'] ?? 'Ada pengajuan yang memerlukan perhatian.'),
            details: is_array($metadata['details'] ?? null) ? $metadata['details'] : [],
            actionUrl: (string) ($log->action_url ?? ''),
            actionLabel: (string) ($log->action_label ?? 'Buka SINADAS'),
            mailSubject: $log->subject,
        );
    }

    protected function sendToTransport(string $recipientEmail, Mailable $message): void
    {
        Mail::to($recipientEmail)->send($message);
    }

    private function markPreTransportInProgress(EmailNotificationLog $log): void
    {
        $log->refresh();
        if ($log->error_code === 'delivery_outcome_unknown') {
            return;
        }

        $log->forceFill([
            'error_code' => 'delivery_pre_transport_in_progress',
            'error_message' => 'Percobaan email belum memasuki mail transport.',
        ])->save();
    }

    private function recordPreTransportFailure(EmailNotificationLog $log, Throwable $exception): void
    {
        $log->refresh();
        if ($log->error_code === 'delivery_outcome_unknown') {
            return;
        }

        $log->forceFill([
            'error_code' => 'delivery_pre_transport_failed',
            'error_message' => 'Email gagal sebelum pemanggilan mail transport ('.class_basename($exception).').',
        ])->save();
    }

    private function markTransportOutcomeUnknown(EmailNotificationLog $log): void
    {
        $log->refresh();
        if ($log->error_code === 'delivery_outcome_unknown') {
            return;
        }

        $log->forceFill([
            'error_code' => 'delivery_outcome_unknown',
            'error_message' => 'Mail transport telah dipanggil; penerimaan pesan belum dapat dipastikan.',
        ])->save();
    }

    private function preserveTransportOutcomeUnknown(EmailNotificationLog $log): void
    {
        try {
            $log->refresh();
            if ($log->status === 'queued' && $log->error_code !== 'delivery_outcome_unknown') {
                $log->forceFill([
                    'error_code' => 'delivery_outcome_unknown',
                    'error_message' => 'Mail transport telah dipanggil; penerimaan pesan belum dapat dipastikan.',
                ])->save();
            }
        } catch (Throwable) {
            // The durable pre-transport marker is retained when recording the outcome also fails.
        }
    }

    protected function markSent(EmailNotificationLog $log): void
    {
        $log->update([
            'status' => 'sent',
            'sent_at' => now(),
            'error_code' => null,
            'error_message' => null,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        DB::transaction(function (): void {
            $log = EmailNotificationLog::query()->whereKey($this->emailNotificationLogId)
                ->where('status', 'queued')
                ->lockForUpdate()
                ->first();
            if (! $log) {
                return;
            }

            $outcomeUnknown = in_array($log->error_code, [
                'delivery_outcome_unknown',
                'transport_error', // Legacy marker from a job version that did not persist the transport boundary.
            ], true);
            $log->forceFill([
                'status' => 'failed',
                'error_code' => $outcomeUnknown
                    ? 'delivery_outcome_unknown'
                    : 'delivery_pre_transport_failed',
                'error_message' => $outcomeUnknown
                    ? 'Percobaan habis; mail transport pernah dipanggil dan penerimaan pesan perlu diperiksa.'
                    : 'Email gagal sebelum mail transport menerima pemanggilan.',
                'failed_at' => now(),
            ])->save();
        });
    }
}
