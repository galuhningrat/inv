<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\AssetRequest;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailDeepLinkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_action_link_uses_named_authorized_request_route_without_credentials(): void
    {
        $unit = Unit::factory()->create();
        $owner = User::factory()->create(['unit_id' => $unit->id, 'level' => 'Kalab']);
        $request = AssetRequest::create(['requester_id' => $owner->id, 'unit_id' => $unit->id, 'status' => 'Pending', 'priority' => 'Normal', 'reason' => 'Test']);
        $url = route('requests.show', $request);
        $this->assertStringStartsWith(config('app.url'), $url);
        $this->assertStringContainsString('/requests/'.$request->id, $url);
        $this->assertStringNotContainsString('token=', $url);
        $this->actingAs($owner)->get($url)->assertOk();
    }
}
