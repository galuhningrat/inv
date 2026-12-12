<?php

namespace Tests\Feature\Uat;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OperationalWorkflowUatTest extends TestCase
{
    use DatabaseTransactions;

    public function test_multi_item_borrowing_and_overlapping_request_are_checked(): void
    {
        [$unitA, $assetA, $assetB] = $this->assetFixture('Borrow-UAT');
        $unitB = Unit::factory()->create(['type' => 'Lab', 'category' => 'Laboratorium']);
        $borrower = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $unitA->id]);
        $otherBorrower = User::factory()->create(['level' => 'Dosen', 'unit_id' => $unitB->id]);

        $this->actingAs($borrower)->post(route('borrowings.store'), $this->borrowingPayload($borrower, [$assetA, $assetB]))
            ->assertRedirect();
        $borrowing = Borrowing::where('borrower_user_id', $borrower->id)->latest('id')->firstOrFail();
        $this->assertCount(2, $borrowing->items);
        $this->assertSame([1, 1], $borrowing->items->pluck('requested_quantity')->all());

        $this->actingAs($otherBorrower)->post(route('borrowings.store'), $this->borrowingPayload($otherBorrower, [$assetA]))
            ->assertSessionHasErrors('items');
        $this->assertSame(1, Borrowing::where('asset_id', $assetA->id)->count());
    }

    public function test_routine_and_emergency_maintenance_follow_distinct_authorized_paths(): void
    {
        [$unit, $routineAsset, $emergencyAsset] = $this->assetFixture('Maint-UAT');
        $reporter = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $unit->id]);
        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $unit->id]);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $unit->id]);

        $this->actingAs($reporter)->post(route('maintenances.store'), [
            'asset_id' => $routineAsset->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(),
            'description' => 'Keluhan perawatan rutin UAT',
        ])->assertSessionHasNoErrors();
        $routine = Maintenance::where('asset_id', $routineAsset->id)->latest('id')->firstOrFail();
        $this->actingAs($kalab)->post(route('maintenances.verify', $routine), ['verification_notes' => 'Diterima untuk pemeriksaan'])
            ->assertRedirect(route('maintenances.show', $routine));
        $this->assertSame('Diterima', $routine->fresh()->status);
        $this->assertSame('Maintenance', $routineAsset->fresh()->status);

        $this->actingAs($reporter)->post(route('maintenances.store'), [
            'asset_id' => $emergencyAsset->id, 'type' => 'Emergensi', 'maintenance_date' => now()->toDateString(),
            'description' => 'Insiden listrik UAT', 'incident' => [
                'detected_at' => now()->subMinutes(3)->format('Y-m-d H:i:s'),
                'location' => $emergencyAsset->location, 'chronology' => 'Bau terbakar terdeteksi.',
                'condition' => 'Berbau terbakar', 'operational_impact' => 'Operasional dihentikan', 'urgency' => 'Tinggi',
            ],
        ])->assertSessionHasNoErrors();
        $emergency = Maintenance::where('asset_id', $emergencyAsset->id)->latest('id')->firstOrFail();
        $this->assertSame('Menunggu Konfirmasi Unit', $emergency->status);
        $this->actingAs($kalab)->post(route('maintenances.confirm-emergency', $emergency), ['secure_area' => 1, 'notes' => 'Area diamankan'])
            ->assertRedirect();
        $this->actingAs($sarpras)->post(route('maintenances.activate-emergency', $emergency), ['priority' => 'Tinggi'])
            ->assertRedirect();
        $this->assertSame('Maintenance', $emergencyAsset->fresh()->status);
    }

    /** @return array{Unit, Asset, Asset} */
    private function assetFixture(string $label): array
    {
        $unit = Unit::factory()->create(['type' => 'Lab', 'category' => 'Laboratorium']);
        $category = AssetCategory::firstOrCreate(['code' => 'OUT'], ['name' => 'Operational UAT', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'OUT'], ['name' => 'Operational UAT device', 'asset_category_id' => $category->id]);
        $assets = [];
        foreach (['A', 'B'] as $suffix) {
            $batch = AssetBatch::forceCreate([
                'asset_type_id' => $type->id, 'name' => $label . ' ' . $suffix,
                'price' => 100000, 'purchase_date' => now()->subYear(),
            ]);
            $assets[] = Asset::forceCreate([
                'asset_id' => $label . '/' . $unit->id . '/' . $suffix, 'asset_batch_id' => $batch->id,
                'serial_number' => $label . '-SN-' . $unit->id . '-' . $suffix, 'unit_id' => $unit->id,
                'location' => 'Ruang UAT', 'condition' => 'Baik', 'status' => 'Tersedia',
                'qr_code' => $label . '-QR-' . $unit->id . '-' . $suffix,
            ]);
        }

        return [$unit, $assets[0], $assets[1]];
    }

    private function borrowingPayload(User $borrower, array $assets): array
    {
        return [
            'organization_name' => 'UAT', 'borrower_name' => $borrower->name, 'borrower_phone' => '081234567890',
            'usage_location' => 'Ruang UAT', 'purpose' => 'Uji alur multi-item', 'borrower_role' => $borrower->level,
            'borrow_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'return_date' => now('Asia/Jakarta')->addDays(4)->toDateString(),
            'items' => array_map(fn (Asset $asset) => [
                'asset_id' => $asset->id, 'quantity' => 1, 'unit' => 'unit', 'note' => 'UAT workflow',
            ], $assets),
        ];
    }
}
