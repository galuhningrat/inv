<?php

namespace Tests\Feature;

use App\Models\AssetCategory;
use App\Models\AssetRequest;
use App\Models\AssetRequestDecisionEvent;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\ServiceRequestItem;
use App\Models\ServiceRolloverLog;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AssetRequestApprovalWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unitA;
    private Unit $unitB;
    private AssetType $assetType;
    private User $creator;
    private User $rektor;
    private User $otherRole;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-15 10:00:00'));

        $suffix = uniqid();
        $unitCode = substr(strtoupper($suffix), -2);
        $this->unitA = Unit::create(['name' => 'Approval Unit A '.$suffix, 'category' => 'Laboratorium', 'asset_id_code' => 'A'.$unitCode]);
        $this->unitB = Unit::create(['name' => 'Approval Unit B '.$suffix, 'category' => 'Laboratorium', 'asset_id_code' => 'B'.$unitCode]);
        $category = AssetCategory::firstOrCreate(['code' => 'APV'], ['name' => 'Approval Test', 'is_active' => true]);
        $this->assetType = AssetType::firstOrCreate(['code' => 'APV'], ['name' => 'Approval Test Asset', 'asset_category_id' => $category->id]);
        $this->creator = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $this->rektor = User::factory()->create(['level' => 'Rektor', 'unit_id' => $this->unitB->id]);
        $this->otherRole = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function makeRequest(string $type = 'aset', string $status = 'Diverifikasi', ?int $month = null, ?int $year = null, ?string $serviceCategory = null): AssetRequest
    {
        return AssetRequest::create([
            'requester_id' => $this->creator->id,
            'unit_id' => $this->unitA->id,
            'request_type' => $type,
            'service_category' => $serviceCategory,
            'status' => $status,
            'period_month' => $month ?? now()->month,
            'period_year' => $year ?? now()->year,
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Kebutuhan unit untuk pengujian',
        ]);
    }

    private function addAssetItem(AssetRequest $request, string $name, string $status = 'pending'): AssetRequestItem
    {
        return AssetRequestItem::forceCreate([
            'asset_request_id' => $request->id,
            'unit_id' => $request->unit_id,
            'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai',
            'asset_type_id' => $this->assetType->id,
            'item_name' => $name,
            'quantity' => 2,
            'unit' => 'Unit',
            'estimated_price_per_unit' => 120000,
            'approval_status' => $status,
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Kebutuhan unit',
        ]);
    }

    private function addServiceItem(AssetRequest $request, string $name, string $status = 'pending', ?string $attachment = null): ServiceRequestItem
    {
        return ServiceRequestItem::forceCreate([
            'asset_request_id' => $request->id,
            'unit_id' => $request->unit_id,
            'priority' => 'Normal',
            'reason' => 'Kebutuhan layanan',
            'service_category' => $request->service_category ?? 'pelatihan',
            'item_name' => $name,
            'quantity' => 1,
            'unit' => 'Paket',
            'estimated_price_per_unit' => 500000,
            'service_data' => ['topic' => 'Pengujian'],
            'approval_status' => $status,
            'attachment_file' => $attachment,
        ]);
    }

    public function test_bulk_approval_updates_every_pending_asset_and_service_item_atomically(): void
    {
        $request = $this->makeRequest();
        $assetA = $this->addAssetItem($request, 'Laptop A');
        $assetB = $this->addAssetItem($request, 'Laptop B');
        $service = $this->addServiceItem($request, 'Pelatihan');

        $this->actingAs($this->rektor)
            ->post(route('requests.approve', $request), ['approval_notes' => 'Disetujui sebagai satu paket'])
            ->assertRedirect(route('requests.index'));

        $request->refresh();
        $this->assertSame('Disetujui', $request->status);
        $this->assertSame('approved', $assetA->fresh()->approval_status);
        $this->assertSame('approved', $assetB->fresh()->approval_status);
        $this->assertSame('approved', $service->fresh()->approval_status);
        $this->assertSame($this->rektor->id, $assetA->fresh()->approved_by);
        $this->assertDatabaseHas('asset_request_decision_events', ['asset_request_id' => $request->id, 'action' => 'bulk_approve_applied']);
        $this->assertSame(3, AssetRequestDecisionEvent::where('asset_request_id', $request->id)->whereIn('action', ['item_approved', 'service_item_approved'])->count());
    }

    public function test_bulk_rejection_requires_reason_and_marks_each_pending_item_rejected(): void
    {
        $request = $this->makeRequest();
        $asset = $this->addAssetItem($request, 'Monitor');
        $service = $this->addServiceItem($request, 'Konsultasi');

        $this->actingAs($this->rektor)
            ->post(route('requests.reject', $request), [])
            ->assertSessionHasErrors('approval_notes');
        $this->assertSame('Diverifikasi', $request->fresh()->status);
        $this->assertSame('pending', $asset->fresh()->approval_status);

        $this->actingAs($this->rektor)
            ->post(route('requests.reject', $request), ['approval_notes' => 'Tidak sesuai prioritas'])
            ->assertRedirect(route('requests.index'));

        $this->assertSame('Ditolak', $request->fresh()->status);
        $this->assertSame('rejected', $asset->fresh()->approval_status);
        $this->assertSame('rejected', $service->fresh()->approval_status);
        $this->assertSame('Tidak sesuai prioritas', $service->fresh()->approval_notes);
    }

    public function test_bulk_approval_only_changes_items_still_pending(): void
    {
        $request = $this->makeRequest();
        $alreadyRejected = $this->addAssetItem($request, 'Item yang sudah ditolak', 'rejected');
        $pending = $this->addAssetItem($request, 'Item pending');

        $this->actingAs($this->rektor)->post(route('requests.approve', $request))->assertRedirect(route('requests.index'));

        $this->assertSame('rejected', $alreadyRejected->fresh()->approval_status);
        $this->assertSame('approved', $pending->fresh()->approval_status);
        $this->assertSame('Disetujui', $request->fresh()->status);
    }

    public function test_all_deferred_items_set_suspended_status_and_cannot_be_disbursed(): void
    {
        $request = $this->makeRequest(month: 12, year: 2026);
        $asset = $this->addAssetItem($request, 'Mikroskop');

        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$request, $asset]), [
            'action' => 'deferred',
            'approval_notes' => 'Anggaran dialihkan ke bulan berikutnya',
        ])->assertRedirect(route('requests.show', $request));

        $request->refresh();
        $rolledRequest = AssetRequest::where('unit_id', $request->unit_id)
            ->where('period_month', 1)->where('period_year', 2027)
            ->where('request_type', 'aset')->where('status', 'Pending')->firstOrFail();
        $rolledItem = $rolledRequest->items()->firstOrFail();

        $this->assertSame('Ditangguhkan', $request->status);
        $this->assertSame('deferred', $asset->fresh()->approval_status);
        $this->assertSame('pending', $rolledItem->approval_status);
        $this->assertSame($asset->id, $rolledItem->rolled_from_item_id);
        $this->assertDatabaseHas('rollover_logs', [
            'original_item_id' => $asset->id,
            'new_item_id' => $rolledItem->id,
            'actor_id' => $this->rektor->id,
            'target_month' => 1,
            'target_year' => 2027,
        ]);

        $finance = User::factory()->create(['level' => 'Keuangan', 'unit_id' => $this->unitB->id]);
        $this->actingAs($finance)->post(route('requests.disburse', $request))->assertForbidden();
    }

    public function test_partial_decisions_keep_approved_items_and_roll_deferred_item_from_source_period(): void
    {
        $request = $this->makeRequest(month: 12, year: 2026);
        $approved = $this->addAssetItem($request, 'Laptop');
        $deferred = $this->addAssetItem($request, 'Printer');
        $verifiedNextPeriod = $this->makeRequest(type: 'jasa', month: 1, year: 2027, serviceCategory: 'pelatihan');
        $existingTargetItem = $this->addServiceItem($verifiedNextPeriod, 'Jasa sudah diverifikasi');

        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$request, $approved]), ['action' => 'approved'])->assertRedirect();
        $this->assertSame('Diverifikasi', $request->fresh()->status);
        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$request, $deferred]), [
            'action' => 'deferred', 'approval_notes' => 'Jadwalkan ulang',
        ])->assertRedirect(route('requests.show', $request));

        $newItem = AssetRequestItem::where('rolled_from_item_id', $deferred->id)->firstOrFail();
        $this->assertSame('Disetujui', $request->fresh()->status);
        $this->assertSame('Diverifikasi', $verifiedNextPeriod->fresh()->status);
        $this->assertSame('pending', $existingTargetItem->fresh()->approval_status);
        $this->assertNotSame($verifiedNextPeriod->id, $newItem->asset_request_id);
        $this->assertSame('aset', $newItem->assetRequest->request_type);
        $this->assertSame('Diverifikasi', $verifiedNextPeriod->fresh()->status);
        $this->assertSame(1, $newItem->assetRequest->period_month);
        $this->assertSame(2027, $newItem->assetRequest->period_year);
        $this->assertSame('approved', $approved->fresh()->approval_status);
    }

    public function test_rejected_and_deferred_without_approved_items_remains_rejected_and_rolls_deferred_item(): void
    {
        $request = $this->makeRequest(month: 12, year: 2026);
        $rejected = $this->addAssetItem($request, 'Tidak diprioritaskan');
        $deferred = $this->addAssetItem($request, 'Ditunda');

        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$request, $rejected]), [
            'action' => 'rejected', 'approval_notes' => 'Kebutuhan tidak mendesak',
        ])->assertRedirect();
        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$request, $deferred]), [
            'action' => 'deferred', 'approval_notes' => 'Tinjau kembali periode depan',
        ])->assertRedirect(route('requests.show', $request));

        $this->assertSame('Ditolak', $request->fresh()->status);
        $this->assertSame('rejected', $rejected->fresh()->approval_status);
        $this->assertSame('deferred', $deferred->fresh()->approval_status);
        $this->assertDatabaseHas('rollover_logs', ['original_item_id' => $deferred->id, 'target_month' => 1, 'target_year' => 2027]);
    }

    public function test_service_rollover_preserves_attachment_and_writes_actor_log(): void
    {
        $request = $this->makeRequest(type: 'jasa', month: 12, year: 2026, serviceCategory: 'pelatihan');
        $service = $this->addServiceItem($request, 'Pelatihan', attachment: 'service-files/proposal.pdf');

        $this->actingAs($this->rektor)->post(route('requests.approve-service-item', [$request, $service]), [
            'action' => 'deferred', 'approval_notes' => 'Jadwalkan ke periode berikutnya',
        ])->assertRedirect(route('requests.show', $request));

        $rolled = ServiceRequestItem::where('rolled_from_item_id', $service->id)->firstOrFail();
        $log = ServiceRolloverLog::where('original_item_id', $service->id)->firstOrFail();
        $this->assertSame('Ditangguhkan', $request->fresh()->status);
        $this->assertSame('service-files/proposal.pdf', $rolled->attachment_file);
        $this->assertSame('pending', $rolled->approval_status);
        $this->assertSame($this->rektor->id, $log->actor_id);
        $this->assertSame(1, $log->target_month);
        $this->assertSame(2027, $log->target_year);
    }

    public function test_rollover_failure_rolls_back_the_item_decision_and_new_draft(): void
    {
        $request = $this->makeRequest(type: 'jasa', month: 12, year: 2026, serviceCategory: 'pelatihan');
        $source = $this->addServiceItem($request, 'Pelatihan');
        $otherRequest = $this->makeRequest(type: 'jasa', month: 11, year: 2026, serviceCategory: 'pelatihan');
        $otherItem = $this->addServiceItem($otherRequest, 'Item log tujuan');
        ServiceRolloverLog::create([
            'original_item_id' => $source->id,
            'new_item_id' => $otherItem->id,
            'actor_id' => $this->rektor->id,
            'source_month' => 11,
            'source_year' => 2026,
            'target_month' => 12,
            'target_year' => 2026,
            'reason' => 'Existing unique source log',
        ]);

        $this->withoutExceptionHandling();
        try {
            $this->actingAs($this->rektor)->post(route('requests.approve-service-item', [$request, $source]), [
                'action' => 'deferred', 'approval_notes' => 'Harus rollback',
            ]);
            $this->fail('Expected unique rollover log violation.');
        } catch (QueryException) {
            // The failed rollover must roll back the decision and target draft.
        }

        $this->assertSame('Diverifikasi', $request->fresh()->status);
        $this->assertSame('pending', $source->fresh()->approval_status);
        $this->assertSame(0, ServiceRequestItem::where('rolled_from_item_id', $source->id)->count());
        $this->assertSame(0, AssetRequestDecisionEvent::where('asset_request_id', $request->id)->count());
    }

    public function test_item_decision_checks_actor_and_rejects_cross_parent_item_ids(): void
    {
        $requestA = $this->makeRequest();
        $itemA = $this->addAssetItem($requestA, 'Unit A item');
        $requestB = $this->makeRequest();
        $itemB = $this->addAssetItem($requestB, 'Other request item');

        $this->actingAs($this->otherRole)->post(route('requests.approve-item', [$requestA, $itemA]), ['action' => 'approved'])->assertForbidden();
        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$requestA, $itemB]), ['action' => 'approved'])->assertForbidden();
        $this->assertSame('pending', $itemA->fresh()->approval_status);
        $this->assertSame('pending', $itemB->fresh()->approval_status);

        $this->actingAs($this->creator)->post(route('requests.approve-item', [$requestA, $itemA]), ['action' => 'approved'])->assertForbidden();
        $this->actingAs($this->rektor)->post(route('requests.approve-item', [$requestA, $itemA]), ['action' => 'approved'])
            ->assertRedirect(route('requests.show', $requestA));
        $this->assertSame('approved', $itemA->fresh()->approval_status);
    }

    public function test_verifier_cannot_approve_the_same_request(): void
    {
        $verifier = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitA->id]);
        $request = $this->makeRequest();
        $request->update(['verified_by' => $verifier->id]);
        $item = $this->addAssetItem($request, 'Item SoD');

        $this->actingAs($verifier)->post(route('requests.approve', $request))->assertForbidden();
        $this->actingAs($verifier)->post(route('requests.approve-item', [$request, $item]), ['action' => 'approved'])->assertForbidden();
        $this->assertSame('pending', $item->fresh()->approval_status);
        $this->assertSame('Diverifikasi', $request->fresh()->status);
    }

    public function test_approval_authority_is_reserved_for_rektor(): void
    {
        $request = $this->makeRequest();
        $item = $this->addAssetItem($request, 'Item khusus Rektor');
        $admin = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitB->id]);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitB->id]);

        $this->actingAs($admin)->post(route('requests.approve', $request))->assertForbidden();
        $this->actingAs($sarpras)->post(route('requests.approve-item', [$request, $item]), ['action' => 'approved'])->assertForbidden();
        $this->assertSame('pending', $item->fresh()->approval_status);
        $this->assertSame('Diverifikasi', $request->fresh()->status);
    }

    public function test_request_detail_shows_decisions_reasons_approved_total_and_item_history_but_hides_vendor_link_from_rektor(): void
    {
        $request = $this->makeRequest(status: 'Disetujui');
        $approved = $this->addAssetItem($request, 'Laptop ASUS ROG Zephyrus G14', 'approved');
        $rejected = $this->addAssetItem($request, 'Monitor ditolak', 'rejected');
        $rejected->update(['approval_notes' => 'Spesifikasi tidak sesuai kebutuhan']);
        $deferred = $this->addAssetItem($request, 'Printer ditangguhkan', 'deferred');
        $deferred->update(['approval_notes' => 'Menunggu penyesuaian anggaran']);
        $request->update(['approved_by' => $this->rektor->id, 'approved_at' => now()]);

        foreach ([
            [$approved, 'item_approved', null],
            [$rejected, 'item_rejected', 'Spesifikasi tidak sesuai kebutuhan'],
            [$deferred, 'item_deferred', 'Menunggu penyesuaian anggaran'],
        ] as [$item, $action, $notes]) {
            AssetRequestDecisionEvent::create([
                'asset_request_id' => $request->id,
                'asset_request_item_id' => $item->id,
                'actor_id' => $this->rektor->id,
                'action' => $action,
                'from_status' => 'pending',
                'to_status' => $item->approval_status,
                'notes' => $notes,
                'created_at' => now(),
            ]);
        }

        $this->actingAs($this->rektor)->get(route('requests.show', $request))
            ->assertOk()
            ->assertSee('Laptop ASUS ROG Zephyrus G14')
            ->assertSee('Disetujui')
            ->assertSee('Ditolak')
            ->assertSee('Ditangguhkan')
            ->assertSee('Spesifikasi tidak sesuai kebutuhan')
            ->assertSee('Menunggu penyesuaian anggaran')
            ->assertSee('Anggaran Disetujui')
            ->assertSee('Rp 240.000')
            ->assertSee('Item Laptop ASUS ROG Zephyrus G14 telah disetujui')
            ->assertSee('Item Monitor ditolak belum dapat disetujui')
            ->assertSee('Item Printer ditangguhkan ditangguhkan sementara')
            ->assertDontSee('Kelola Penawaran Vendor');

        $procurement = User::factory()->create(['level' => 'PJ Pengadaan', 'unit_id' => $this->unitA->id]);
        $this->actingAs($procurement)->get(route('requests.show', $request))
            ->assertOk()
            ->assertSee('Kelola Penawaran Vendor');

        $pendingRequest = $this->makeRequest();
        $this->addAssetItem($pendingRequest, 'Laptop untuk UI');
        $this->actingAs($this->rektor)->get(route('requests.approval', $pendingRequest))
            ->assertOk()
            ->assertSee('Lembar Persetujuan Pengajuan Kebutuhan Barang')
            ->assertSee('Setujui');
    }
}
