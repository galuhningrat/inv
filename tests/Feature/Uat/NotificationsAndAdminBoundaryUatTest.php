<?php

namespace Tests\Feature\Uat;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Notifications\Notification;
use Tests\TestCase;

class NotificationsAndAdminBoundaryUatTest extends TestCase
{
    use DatabaseTransactions;

    public function test_global_notification_controls_only_mutate_the_authenticated_users_inbox(): void
    {
        $owner = User::factory()->create(['level' => 'Administrasi']);
        $other = User::factory()->create(['level' => 'Admin']);
        $owner->notify(new class extends Notification {
            public function via(object $notifiable): array { return ['database']; }
            public function toArray(object $notifiable): array { return ['title' => 'UAT owner notification']; }
        });
        $other->notify(new class extends Notification {
            public function via(object $notifiable): array { return ['database']; }
            public function toArray(object $notifiable): array { return ['title' => 'UAT other notification']; }
        });
        $otherNotification = $other->notifications()->firstOrFail();

        $this->actingAs($owner)->get(route('guides.index'))->assertOk()
            ->assertSee('Notifikasi')->assertSee('class="notification-count">1</span>', false);
        $this->actingAs($owner)->post(route('notifications.read', $otherNotification->id))->assertNotFound();
        $this->assertNull($otherNotification->fresh()->read_at);
        $this->actingAs($owner)->post(route('notifications.read-all'))->assertRedirect();
        $this->assertNotNull($owner->notifications()->firstOrFail()->fresh()->read_at);
        $this->assertNull($otherNotification->fresh()->read_at);

        $this->actingAs($owner)->get(route('dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('activity-logs.index'))->assertForbidden();
    }
}
