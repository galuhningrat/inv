<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailPreferenceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_email_delivery_requires_all_user_and_category_gates(): void
    {
        $user = User::factory()->create(['status' => 'Aktif', 'email_verified_at' => now()]);
        $user->forceFill(['email_notifications_enabled' => false, 'email_notification_preferences' => ['requests' => true]])->save();
        $this->assertFalse($user->fresh()->wantsEmailNotification('requests'));
        $user->forceFill(['email_notifications_enabled' => true])->save();
        $this->assertTrue($user->fresh()->wantsEmailNotification('requests'));
        $user->forceFill(['email_notification_preferences' => ['requests' => false]])->save();
        $this->assertFalse($user->fresh()->wantsEmailNotification('requests'));
        $this->assertFalse($user->fresh()->wantsEmailNotification('unknown'));
        $user->forceFill(['email_notification_preferences' => ['requests' => true], 'email_verified_at' => null])->save();
        $this->assertFalse($user->fresh()->wantsEmailNotification('requests'));
    }

    public function test_profile_preferences_are_self_service_and_categories_are_allowlisted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('profile.notifications.edit'))->assertOk();
        $this->actingAs($user)->put(route('profile.notifications.update'), [
            'email_notifications_enabled' => '1', 'preferences' => ['requests' => '1', 'unknown' => '1'],
        ])->assertSessionHasErrors('preferences');
        $this->assertFalse($user->fresh()->email_notifications_enabled);
        $this->actingAs($user)->put(route('profile.notifications.update'), [
            'email_notifications_enabled' => '1', 'preferences' => ['requests' => '1'],
        ])->assertRedirect();
        $this->assertTrue($user->fresh()->email_notifications_enabled);
        $this->assertTrue($user->fresh()->email_notification_preferences['requests']);
    }
}
