<?php

namespace Tests\Feature\EmailNotifications;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class EmailWorkerConcurrencyTest extends TestCase
{
    public function test_database_cache_lock_prevents_a_second_worker_from_claiming_the_same_log(): void
    {
        $key = 'email-notification-send:test-'.bin2hex(random_bytes(8));
        $firstWorker = Cache::store('database')->lock($key, 120);
        $secondWorker = Cache::store('database')->lock($key, 120);

        try {
            $this->assertTrue($firstWorker->get());
            $this->assertFalse($secondWorker->get());
        } finally {
            $firstWorker->release();
        }

        $this->assertTrue($secondWorker->get());
        $secondWorker->release();
    }
}
