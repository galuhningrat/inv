<?php

namespace Tests\Feature\EmailNotifications;

use App\Mail\SinadasActionMail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_signed_expiring_link_verifies_address_without_authenticating(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('email-notifications.verify', now()->addMinutes(10), ['user' => $user->id, 'hash' => sha1($user->email)]);
        $this->get($url)->assertOk()->assertSee('Email terverifikasi');
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertGuest();
    }

    public function test_verification_request_sends_separate_mailable_when_transport_is_configured(): void
    {
        Mail::fake();
        config(['mail.default' => 'array']);
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->post(route('profile.notifications.verification'))->assertRedirect();
        Mail::assertSent(SinadasActionMail::class, fn ($mail) => $mail->viewName === 'emails.verify-notification-email');
    }

    public function test_administrative_email_change_resets_verification(): void
    {
        $admin = User::factory()->create(['level' => 'Admin']);
        $target = User::factory()->create(['level' => 'Dosen', 'email_verified_at' => now()]);
        $oldLink = URL::temporarySignedRoute('email-notifications.verify', now()->addMinutes(10), [
            'user' => $target->id, 'hash' => sha1($target->email),
        ]);
        $this->actingAs($admin)->put(route('users.update', $target), [
            'name' => $target->name,
            'username' => $target->username,
            'email' => 'changed-'.$target->id.'@example.test',
            'level' => $target->level,
            'unit_id' => $target->unit_id,
            'status' => 'Aktif',
        ])->assertRedirect();
        $this->assertNull($target->fresh()->email_verified_at);
        $this->get($oldLink)->assertForbidden();
    }

    public function test_unchanged_email_keeps_verification_and_unverified_user_can_login(): void
    {
        $admin = User::factory()->create(['level' => 'Admin']);
        $target = User::factory()->create(['level' => 'Dosen', 'email_verified_at' => now()]);
        $verifiedAt = $target->email_verified_at;
        $this->actingAs($admin)->put(route('users.update', $target), [
            'name' => $target->name,
            'username' => $target->username,
            'email' => $target->email,
            'level' => $target->level,
            'unit_id' => $target->unit_id,
            'status' => 'Aktif',
        ])->assertRedirect();
        $this->assertTrue($target->fresh()->email_verified_at->equalTo($verifiedAt));

        auth()->logout();
        $unverified = User::factory()->unverified()->create([
            'username' => 'unverified-login-'.$target->id,
            'password' => 'Valid-test-password-123',
            'status' => 'Aktif',
        ]);
        $this->post('/login', ['username' => $unverified->username, 'password' => 'Valid-test-password-123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($unverified);
    }
}
