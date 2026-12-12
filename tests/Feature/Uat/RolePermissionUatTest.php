<?php

namespace Tests\Feature\Uat;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RolePermissionUatTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_actual_roles_are_checked_through_the_real_module_middleware(): void
    {
        $roles = config('permissions.levels');
        $this->assertCount(13, $roles);

        $modules = ['dashboard', 'assets-inv', 'borrowing', 'maintenance', 'users', 'requests', 'reports', 'qrCode'];

        foreach ($modules as $module) {
            Route::middleware(['auth', 'level:' . $module])
                ->get('/__uat/module/' . $module, fn () => response('allowed'));

            foreach ($roles as $role) {
                $user = User::factory()->create(['level' => $role]);
                $expected = in_array($module, config('permissions.roles.' . $role, []), true) ? 200 : 403;

                $this->actingAs($user)->get('/__uat/module/' . $module)->assertStatus($expected);
            }
        }
    }

    public function test_administrasi_is_dashboard_only_and_wakil_rektor_is_not_an_active_role(): void
    {
        $this->assertSame(['dashboard'], config('permissions.roles.Administrasi'));
        $this->assertNotContains('Wakil Rektor', config('permissions.levels'));

        Route::middleware(['auth', 'level:reports'])
            ->get('/__uat/administrasi/reports', fn () => response('allowed'));

        $administrasi = User::factory()->create(['level' => 'Administrasi']);
        $this->actingAs($administrasi)->get('/__uat/administrasi/reports')->assertForbidden();
    }
}
