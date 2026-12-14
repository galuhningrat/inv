<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\AssetRequest;
use App\Models\EmailNotificationLog;
use App\Models\Unit;
use App\Models\User;
use App\Services\RoleEmailDispatcher;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailRecipientResolverTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pending_request_resolves_only_eligible_configured_procurement_role_and_deduplicates(): void
    {
        $unit = Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $recipient = User::factory()->create(['unit_id' => $unit->id, 'level' => 'PJ Pengadaan']);
        $recipient->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        $inactive = User::factory()->create(['unit_id' => $unit->id, 'level' => 'PJ Pengadaan', 'status' => 'Nonaktif']);
        $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Test']);
        $dispatcher = app(RoleEmailDispatcher::class);
        $dispatcher->assetRequestPending($request);
        $dispatcher->assetRequestPending($request);
        $this->assertSame(1, EmailNotificationLog::where('user_id', $recipient->id)->count());
        $this->assertSame(0, EmailNotificationLog::where('user_id', $inactive->id)->count());
        $this->assertContains(EmailNotificationLog::where('user_id', $recipient->id)->value('status'), ['queued', 'sent']);
    }

    public function test_requester_decision_does_not_resolve_to_a_different_unit_user(): void
    {
        $unitA = Unit::factory()->create();
        $unitB = Unit::factory()->create();
        $requester = User::factory()->create(['unit_id' => $unitA->id, 'level' => 'Kalab']);
        $otherUnitUser = User::factory()->create(['unit_id' => $unitB->id, 'level' => 'Kalab']);
        foreach ([$requester, $otherUnitUser] as $user) {
            $user->forceFill(['email_notifications_enabled' => true, 'email_notification_preferences' => ['requests' => true]])->save();
        }
        $request = AssetRequest::create(['requester_id' => $requester->id, 'unit_id' => $unitA->id, 'status' => 'Ditolak', 'priority' => 'Normal', 'reason' => 'Test']);

        app(RoleEmailDispatcher::class)->assetRequestRequesterDecision($request, 501, 'rejected');

        $this->assertSame(1, EmailNotificationLog::where('reference_id', (string) $request->id)->count());
        $this->assertSame($requester->id, EmailNotificationLog::where('reference_id', (string) $request->id)->value('user_id'));
        $this->assertContains(EmailNotificationLog::where('user_id', $requester->id)->value('status'), ['queued', 'sent']);
    }
}
