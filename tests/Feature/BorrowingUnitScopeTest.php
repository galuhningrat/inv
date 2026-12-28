<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingUnitScopeTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unitA;

    private Unit $unitB;

    private Asset $assetA;

    private Asset $assetB;

    private User $kalabA;

    private User $kalabB;

    private User $borrower;

    protected function setUp(): void
    {
        parent::setUp();
        $this->unitA = Unit::create(['name' => 'Borrowing Unit A', 'type' => 'Lab', 'category' => 'Laboratorium', 'asset_id_code' => 'BA']);
        $this->unitB = Unit::create(['name' => 'Borrowing Unit B', 'type' => 'Lab', 'category' => 'Laboratorium', 'asset_id_code' => 'BB']);
        $this->kalabA = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $this->kalabB = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitB->id]);
        $this->borrower = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]);

        $category = AssetCategory::firstOrCreate(['code' => 'EQU'], ['name' => 'Equipment', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'KOM'], ['name' => 'Komputer', 'asset_category_id' => $category->id]);
        if (! $type->asset_category_id) {
            $type->update(['asset_category_id' => $category->id]);
        }
        $this->assetA = $this->makeAsset($type, $this->unitA, 'A');
        $this->assetB = $this->makeAsset($type, $this->unitB, 'B');
    }

    private function makeAsset(AssetType $type, Unit $unit, string $suffix): Asset
    {
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => "Borrowing Laptop {$suffix}",
            'price' => 1000000,
            'purchase_date' => now()->subYear(),
        ]);

        return Asset::forceCreate([
            'asset_id' => "EQU/2026/{$suffix}/0001",
            'asset_batch_id' => $batch->id,
            'serial_number' => "SN-BORROW-{$suffix}",
            'unit_id' => $unit->id,
            'location' => "Lab {$suffix}",
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => "QR-BORROW-{$suffix}",
        ]);
    }

    private function pendingBorrowing(Asset $asset, string $id): Borrowing
    {
        $borrowing = Borrowing::forceCreate([
            'borrowing_id' => $id,
            'asset_id' => $asset->id,
            'borrower_name' => $this->borrower->name,
            'borrower_role' => 'Mahasiswa',
            'borrower_user_id' => $this->borrower->id,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addWeek()->toDateString(),
            'purpose' => 'Praktikum',
            'status' => 'Menunggu Persetujuan Kalab/Aslab',
            'approved_by' => $this->borrower->id,
        ]);
        $borrowing->items()->create([
            'asset_id' => $asset->id,
            'asset_code_snapshot' => $asset->asset_id,
            'asset_name_snapshot' => $asset->batch->name,
            'owner_unit_id' => $asset->unit_id,
            'owner_unit_snapshot' => $asset->unit->name,
            'requested_quantity' => 1,
            'approved_quantity' => 1,
            'unit' => 'unit',
        ]);

        return $borrowing;
    }

    public function test_kalab_lists_and_views_borrowings_by_owned_asset_unit(): void
    {
        $own = $this->pendingBorrowing($this->assetA, 'BRW-SCOPE-A');
        $other = $this->pendingBorrowing($this->assetB, 'BRW-SCOPE-B');

        $this->actingAs($this->kalabA)->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee($own->borrowing_id)
            ->assertDontSee($other->borrowing_id);
        $this->actingAs($this->kalabA)->get(route('borrowings.show', $own))->assertOk();
        $this->actingAs($this->kalabA)->get(route('borrowings.show', $other))->assertForbidden();
    }

    public function test_kalab_can_approve_and_reject_pending_borrowings_for_own_assets(): void
    {
        $approve = $this->pendingBorrowing($this->assetA, 'BRW-APPROVE-A');
        $reject = $this->pendingBorrowing($this->assetA, 'BRW-REJECT-A');

        $this->actingAs($this->kalabA)->post(route('borrowings.approve-cross-unit', $approve))
            ->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Rektor', $approve->fresh()->status);
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);

        $this->actingAs($this->kalabA)->post(route('borrowings.reject-cross-unit', $reject), ['kalab_rejection_notes' => 'Tidak tersedia'])
            ->assertRedirect();
        $this->assertSame('Ditolak', $reject->fresh()->status);
        $this->assertSame('Tidak tersedia', $reject->fresh()->kalab_rejection_notes);
    }

    public function test_kalab_cannot_decide_pending_borrowing_for_other_unit_asset(): void
    {
        $borrowing = $this->pendingBorrowing($this->assetB, 'BRW-CROSS-UNIT-B');

        $this->actingAs($this->kalabA)->post(route('borrowings.approve-cross-unit', $borrowing))->assertForbidden();
        $this->actingAs($this->kalabA)->post(route('borrowings.reject-cross-unit', $borrowing))->assertForbidden();
        $this->assertSame('Menunggu Persetujuan Kalab/Aslab', $borrowing->fresh()->status);
    }
}
