<?php

namespace App\Console\Commands;

use App\Models\EmailNotificationLog;
use App\Services\EmailJobEnqueuer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class RecoverEmailNotificationQueue extends Command
{
    protected $signature = 'email-notifications:recover-queue {--limit= : Maximum records to inspect}';

    protected $description = 'Recover email delivery records whose enqueue step did not complete';

    public function handle(EmailJobEnqueuer $enqueuer): int
    {
        $staleMinutes = (int) config('email_notifications.queue_recovery.stale_after_minutes', 5);
        $limit = max(1, (int) ($this->option('limit') ?: config('email_notifications.queue_recovery.batch_size', 100)));
        $cutoff = now()->subMinutes($staleMinutes);
        $queueName = (string) config('queue.default');
        $queueConfig = config('queue.connections.'.$queueName, []);
        $databaseQueue = ($queueConfig['driver'] ?? null) === 'database';
        $query = EmailNotificationLog::query()
            ->where('status', 'queued')
            ->where('updated_at', '<=', $cutoff);
        if (! $databaseQueue) {
            $query->whereIn('error_code', ['enqueue_pending', 'enqueue_in_progress']);
        }
        $ids = $query
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id');

        $recovered = 0;
        $deferred = 0;
        $failed = 0;
        foreach ($ids as $id) {
            $lock = Cache::store('database')->lock('email-notification-recovery:'.$id, 120);
            if (! $lock->get()) {
                $deferred++;
                continue;
            }
            try {
                $result = DB::transaction(function () use ($id, $cutoff, $enqueuer, $databaseQueue): string {
                    $log = EmailNotificationLog::query()->lockForUpdate()->find($id);
                    $isDatabaseQueueRecord = $databaseQueue;
                    if (! $log || $log->status !== 'queued'
                        || (! in_array($log->error_code, ['enqueue_pending', 'enqueue_in_progress'], true) && ! $isDatabaseQueueRecord)
                        || $log->updated_at?->gt($cutoff)) {
                        return 'deferred';
                    }

                    if ($this->queueRowExists($log)) {
                        $log->forceFill(['error_code' => null, 'error_message' => null])->save();
                        return 'deferred';
                    }

                    if ((int) $log->attempts > 0) {
                        $log->forceFill([
                            'status' => 'failed',
                            'error_code' => 'delivery_outcome_unknown',
                            'error_message' => 'Worker berhenti setelah mulai mengirim; perlu pemeriksaan manual.',
                            'failed_at' => now(),
                        ])->save();
                        return 'failed';
                    }

                    $maxAttempts = (int) config('email_notifications.queue_recovery.max_enqueue_attempts', 3);
                    if ((int) $log->enqueue_attempts >= $maxAttempts) {
                        $log->forceFill([
                            'status' => 'failed',
                            'error_code' => 'enqueue_attempts_exhausted',
                            'error_message' => 'Batas percobaan memasukkan email ke antrean tercapai.',
                            'failed_at' => now(),
                        ])->save();
                        return 'failed';
                    }

                    $enqueuer->recover($log);
                    return 'recovered';
                });
                if ($result === 'recovered') $recovered++;
                elseif ($result === 'failed') $failed++;
                else $deferred++;
            } catch (Throwable) {
                try {
                    $enqueuer->recordEnqueueFailure((int) $id);
                } catch (Throwable) {
                    $deferred++;
                    continue;
                }
                $failed++;
            } finally {
                $lock->release();
            }
        }

        $this->info("Queue recovery complete: recovered={$recovered}, deferred={$deferred}, failed={$failed}.");
        return self::SUCCESS;
    }

    private function queueRowExists(EmailNotificationLog $log): bool
    {
        $connectionName = $log->queue_connection ?: (string) config('queue.default');
        $queueConfig = config('queue.connections.'.$connectionName, []);
        if (($queueConfig['driver'] ?? null) !== 'database') {
            return false;
        }
        $connection = $queueConfig['connection'] ?? DB::getDefaultConnection();
        $table = $queueConfig['table'] ?? 'jobs';
        $jobs = DB::connection($connection)->table($table);
        if ($log->queue_job_id) {
            return $jobs->where('id', $log->queue_job_id)->exists();
        }

        // Legacy rows predate queue_job_id. Decode JSON only; never unserialize queued payloads.
        $candidates = $jobs->where('payload', 'like', '%SendSinadasEmail%')->get(['id', 'payload']);
        $serializedProperty = 'emailNotificationLogId";i:'.(int) $log->id.';';
        foreach ($candidates as $candidate) {
            $payload = json_decode($candidate->payload, true);
            if (($payload['displayName'] ?? null) === \App\Jobs\SendSinadasEmail::class
                && str_contains((string) ($payload['data']['command'] ?? ''), $serializedProperty)) {
                $log->forceFill([
                    'queue_connection' => $connectionName,
                    'queue_job_id' => (string) $candidate->id,
                ])->save();
                return true;
            }
        }
        return false;
    }
}
