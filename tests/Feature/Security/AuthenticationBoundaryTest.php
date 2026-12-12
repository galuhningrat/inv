<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthenticationBoundaryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_inactive_account_cannot_establish_an_authenticated_session(): void
    {
        $user = User::factory()->create([
            'username' => 'disabled-security-user',
            'password' => 'Valid-test-password-123',
            'level' => 'Dosen',
            'status' => 'Nonaktif',
        ]);

        $this->post('/login', ['username' => $user->username, 'password' => 'Valid-test-password-123'])
            ->assertRedirect()
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_authenticated_session_is_invalidated_by_logout(): void
    {
        $user = User::factory()->create(['level' => 'Dosen', 'status' => 'Aktif']);

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
