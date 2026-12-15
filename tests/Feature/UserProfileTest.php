<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Unit;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_own_profile_and_account_context(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengguna Profil',
            'username' => 'profil-saya',
            'email' => 'profil@example.test',
            'level' => 'Kalab',
            'status' => 'Aktif',
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk()
            ->assertSeeText('Pengguna Profil')
            ->assertSeeText('@profil-saya')
            ->assertSeeText('profil@example.test')
            ->assertSeeText('Kalab')
            ->assertSeeText('Aktif')
            ->assertSeeText('Belum terverifikasi')
            ->assertSee(route('profile.notifications.edit'))
            ->assertSee('darkMode', false)
            ->assertSee('toggleDarkMode()', false);
    }

    public function test_non_administrative_role_can_access_own_profile_without_user_management_access(): void
    {
        $student = User::factory()->create(['level' => 'Mahasiswa']);

        $this->actingAs($student)->get(route('profile.show'))->assertOk();
        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_and_profile_actions_require_authentication(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));
        $this->patch(route('profile.update'), ['name' => 'Tidak Sah'])->assertRedirect(route('login'));
        $this->put(route('profile.password.update'), [])->assertRedirect(route('login'));
    }

    public function test_profile_query_parameters_cannot_select_another_users_account(): void
    {
        $signedIn = User::factory()->create(['name' => 'Akun Saya']);
        $other = User::factory()->create(['name' => 'Akun Lain']);

        $this->actingAs($signedIn)
            ->get(route('profile.show', ['user_id' => $other->id]))
            ->assertOk()
            ->assertSeeText('Akun Saya')
            ->assertDontSeeText('Akun Lain');

        $this->assertFalse((new UserPolicy)->viewOwnProfile($signedIn, $other));
        $this->assertFalse((new UserPolicy)->updateOwnProfile($signedIn, $other));
    }

    public function test_user_can_update_only_name_and_own_avatar(): void
    {
        Storage::fake('public');
        $ownUnit = Unit::factory()->create();
        $otherUnit = Unit::factory()->create();
        Storage::disk('public')->put('avatars/previous.png', 'previous-avatar');
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'username' => 'user-awal',
            'email' => 'awal@example.test',
            'level' => 'Kalab',
            'unit_id' => $ownUnit->id,
            'status' => 'Aktif',
            'avatar' => 'avatars/previous.png',
        ]);
        $other = User::factory()->create(['name' => 'Jangan Diubah', 'unit_id' => $otherUnit->id]);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Baru',
            'username' => 'user-diubah',
            'email' => 'ubah@example.test',
            'level' => 'Admin',
            'unit_id' => $otherUnit->id,
            'status' => 'Nonaktif',
            'user_id' => $other->id,
        ])->assertRedirect(route('profile.show', ['section' => 'identity']));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('user-awal', $user->username);
        $this->assertSame('awal@example.test', $user->email);
        $this->assertSame('Kalab', $user->level);
        $this->assertSame($ownUnit->id, $user->unit_id);
        $this->assertSame('Aktif', $user->status);
        $this->assertSame('Jangan Diubah', $other->fresh()->name);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Baru',
            'avatar' => UploadedFile::fake()->image('profile.png', 40, 40),
        ])->assertRedirect(route('profile.show', ['section' => 'identity']));

        $user->refresh();
        $this->assertStringStartsWith('avatars/', $user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
        Storage::disk('public')->assertMissing('avatars/previous.png');
    }

    public function test_profile_update_rejects_invalid_name_and_avatar_files(): void
    {
        $user = User::factory()->create(['name' => 'Tetap Sama']);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => str_repeat('x', 256),
            'avatar' => UploadedFile::fake()->create('avatar.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['name', 'avatar']);

        $this->assertSame('Tetap Sama', $user->fresh()->name);
    }

    public function test_password_change_requires_current_password_and_keeps_current_session(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $response = $this->actingAs($user)->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-safe-password',
            'password_confirmation' => 'new-safe-password',
        ]);
        $response->assertRedirect(route('profile.show', ['section' => 'security']))
            ->assertSessionHas('success')
            ->assertDontSee('new-safe-password');

        $this->assertAuthenticatedAs($user->fresh());
        $this->assertTrue(Hash::check('new-safe-password', $user->fresh()->password));
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_change_rejects_wrong_current_short_same_and_mismatched_passwords(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $this->actingAs($user);

        $this->put(route('profile.password.update'), [
            'current_password' => 'incorrect',
            'password' => 'new-safe-password',
            'password_confirmation' => 'new-safe-password',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');

        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-safe-password',
            'password_confirmation' => 'different-safe-password',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_profile_dropdown_links_to_profile_notifications_and_official_logout_route(): void
    {
        $user = User::factory()->create([
            'name' => 'Navbar Profile',
            'username' => 'navbar-user',
            'level' => 'Sarpras',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Navbar Profile')
            ->assertSeeText('navbar-user')
            ->assertSee(route('profile.show'))
            ->assertSee(route('profile.notifications.edit'))
            ->assertSee(route('logout'))
            ->assertSee("event.key !== 'Escape'", false)
            ->assertSee('name="_token"', false);
    }

    public function test_notification_settings_remain_scoped_to_the_authenticated_user(): void
    {
        $user = User::factory()->create(['email_notifications_enabled' => false]);
        $other = User::factory()->create(['email_notifications_enabled' => false]);

        $this->actingAs($user)->get(route('profile.notifications.edit'))->assertOk();
        $this->put(route('profile.notifications.update'), [
            'email_notifications_enabled' => '1',
            'preferences' => ['requests' => '1'],
            'user_id' => $other->id,
        ])->assertRedirect(route('profile.notifications.edit'));

        $this->assertTrue($user->fresh()->email_notifications_enabled);
        $this->assertFalse($other->fresh()->email_notifications_enabled);
    }
}
