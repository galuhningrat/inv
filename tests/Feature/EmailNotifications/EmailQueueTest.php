<?php

namespace Tests\Feature\EmailNotifications;

use App\Jobs\SendSinadasEmail;
use App\Mail\SinadasActionMail;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\EmailNotificationLog;
use App\Models\Unit;
use App\Models\User;
use App\Services\RoleEmailDispatcher;
use App\Notifications\BorrowingOverdueReminder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class EmailQueueTest extends TestCase
{
    use DatabaseTransactions;

    public function test_job_rechecks_recipient_and_updates_delivery_state(): void
    {
        Mail::fake();
        $unit = Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $pj = User::factory()->create(['unit_id' => $unit->id, 'level' => 'PJ Pengadaan']);
        $pj->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Test']);
        app(RoleEmailDispatcher::class)->assetRequestPending($request);
        $log = EmailNotificationLog::where('user_id', $pj->id)->firstOrFail();
        app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
        $this->assertSame('sent', $log->fresh()->status);
        $this->assertSame(1, $log->fresh()->attempts);
        Mail::assertSent(SinadasActionMail::class);
    }

    public function test_database_log_and_job_are_written_in_the_same_transaction(): void
    {
        $this->useDatabaseQueue();
        [$request, $pj] = $this->requestAndProcurementRecipient();

        app(RoleEmailDispatcher::class)->assetRequestPending($request);

        $log = EmailNotificationLog::where('user_id', $pj->id)->firstOrFail();
        $this->assertSame('queued', $log->status);
        $this->assertNotNull($log->queue_job_id);
        $this->assertDatabaseHas('jobs', ['id' => (int) $log->queue_job_id]);
        $this->assertSame(1, EmailNotificationLog::where('dedupe_key', $log->dedupe_key)->count());
    }

    public function test_enqueue_failure_leaves_recoverable_log_and_recovery_enqueues_once(): void
    {
        $this->useDatabaseQueue();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        config(['queue.connections.database.table' => 'missing_email_jobs_table']);
        $this->resetQueueManager();

        app(RoleEmailDispatcher::class)->assetRequestPending($request);
        $log = EmailNotificationLog::where('user_id', $pj->id)->firstOrFail();
        $this->assertSame('queued', $log->status);
        $this->assertSame('enqueue_pending', $log->error_code);
        $this->assertSame(1, $log->enqueue_attempts);
        $this->assertNull($log->queue_job_id);

        config(['queue.connections.database.table' => 'jobs']);
        $this->resetQueueManager();
        $log->forceFill(['updated_at' => now()->subMinutes(10)])->save();
        Artisan::call('email-notifications:recover-queue');

        $log->refresh();
        $this->assertSame('queued', $log->status);
        $this->assertNull($log->error_code);
        $this->assertNotNull($log->queue_job_id);
        $this->assertDatabaseHas('jobs', ['id' => (int) $log->queue_job_id]);
        $this->assertSame(1, EmailNotificationLog::where('dedupe_key', $log->dedupe_key)->count());
    }

    public function test_recovery_reconciles_a_legacy_database_job_without_requeuing_it(): void
    {
        $this->useDatabaseQueue();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'legacy-queue-row');
        $log->forceFill(['updated_at' => now()->subMinutes(10)])->save();
        $jobId = Queue::connection('database')->push(new SendSinadasEmail($log->id));
        $jobsBefore = DB::table('jobs')->count();

        Artisan::call('email-notifications:recover-queue');

        $log->refresh();
        $this->assertSame((string) $jobId, $log->queue_job_id, Artisan::output().' marker='.$log->error_code.' updated='.$log->updated_at?->toDateTimeString());
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        $this->assertSame('queued', $log->status);
    }

    public function test_repeated_dispatchers_create_one_log_and_one_database_job(): void
    {
        $this->useDatabaseQueue();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $dispatcher = app(RoleEmailDispatcher::class);
        $dispatcher->assetRequestPending($request);
        $dispatcher->assetRequestPending($request);

        $this->assertSame(1, EmailNotificationLog::where('user_id', $pj->id)->where('reference_id', (string) $request->id)->count());
        $this->assertSame(1, DB::table('jobs')->count());
    }

    public function test_outer_transaction_rollback_removes_both_log_and_database_job(): void
    {
        $this->useDatabaseQueue();
        Mail::fake();
        $unit = \App\Models\Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $pj = User::factory()->create(['unit_id' => $unit->id, 'level' => 'PJ Pengadaan']);
        $pj->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        $jobsBefore = DB::table('jobs')->count();
        $requestId = null;

        try {
            DB::transaction(function () use ($unit, $requester, &$requestId): void {
                $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Rollback test']);
                $requestId = $request->id;
                app(RoleEmailDispatcher::class)->assetRequestPending($request);
                throw new RuntimeException('simulate outer business rollback');
            });
        } catch (RuntimeException) {
        }

        $this->assertDatabaseMissing('email_notification_logs', ['reference_id' => (string) $requestId]);
        $this->assertDatabaseMissing('asset_requests', ['id' => $requestId]);
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        Mail::assertNothingOutgoing();
    }

    public function test_recovery_never_requeues_terminal_delivery_states(): void
    {
        $this->useDatabaseQueue();
        foreach (['sent', 'failed', 'skipped'] as $status) {
            EmailNotificationLog::create([
                'event_type' => 'terminal_'.$status,
                'category' => 'requests',
                'subject' => 'Terminal test',
                'dedupe_key' => hash('sha256', $status.uniqid('', true)),
                'status' => $status,
                'error_code' => 'enqueue_pending',
                'updated_at' => now()->subMinutes(10),
            ]);
        }
        Artisan::call('email-notifications:recover-queue');
        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertSame(3, EmailNotificationLog::whereIn('status', ['sent', 'failed', 'skipped'])->where('error_code', 'enqueue_pending')->count());
    }

    public function test_recovery_marks_ambiguous_started_delivery_for_manual_review_instead_of_resending(): void
    {
        $log = EmailNotificationLog::create([
            'event_type' => 'ambiguous_delivery',
            'category' => 'requests',
            'subject' => 'Ambiguous delivery',
            'dedupe_key' => hash('sha256', uniqid('', true)),
            'status' => 'queued',
            'attempts' => 1,
            'error_code' => 'enqueue_pending',
        ]);
        $log->forceFill(['updated_at' => now()->subMinutes(10)])->save();

        Artisan::call('email-notifications:recover-queue');

        $this->assertSame('failed', $log->fresh()->status);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);
        $this->assertSame(0, DB::table('jobs')->count());
    }

    public function test_job_timeout_is_below_database_queue_retry_after(): void
    {
        $job = new SendSinadasEmail(1);
        $retryAfter = (int) config('queue.connections.database.retry_after');

        $this->assertSame(60, $job->timeout);
        $this->assertGreaterThan($job->timeout, $retryAfter);
    }

    public function test_worker_rechecks_email_status_account_preferences_and_unit_scope(): void
    {
        Mail::fake();
        foreach ([
            'changed_email' => fn (User $u) => $u->forceFill(['email' => 'new-'.$u->id.'@example.test'])->save(),
            'inactive' => fn (User $u) => $u->forceFill(['status' => 'Nonaktif'])->save(),
            'unverified' => fn (User $u) => $u->forceFill(['email_verified_at' => null])->save(),
            'global_off' => fn (User $u) => $u->forceFill(['email_notifications_enabled' => false])->save(),
            'category_off' => fn (User $u) => $u->forceFill(['email_notification_preferences' => ['requests' => false]])->save(),
            'invalid_email' => fn (User $u) => $u->forceFill(['email' => 'invalid-address'])->save(),
            'cross_unit' => fn (User $u) => $u->forceFill(['level' => 'Kalab', 'unit_id' => \App\Models\Unit::factory()->create()->id])->save(),
        ] as $case => $change) {
            [$request, $pj] = $this->requestAndProcurementRecipient();
            $log = EmailNotificationLog::create([
                'user_id' => $pj->id,
                'recipient_email' => $pj->email,
                'event_type' => 'recheck_'.$case,
                'category' => 'requests',
                'subject' => 'Eligibility test',
                'reference_type' => 'asset_request',
                'reference_id' => (string) $request->id,
                'dedupe_key' => hash('sha256', $case.uniqid('', true)),
                'status' => 'queued',
                'metadata' => ['title' => 'Eligibility test'],
                'action_url' => route('requests.show', $request),
            ]);
            $change($pj);
            app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
            $this->assertSame('skipped', $log->fresh()->status, $case);
        }
        Mail::assertNothingOutgoing();
    }

    public function test_pretransport_retries_are_counted_and_permanent_failure_is_recorded(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'pretransport-failure');
        $job = new AlwaysFailBeforeTransportJob($log->id);
        for ($attempt = 0; $attempt < 3; $attempt++) {
            try { $job->handle(app(RoleEmailDispatcher::class)); } catch (RuntimeException) {}
        }
        $this->assertSame(3, $log->fresh()->attempts);
        $this->assertSame('delivery_pre_transport_failed', $log->fresh()->error_code);
        Mail::assertNothingOutgoing();

        $job->failed(new RuntimeException('transport unavailable'));
        $failedAt = $log->fresh()->failed_at;
        $job->failed(new RuntimeException('transport unavailable'));
        $this->assertSame('failed', $log->fresh()->status);
        $this->assertSame('delivery_pre_transport_failed', $log->fresh()->error_code);
        $this->assertTrue($failedAt->equalTo($log->fresh()->failed_at));
        $this->assertStringNotContainsString('credential', strtolower((string) $log->fresh()->error_message));
    }

    public function test_transport_outcome_unknown_is_preserved_after_retries_and_repeated_failed_callbacks(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'transport-outcome-unknown');
        $job = new AlwaysFailDuringTransportJob($log->id);

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try { $job->handle(app(RoleEmailDispatcher::class)); } catch (RuntimeException) {}
        }

        $this->assertSame(3, $log->fresh()->attempts);
        $this->assertSame('queued', $log->fresh()->status);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);

        $job->failed(new RuntimeException('transport outcome uncertain'));
        $failedAt = $log->fresh()->failed_at;
        $job->failed(new RuntimeException('duplicate callback'));

        $this->assertSame('failed', $log->fresh()->status);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);
        $this->assertTrue($failedAt->equalTo($log->fresh()->failed_at));

        $this->useDatabaseQueue();
        $log->forceFill(['updated_at' => now()->subMinutes(10)])->save();
        Artisan::call('email-notifications:recover-queue');
        Artisan::call('email-notifications:recover-queue');
        $this->assertSame('failed', $log->fresh()->status);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);
        $this->assertSame(0, DB::table('jobs')->count());
    }

    public function test_crash_after_transport_acceptance_can_retry_and_is_at_least_once(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'posttransport-failure');
        try { (new AcceptedThenCrashJob($log->id))->handle(app(RoleEmailDispatcher::class)); } catch (RuntimeException) {}
        $this->assertSame(1, $log->fresh()->attempts);
        $this->assertSame('queued', $log->fresh()->status);
        Mail::assertSent(SinadasActionMail::class, 1);

        app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
        $this->assertSame('sent', $log->fresh()->status);
        $this->assertSame(2, $log->fresh()->attempts);
        Mail::assertSent(SinadasActionMail::class, 2);
    }

    public function test_acceptance_followed_by_sent_log_failure_remains_unknown_after_final_retry(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'accepted-then-status-write-failed');
        $job = new AcceptedThenCrashJob($log->id);

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try { $job->handle(app(RoleEmailDispatcher::class)); } catch (RuntimeException) {}
        }

        Mail::assertSent(SinadasActionMail::class, 3);
        $this->assertSame(3, $log->fresh()->attempts);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);

        $job->failed(new RuntimeException('sent log update failed'));
        $failedAt = $log->fresh()->failed_at;
        $job->failed(new RuntimeException('repeated callback'));

        $this->assertSame('failed', $log->fresh()->status);
        $this->assertSame('delivery_outcome_unknown', $log->fresh()->error_code);
        $this->assertTrue($failedAt->equalTo($log->fresh()->failed_at));
    }

    public function test_recovery_is_idempotent_when_a_retry_has_already_enqueued_the_job(): void
    {
        $this->useDatabaseQueue();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'recovery-idempotency');
        $log->forceFill([
            'error_code' => 'enqueue_pending',
            'enqueue_attempts' => 1,
            'updated_at' => now()->subMinutes(10),
        ])->save();

        Artisan::call('email-notifications:recover-queue');
        $log->refresh();
        $jobId = $log->queue_job_id;
        $jobsAfterFirstRun = DB::table('jobs')->count();

        $log->forceFill(['updated_at' => now()->subMinutes(10)])->save();
        Artisan::call('email-notifications:recover-queue');

        $this->assertSame('queued', $log->fresh()->status);
        $this->assertSame($jobId, $log->fresh()->queue_job_id);
        $this->assertSame($jobsAfterFirstRun, DB::table('jobs')->count());
    }

    public function test_duplicate_jobs_for_one_log_send_only_once_after_success(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $log = $this->makeQueuedLog($request, $pj, 'duplicate-worker');
        app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
        app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
        Mail::assertSent(SinadasActionMail::class, 1);
    }

    public function test_dispatched_mailable_omits_sensitive_asset_and_credential_fields(): void
    {
        Mail::fake();
        [$request, $pj] = $this->requestAndProcurementRecipient();
        app(RoleEmailDispatcher::class)->assetRequestPending($request);
        $log = EmailNotificationLog::where('user_id', $pj->id)->firstOrFail();
        if ($log->status === 'queued') {
            app(SendSinadasEmail::class, ['emailNotificationLogId' => $log->id])->handle(app(RoleEmailDispatcher::class));
        }

        Mail::assertSent(SinadasActionMail::class, function (SinadasActionMail $mail): bool {
            $body = strtolower($mail->render());
            return ! str_contains($body, 'product_key')
                && ! str_contains($body, 'password')
                && ! str_contains($body, 'verification token')
                && ! str_contains($body, 'smtp credential');
        });
    }

    public function test_database_notification_remains_when_related_email_delivery_fails(): void
    {
        [$request, $pj] = $this->requestAndProcurementRecipient();
        $borrowing = new Borrowing([
            'borrowing_id' => 'BRW-EMAIL-HARDENING',
            'borrower_name' => $pj->name,
            'return_date' => now()->subDay(),
            'requester_unit_snapshot' => 'Unit pengujian',
        ]);
        $borrowing->id = 999001;
        $pj->notify(new BorrowingOverdueReminder($borrowing, [], 1, 'email-hardening-regression'));
        $notificationId = $pj->notifications()->firstOrFail()->id;
        $log = $this->makeQueuedLog($request, $pj, 'database-notification-regression');
        try { (new AlwaysFailBeforeTransportJob($log->id))->handle(app(RoleEmailDispatcher::class)); } catch (RuntimeException) {}
        $this->assertDatabaseHas('notifications', ['id' => $notificationId, 'notifiable_id' => $pj->id]);
    }

    private function useDatabaseQueue(): void
    {
        config(['queue.default' => 'database', 'queue.connections.database.connection' => null, 'queue.connections.database.table' => 'jobs']);
        $this->resetQueueManager();
    }

    private function resetQueueManager(): void
    {
        $this->app->forgetInstance('queue');
        Queue::clearResolvedInstance('queue');
    }

    private function requestAndProcurementRecipient(): array
    {
        $unit = \App\Models\Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $pj = User::factory()->create(['unit_id' => $unit->id, 'level' => 'PJ Pengadaan']);
        $pj->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Test']);
        return [$request, $pj];
    }

    private function makeQueuedLog(AssetRequest $request, User $pj, string $seed): EmailNotificationLog
    {
        return EmailNotificationLog::create([
            'user_id' => $pj->id, 'recipient_email' => $pj->email, 'event_type' => $seed,
            'category' => 'requests', 'subject' => 'Test', 'reference_type' => 'asset_request',
            'reference_id' => (string) $request->id, 'dedupe_key' => hash('sha256', $seed.uniqid('', true)),
            'status' => 'queued', 'metadata' => ['title' => 'Test'], 'action_url' => route('requests.show', $request),
        ]);
    }
}

class AlwaysFailBeforeTransportJob extends SendSinadasEmail
{
    protected function makeMessage(User $recipient, EmailNotificationLog $log, array $metadata): \Illuminate\Mail\Mailable
    {
        throw new RuntimeException('message preparation failed before transport');
    }
}

class AlwaysFailDuringTransportJob extends SendSinadasEmail
{
    protected function sendToTransport(string $recipientEmail, \Illuminate\Mail\Mailable $message): void
    {
        throw new RuntimeException('transport acceptance is unknown');
    }
}

class AcceptedThenCrashJob extends SendSinadasEmail
{
    protected function markSent(EmailNotificationLog $log): void
    {
        throw new RuntimeException('simulated worker crash after transport acceptance');
    }
}

