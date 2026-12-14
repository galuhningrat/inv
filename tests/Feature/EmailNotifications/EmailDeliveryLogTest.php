<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\EmailNotificationLog;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailDeliveryLogTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dedupe_key_is_unique_and_status_is_auditable(): void
    {
        $attrs = ['event_type' => 'test', 'category' => 'requests', 'subject' => 'Test', 'dedupe_key' => hash('sha256', uniqid('', true)), 'status' => 'queued'];
        $log = EmailNotificationLog::create($attrs);
        $log->update(['status' => 'sent', 'sent_at' => now(), 'attempts' => 1]);
        $this->assertSame('sent', $log->fresh()->status);
        $this->expectException(QueryException::class);
        EmailNotificationLog::create($attrs);
    }
}
