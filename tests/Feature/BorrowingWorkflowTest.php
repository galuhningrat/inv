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
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BorrowingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unitA;

    private Unit $unitB;

    private User $borrower;

    private Asset $assetA;

    private Asset $assetB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->unitA = Unit::create(['name' => 'Workflow Unit A', 'type' => 'Program Studi', 'category' => 'Akademik', 'asset_id_code' => 'WA']);
        $this->unitB = Unit::create(['name' => 'Workflow Unit B', 'type' => 'Laboratorium', 'category' => 'Laboratorium', 'asset_id_code' => 'WB']);
        $this->borrower = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]);
        $category = AssetCategory::firstOrCreate(['code' => 'BWT'], ['name' => 'Borrowing Test', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'BWT'], ['name' => 'Borrowing Device', 'asset_category_id' => $category->id]);
        $this->assetA = $this->makeAsset($type, $this->unitA, 'A');
        $this->assetB = $this->makeAsset($type, $this->unitB, 'B');
    }

    private function makeAsset(AssetType $type, Unit $unit, string $suffix, string $status = 'Tersedia'): Asset
    {
        $batch = AssetBatch::forceCreate(['asset_type_id' => $type->id, 'name' => "Device {$suffix}", 'price' => 100000, 'purchase_date' => now()->subYear()]);

        return Asset::forceCreate(['asset_id' => "BWT/2026/{$suffix}/0001", 'asset_batch_id' => $batch->id, 'serial_number' => "BWT-SN-{$suffix}", 'unit_id' => $unit->id, 'location' => 'Ruang Test', 'condition' => 'Baik', 'status' => $status, 'qr_code' => "BWT-QR-{$suffix}"]);
    }

    private function requestPayload(array $ids): array
    {
        return ['organization_name' => 'UKM Test', 'borrower_name' => $this->borrower->name, 'borrower_phone' => '081234567890', 'usage_location' => 'Aula', 'purpose' => 'Kegiatan kampus', 'borrower_role' => 'Mahasiswa', 'borrow_date' => now('Asia/Jakarta')->addDay()->toDateString(), 'return_date' => now('Asia/Jakarta')->addDays(4)->toDateString(), 'items' => array_map(fn ($id) => ['asset_id' => $id, 'quantity' => 1, 'unit' => 'unit', 'note' => 'Dijaga'], $ids)];
    }

    private function createBorrowing(array $assets, string $status = 'Dipinjam', string $role = 'Mahasiswa'): Borrowing
    {
        $b = Borrowing::forceCreate(['borrowing_id' => 'BRW-T'.random_int(10000, 99999), 'asset_id' => $assets[0]->id, 'borrower_name' => $this->borrower->name, 'borrower_role' => $role, 'borrower_user_id' => $this->borrower->id, 'requester_unit_id' => $this->unitA->id, 'requester_unit_snapshot' => $this->unitA->name, 'organization_name' => 'UKM Test', 'borrower_phone' => '0812', 'usage_location' => 'Aula', 'borrow_date' => now()->subDay()->toDateString(), 'return_date' => now()->addDays(4)->toDateString(), 'purpose' => 'Testing', 'status' => $status, 'handed_over_at' => in_array($status, ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian'], true) ? now() : null]);
        foreach ($assets as $asset) {
            $b->items()->create(['asset_id' => $asset->id, 'asset_code_snapshot' => $asset->asset_id, 'asset_name_snapshot' => $asset->batch->name, 'owner_unit_id' => $asset->unit_id, 'owner_unit_snapshot' => $asset->unit->name, 'requested_quantity' => 1, 'approved_quantity' => 1, 'handed_over_quantity' => in_array($status, ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian'], true) ? 1 : 0, 'returned_quantity' => 0, 'lost_quantity' => 0, 'unit' => 'unit', 'handover_condition' => 'B']);
        }

        return $b->fresh('items');
    }

    public function test_single_asset_request_is_saved_as_pending_sarpras_with_activity_log(): void
    {
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]))->assertRedirect();
        $this->assertDatabaseHas('borrowings', ['borrower_user_id' => $this->borrower->id, 'status' => 'Menunggu Pemeriksaan Sarpras']);
        $b = Borrowing::latest('id')->first();
        $this->assertCount(1, $b->items);
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['module' => 'borrowings', 'action' => 'BORROWING_REQUESTED']);
    }

    public function test_multiple_assets_are_saved_as_individual_quantity_one_items(): void
    {
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id, $this->assetB->id]))->assertRedirect();
        $b = Borrowing::latest('id')->first();
        $this->assertCount(2, $b->items);
        $this->assertSame([1, 1], $b->items->pluck('requested_quantity')->all());
    }

    public function test_request_without_items_is_rejected(): void
    {
        $payload = $this->requestPayload([]);
        $payload['items'] = [];
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $payload)->assertSessionHasErrors('items');
    }

    public function test_invalid_asset_is_rejected(): void
    {
        $payload = $this->requestPayload([999999]);
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $payload)->assertSessionHasErrors('items.0.asset_id');
    }

    public function test_unavailable_asset_is_rejected(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]))->assertSessionHasErrors('items');
    }

    public function test_quantity_other_than_one_is_rejected(): void
    {
        $payload = $this->requestPayload([$this->assetA->id]);
        $payload['items'][0]['quantity'] = 2;
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $payload)->assertSessionHasErrors('items.0.quantity');
    }

    public function test_invalid_return_date_is_rejected(): void
    {
        $payload = $this->requestPayload([$this->assetA->id]);
        $payload['return_date'] = \Carbon\Carbon::parse($payload['borrow_date'])->subDay()->toDateString();
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $payload)->assertSessionHasErrors('return_date');
    }

    public function test_user_without_borrowing_module_cannot_submit(): void
    {
        $user = User::factory()->create(['level' => 'Administrasi', 'unit_id' => $this->unitA->id]);
        $this->actingAs($user)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]))->assertForbidden();
    }

    public function test_sarpras_can_return_request_for_revision_and_requester_can_resubmit(): void
    {
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]));
        $b = Borrowing::latest('id')->first();
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->post(route('borrowings.review', $b), ['decision' => 'revise', 'notes' => 'Lampirkan surat kegiatan'])->assertRedirect();
        $this->assertSame('Perlu Perbaikan', $b->fresh()->status);
        $this->actingAs($this->borrower)->get(route('borrowings.show', $b))->assertOk()->assertSee('Perbaiki Pengajuan');
        $payload = $this->requestPayload([$this->assetA->id]);
        $payload['borrow_date'] = $b->borrow_date->toDateString();
        $payload['return_date'] = $b->return_date->toDateString();
        $this->actingAs($this->borrower)->put(route('borrowings.update-request', $b), $payload)->assertRedirect();
        $this->assertSame('Diajukan Kembali', $b->fresh()->status);
    }

    public function test_sarpras_can_forward_same_unit_request_to_rektor(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Pemeriksaan Sarpras');
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.review', $b), ['decision' => 'forward'])->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Rektor', $b->fresh()->status);
    }

    public function test_cross_unit_request_requires_owner_kalab_clearance_before_rektor(): void
    {
        $b = $this->createBorrowing([$this->assetB], 'Menunggu Pemeriksaan Sarpras');
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->post(route('borrowings.review', $b), ['decision' => 'forward'])->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Kalab/Aslab', $b->fresh()->status);
        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitB->id]);
        $this->actingAs($kalab)->post(route('borrowings.approve-cross-unit', $b))->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Rektor', $b->fresh()->status);
        $this->assertSame('Tersedia', $this->assetB->fresh()->status);
    }

    public function test_kalab_from_another_unit_cannot_clear_cross_unit_request(): void
    {
        $b = $this->createBorrowing([$this->assetB], 'Menunggu Persetujuan Kalab/Aslab');
        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $this->actingAs($kalab)->post(route('borrowings.approve-cross-unit', $b))->assertForbidden();
    }

    public function test_sarpras_can_forward_and_rektor_can_approve(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Persetujuan Rektor');
        $rektor = User::factory()->create(['level' => 'Rektor']);
        $this->actingAs($rektor)->post(route('borrowings.approve', $b), ['decision' => 'approve'])->assertRedirect();
        $this->assertSame('Disetujui', $b->fresh()->status);
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
    }

    public function test_rektor_can_reject_with_reason(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Persetujuan Rektor');
        $this->actingAs(User::factory()->create(['level' => 'Rektor']))->post(route('borrowings.approve', $b), ['decision' => 'reject', 'notes' => 'Agenda tidak sesuai'])->assertRedirect();
        $this->assertSame('Ditolak', $b->fresh()->status);
        $this->assertSame('Agenda tidak sesuai', $b->fresh()->rektor_rejection_notes);
    }

    public function test_unprivileged_user_cannot_decide_rektor_approval(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Persetujuan Rektor');
        $this->actingAs($this->borrower)->post(route('borrowings.approve', $b), ['decision' => 'approve'])->assertForbidden();
    }

    public function test_asset_status_changes_only_after_physical_handover(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Disetujui');
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->post(route('borrowings.handover', $b), ['items' => [$b->items[0]->id => ['condition' => 'B']]])->assertRedirect();
        $this->assertSame('Dipinjam', $this->assetA->fresh()->status);
        $this->assertSame('B', $b->fresh('items')->items[0]->handover_condition);
    }

    public function test_handover_supports_multiple_assets(): void
    {
        $b = $this->createBorrowing([$this->assetA, $this->assetB], 'Disetujui');
        $items = $b->items->keyBy('asset_id');
        $payload = ['items' => [$items[$this->assetA->id]->id => ['condition' => 'B'], $items[$this->assetB->id]->id => ['condition' => 'RR']]];
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.handover', $b), $payload)->assertRedirect();
        $this->assertSame('Dipinjam', $this->assetA->fresh()->status);
        $this->assertSame('Dipinjam', $this->assetB->fresh()->status);
    }

    public function test_optional_guarantee_is_recorded_and_return_flag_is_saved(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Disetujui');
        $item = $b->items[0];
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->post(route('borrowings.handover', $b), ['items' => [$item->id => ['condition' => 'B']], 'guarantee_description' => 'KTM peminjam'])->assertRedirect();
        $this->assertSame('KTM peminjam', $b->fresh()->guarantee_description);
        $this->actingAs($sarpras)->post(route('borrowings.return', $b), ['items' => [$item->id => ['quantity' => 1, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap', 'guarantee_returned' => 1])->assertRedirect();
        $this->assertTrue($b->fresh()->guarantee_returned);
    }

    public function test_non_approved_request_cannot_be_handed_over(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Pemeriksaan Sarpras');
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.handover', $b), ['items' => [$b->items[0]->id => ['condition' => 'B']]])->assertForbidden();
    }

    public function test_handover_rejects_an_asset_not_in_the_approved_request(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Disetujui');
        $payload = ['items' => [$b->items[0]->id => ['condition' => 'B'], 999999 => ['condition' => 'B']]];
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.handover', $b), $payload)->assertSessionHasErrors('items');
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
        $this->assertSame('Disetujui', $b->fresh()->status);
    }

    public function test_handover_rechecks_asset_status_inside_transaction(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Disetujui');
        $this->assetA->update(['status' => 'Dipinjam']);
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.handover', $b), ['items' => [$b->items[0]->id => ['condition' => 'B']]])->assertSessionHasErrors('items');
        $this->assertSame('Disetujui', $b->fresh()->status);
    }

    public function test_second_overlapping_request_for_same_asset_is_rejected(): void
    {
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]))->assertRedirect();
        $this->actingAs(User::factory()->create(['level' => 'Dosen', 'unit_id' => $this->unitB->id]))->post(route('borrowings.store'), $this->requestPayload([$this->assetA->id]))->assertSessionHasErrors('items');
    }

    public function test_complete_good_return_releases_asset_and_closes_request(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA]);
        $id = $b->items[0]->id;
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$id => ['quantity' => 1, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap'])->assertRedirect();
        $this->assertSame('Selesai', $b->fresh()->status);
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
    }

    public function test_light_and_heavy_damage_are_recorded_and_asset_held_for_maintenance(): void
    {
        foreach (['RR', 'RB'] as $condition) {
            $asset = $condition === 'RR' ? $this->assetA : $this->assetB;
            $asset->update(['status' => 'Dipinjam']);
            $b = $this->createBorrowing([$asset]);
            $id = $b->items[0]->id;
            $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$id => ['quantity' => 1, 'condition' => $condition]], 'overall_status' => 'Terdapat Kerusakan', 'condition_notes' => 'Ditemukan kerusakan'])->assertRedirect();
            $this->assertSame('Perlu Tindak Lanjut', $b->fresh()->status);
            $this->assertSame('Maintenance', $asset->fresh()->status);
        }
    }

    public function test_partial_return_does_not_double_count_unreturned_assets(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $this->assetB->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA, $this->assetB]);
        $items = $b->items->keyBy('asset_id');
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$items[$this->assetA->id]->id => ['quantity' => 1, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap'])->assertRedirect();
        $this->assertSame('Proses Pengembalian', $b->fresh()->status);
        $this->assertSame('Tersedia', $this->assetA->fresh()->status);
        $this->assertSame('Dipinjam', $this->assetB->fresh()->status);
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$items[$this->assetB->id]->id => ['quantity' => 1, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap'])->assertRedirect();
        $this->assertSame('Selesai', $b->fresh()->status);
    }

    public function test_problem_found_on_partial_return_remains_in_follow_up_after_later_good_return(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $this->assetB->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA, $this->assetB]);
        $items = $b->items->keyBy('asset_id');
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->post(route('borrowings.return', $b), ['items' => [$items[$this->assetA->id]->id => ['quantity' => 1, 'condition' => 'RR']], 'overall_status' => 'Terdapat Kerusakan', 'condition_notes' => 'Satu item rusak'])->assertRedirect();
        $this->actingAs($sarpras)->post(route('borrowings.return', $b), ['items' => [$items[$this->assetB->id]->id => ['quantity' => 1, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap'])->assertRedirect();
        $this->assertSame('Perlu Tindak Lanjut', $b->fresh()->status);
        $this->assertNull($b->fresh()->compensation_amount);
    }

    public function test_return_cannot_exceed_handover_quantity(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA]);
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$b->items[0]->id => ['quantity' => 2, 'condition' => 'B']], 'overall_status' => 'Baik dan Lengkap'])->assertSessionHasErrors('items.'.$b->items[0]->id.'.quantity');
    }

    public function test_lost_item_is_accounted_for_and_enters_follow_up(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA]);
        $id = $b->items[0]->id;
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$id => ['quantity' => 0, 'lost' => 1, 'condition' => 'RB', 'notes' => 'Tidak ditemukan']], 'overall_status' => 'Terdapat Kehilangan', 'condition_notes' => 'Aset tidak ditemukan'])->assertRedirect();
        $this->assertSame('Perlu Tindak Lanjut', $b->fresh()->status);
        $this->assertSame(1, (int) $b->fresh('items')->items[0]->lost_quantity);
    }

    public function test_invalid_condition_code_is_rejected(): void
    {
        $this->assetA->update(['status' => 'Dipinjam']);
        $b = $this->createBorrowing([$this->assetA]);
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->post(route('borrowings.return', $b), ['items' => [$b->items[0]->id => ['quantity' => 1, 'condition' => 'BAD']], 'overall_status' => 'Baik dan Lengkap'])->assertSessionHasErrors('items.'.$b->items[0]->id.'.condition');
    }

    public function test_rektor_can_record_compensation_and_kaprodi_records_student_sanction(): void
    {
        $this->assetA->update(['status' => 'Maintenance']);
        $b = $this->createBorrowing([$this->assetA], 'Perlu Tindak Lanjut');
        $rektor = User::factory()->create(['level' => 'Rektor']);
        $kaprodi = User::factory()->create(['level' => 'Kaprodi', 'unit_id' => $this->unitA->id]);
        $this->actingAs($rektor)->post(route('borrowings.compensation', $b), ['required' => 1, 'amount' => 100000, 'status' => 'Dibayar'])->assertRedirect();
        $this->actingAs($kaprodi)->post(route('borrowings.sanction', $b), ['required' => 1, 'notes' => 'Pembinaan akademik', 'status' => 'Selesai'])->assertRedirect();
        $this->assertSame('Selesai', $b->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['module' => 'borrowings', 'action' => 'BORROWING_SANCTION_UPDATED']);
    }

    public function test_kaprodi_cannot_record_sanction_for_another_program_unit(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Perlu Tindak Lanjut');
        $this->actingAs(User::factory()->create(['level' => 'Kaprodi', 'unit_id' => $this->unitB->id]))->post(route('borrowings.sanction', $b), ['required' => 0, 'status' => 'Tidak Dikenakan'])->assertForbidden();
    }

    public function test_non_student_borrowing_does_not_wait_for_academic_sanction(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Perlu Tindak Lanjut', 'Dosen');
        $b->items()->update(['returned_quantity' => 1]);
        $this->actingAs(User::factory()->create(['level' => 'Rektor']))->post(route('borrowings.compensation', $b), ['required' => 0, 'status' => 'Tidak Dikenakan'])->assertRedirect();
        $this->assertSame('Selesai', $b->fresh()->status);
    }

    public function test_requester_can_cancel_before_approval_but_not_after(): void
    {
        $b = $this->createBorrowing([$this->assetA], 'Menunggu Pemeriksaan Sarpras');
        $this->actingAs($this->borrower)->post(route('borrowings.cancel', $b))->assertRedirect();
        $this->assertSame('Dibatalkan', $b->fresh()->status);
        $approved = $this->createBorrowing([$this->assetB], 'Disetujui');
        $this->actingAs($this->borrower)->post(route('borrowings.cancel', $approved))->assertForbidden();
    }

    public function test_overdue_indicator_uses_jakarta_calendar_date_without_mutating_legacy_status(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 7)->setTime(12, 0));
        $b = $this->createBorrowing([$this->assetA], 'Aktif');
        $b->update(['return_date' => '2026-12-06']);
        $this->assertTrue($b->fresh()->isOverdue());
        $this->assertSame('Aktif', $b->fresh()->status);
    }

    public function test_all_three_pdf_documents_render_as_pdf(): void
    {
        Storage::fake('local');
        $b = $this->createBorrowing([$this->assetA]);
        $user = User::factory()->create(['level' => 'Sarpras']);
        foreach (['form', 'handover', 'return'] as $type) {
            $this->actingAs($user)->get(route('borrowings.document', [$b, $type]))->assertOk()->assertHeader('content-type', 'application/pdf');
        }
        $this->assertCount(3, $b->fresh('documents')->documents);
        $document = $b->fresh('documents')->documents->first();
        $this->actingAs($user)->get(route('borrowings.document.download', $document))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_outside_borrowing_scope_cannot_open_pdf_or_record_return(): void
    {
        $b = $this->createBorrowing([$this->assetA]);
        $other = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitB->id]);
        $this->actingAs($other)->get(route('borrowings.document', [$b, 'form']))->assertForbidden();
        $this->actingAs($other)->post(route('borrowings.return', $b), [])->assertForbidden();
    }

    public function test_legacy_status_values_remain_renderable_and_queryable(): void
    {
        foreach (['Aktif', 'Menunggu Persetujuan Kalab/Aslab', 'Ditolak', 'Terlambat', 'Selesai'] as $i => $status) {
            $b = $this->createBorrowing([$this->assetA], $status);
            $b->update(['borrowing_id' => 'BRW-LEGACY-'.$i]);
        }
        $this->actingAs(User::factory()->create(['level' => 'Admin']))->get(route('borrowings.index'))->assertOk()->assertSee('BRW-LEGACY-0')->assertSee('BRW-LEGACY-4');
    }

    public function test_asset_relation_and_borrowing_report_support_item_rows(): void
    {
        $b = $this->createBorrowing([$this->assetA, $this->assetB]);
        $this->assertTrue($this->assetA->borrowings()->whereKey($b->id)->exists());
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))->get(route('reports.export.pdf', ['type' => 'borrowing']))->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
