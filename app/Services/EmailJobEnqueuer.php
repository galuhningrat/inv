<?php

namespace App\Services;

use App\Jobs\SendSinadasEmail;
use App\Models\EmailNotificationLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Throwable;

class EmailJobEnqueuer
{
    public function enqueue(EmailNotificationLog $log): void
    {
        $queueName = (string) config('queue.default');
        $queueConfig = config('queue.connections.'.$queueName, []);
        $queueNameOnDriver = $queueConfig['queue'] ?? 'default';
        $queueDatabase = $queueConfig['connection'] ?? DB::getDefaultConnection();
        $sameDatabaseTransaction = ($queueConfig['driver'] ?? null) === 'database'
            && ($queueDatabase === '' || $queueDatabase === DB::getDefaultConnection());

        $log->forceFill([
            'queue_connection' => $queueName,
            'error_code' => 'enqueue_in_progress',
            'error_message' => null,
        ])->save();

        if ($sameDatabaseTransaction) {
            $this->pushAndRecord($log->id, $queueName, $queueNameOnDriver, true);
            return;
        }

        DB::afterCommit(function () use ($log, $queueName, $queueNameOnDriver): void {
            $this->pushAfterCommit($log->id, $queueName, $queueNameOnDriver);
        });
    }

    public function recover(EmailNotificationLog $log): void
    {
        $this->enqueue($log);
    }

    private function pushAfterCommit(int $logId, string $queueName, string $queueNameOnDriver): void
    {
        try {
            $this->pushAndRecord($logId, $queueName, $queueNameOnDriver, false);
        } catch (Throwable) {
            $this->recordEnqueueFailure($logId);
        }
    }

    private function pushAndRecord(int $logId, string $queueName, string $queueNameOnDriver, bool $insideSharedTransaction): void
    {
        $job = (new SendSinadasEmail($logId))->beforeCommit();
        $jobId = Queue::connection($queueName)->push($job, '', $queueNameOnDriver);
        if ($insideSharedTransaction && $jobId === null) {
            throw new \RuntimeException('Database queue did not return a job identifier.');
        }

        DB::transaction(function () use ($logId, $queueName, $jobId): void {
            $log = EmailNotificationLog::query()->lockForUpdate()->find($logId);
            if (! $log || $log->status !== 'queued') {
                return;
            }
            $log->forceFill([
                'queue_connection' => $queueName,
                'queue_job_id' => $jobId === null ? null : (string) $jobId,
                'enqueue_attempts' => (int) $log->enqueue_attempts + 1,
                'error_code' => null,
                'error_message' => null,
            ])->save();
        });
    }

    public function recordEnqueueFailure(int $logId): void
    {
        DB::transaction(function () use ($logId): void {
            $log = EmailNotificationLog::query()->lockForUpdate()->find($logId);
            if (! $log || $log->status !== 'queued') {
                return;
            }
            $attempts = (int) $log->enqueue_attempts + 1;
            $maxAttempts = (int) config('email_notifications.queue_recovery.max_enqueue_attempts', 3);
            $failed = $attempts >= $maxAttempts;
            $log->forceFill([
                'enqueue_attempts' => $attempts,
                'error_code' => $failed ? 'enqueue_failed' : 'enqueue_pending',
                'error_message' => 'Email job belum berhasil masuk antrean.',
                'status' => $failed ? 'failed' : 'queued',
                'failed_at' => $failed ? now() : null,
            ])->save();
        });
    }
}
