<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\User;
use App\Policies\AssetPolicy;
use App\Policies\AssetRequestPolicy;
use App\Policies\BorrowingPolicy;
use App\Policies\MaintenancePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthorizationFoundationTest extends TestCase
{
    public function test_canonical_role_catalog_matches_the_configured_role_map(): void
    {
        $levels = config('permissions.levels');
        $roleMap = config('permissions.roles');

        $this->assertCount(count($levels), array_unique($levels));
        $this->assertSame([], array_diff($levels, array_keys($roleMap)));
        $this->assertSame([], array_diff(array_keys($roleMap), $levels));
        $this->assertContains('Administrasi', $levels);
        $this->assertNotContains('Staf Administrasi Unit', $levels);
        $this->assertNotContains('Sarana dan Prasarana', $levels);
        $this->assertNotContains('Penanggung Jawab Pengadaan', $levels);
    }

    public function test_module_and_report_gates_use_the_canonical_role_grants(): void
    {
        $dosen = new User(['level' => 'Dosen']);
        $administrasi = new User(['level' => 'Administrasi']);
        $sarpras = new User(['level' => 'Sarpras']);

        $this->assertTrue(Gate::forUser($dosen)->allows('access-module', 'borrowing'));
        $this->assertFalse(Gate::forUser($dosen)->allows('access-module', 'users'));
        $this->assertTrue(Gate::forUser($administrasi)->allows('access-module', 'dashboard'));
        $this->assertFalse(Gate::forUser($administrasi)->allows('access-module', 'users'));
        $this->assertTrue(Gate::forUser($sarpras)->allows('view-report', 'financial'));
        $this->assertFalse(Gate::forUser($dosen)->allows('view-report', 'financial'));
    }

    public function test_module_middleware_delegates_access_to_the_module_gate(): void
    {
        Route::middleware(['auth', 'level:borrowing'])
            ->get('/__authorization-foundation/borrowing', fn () => response('allowed'));

        $this->actingAs(new User(['level' => 'Dosen']))
            ->get('/__authorization-foundation/borrowing')
            ->assertOk()
            ->assertSeeText('allowed');

        $this->actingAs(new User(['level' => 'Administrasi']))
            ->get('/__authorization-foundation/borrowing')
            ->assertForbidden();
    }

    public function test_all_existing_policies_are_explicitly_registered(): void
    {
        $this->assertInstanceOf(AssetPolicy::class, Gate::getPolicyFor(Asset::class));
        $this->assertInstanceOf(AssetRequestPolicy::class, Gate::getPolicyFor(AssetRequest::class));
        $this->assertInstanceOf(BorrowingPolicy::class, Gate::getPolicyFor(Borrowing::class));
        $this->assertInstanceOf(MaintenancePolicy::class, Gate::getPolicyFor(Maintenance::class));
    }

    public function test_asset_policy_keeps_unit_and_role_boundaries(): void
    {
        $policy = new AssetPolicy;
        $asset = new Asset(['unit_id' => 10]);
        $kalabOwnUnit = new User(['level' => 'Kalab', 'unit_id' => 10]);
        $kalabOtherUnit = new User(['level' => 'Kalab', 'unit_id' => 11]);
        $student = new User(['level' => 'Mahasiswa', 'unit_id' => 10]);

        $this->assertTrue($policy->update($kalabOwnUnit, $asset));
        $this->assertFalse($policy->update($kalabOtherUnit, $asset));
        $this->assertFalse($policy->update($student, $asset));
    }
}
