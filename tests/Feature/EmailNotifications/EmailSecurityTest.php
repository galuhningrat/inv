<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailSecurityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_signed_link_rejects_tampered_email_hash_and_expired_signature(): void
    {
        $user = User::factory()->unverified()->create();
        $tampered = URL::temporarySignedRoute('email-notifications.verify', now()->addMinutes(10), ['user' => $user->id, 'hash' => sha1('other@example.test')]);
        $this->get($tampered)->assertForbidden();
        $expired = URL::temporarySignedRoute('email-notifications.verify', now()->subMinutes(1), ['user' => $user->id, 'hash' => sha1($user->email)]);
        $this->get($expired)->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_preference_endpoint_cannot_target_another_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $response = $this->actingAs($user)->put(route('profile.notifications.update', ['user' => $other->id]), ['email_notifications_enabled' => '1']);
        $response->assertRedirect();
        $this->assertFalse($other->fresh()->email_notifications_enabled);
    }
}
