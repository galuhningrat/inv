<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\AssetRequest;
use App\Models\EmailNotificationLog;
use App\Models\Unit;
use App\Models\User;
use App\Services\RoleEmailDispatcher;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AssetRequestEmailTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pilot_transitions_record_recipient_scoped_logs_once_per_transition(): void
    {
        $unit = Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $rektor = User::factory()->create(['level' => 'Rektor']);
        $pj = User::factory()->create(['level' => 'PJ Pengadaan']);
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        foreach ([$requester, $rektor, $pj, $sarpras] as $user) $user->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Test']);
        $dispatcher = app(RoleEmailDispatcher::class);
        $dispatcher->assetRequestPending($request);
        $request->update(['status' => 'Diverifikasi']);
        $dispatcher->assetRequestVerified($request, 101);
        $request->update(['status' => 'Dana Cair']);
        $dispatcher->assetRequestDisbursed($request, 102);
        $this->assertSame(4, EmailNotificationLog::where('reference_id', (string) $request->id)->whereIn('status', ['queued', 'sent'])->count());
        $this->assertTrue(EmailNotificationLog::where('reference_id', (string) $request->id)->where('action_url', route('requests.show', $request))->exists());
    }
}
