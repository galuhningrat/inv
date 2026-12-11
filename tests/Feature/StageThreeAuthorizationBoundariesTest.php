<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\ProcurementOffer;
use App\Models\QrCode;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Tests\TestCase;

class StageThreeAuthorizationBoundariesTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unitA;
    private Unit $unitB;
    private AssetType $assetType;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->unitA = Unit::create(['name' => 'Unit Scope A', 'category' => 'Laboratorium', 'asset_id_code' => 'USA']);
        $this->unitB = Unit::create(['name' => 'Unit Scope B', 'category' => 'Laboratorium', 'asset_id_code' => 'USB']);
        $category = AssetCategory::firstOrCreate(['code' => 'RBX'], ['name' => 'RBAC Test', 'is_active' => true]);
        $this->assetType = AssetType::firstOrCreate(['code' => 'RBT'], ['name' => 'RBAC Test Asset', 'asset_category_id' => $category->id]);
    }

    private function makeRequest(User $requester, Unit $unit, string $status = 'Pending'): AssetRequest
    {
        $request = AssetRequest::create([
            'requester_id' => $requester->id,
            'unit_id' => $unit->id,
            'request_type' => 'aset',
            'status' => $status,
            'period_month' => now()->month,
            'period_year' => now()->year,
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Keperluan unit',
        ]);
        AssetRequestItem::forceCreate([
            'asset_request_id' => $request->id,
            'unit_id' => $unit->id,
            'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai',
            'asset_type_id' => $this->assetType->id,
            'item_name' => 'Barang RBAC',
            'quantity' => 1,
            'unit' => 'Unit',
            'estimated_price_per_unit' => 150000,
            'approval_status' => 'pending',
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Keperluan unit',
        ]);

        return $request;
    }

    private function makeAsset(Unit $unit, string $name): Asset
    {
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $this->assetType->id,
            'name' => $name,
            'price' => 250000,
            'purchase_date' => now()->subMonth(),
        ]);

        return Asset::forceCreate([
            'asset_batch_id' => $batch->id,
            'unit_id' => $unit->id,
            'serial_number' => 'SER-' . $name,
            'location' => 'Ruang ' . $name,
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'QR-' . $name,
        ]);
    }

    public function test_unit_requester_cannot_inject_another_unit_and_valid_request_is_locked_to_own_unit(): void
    {
        $requester = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $payload = ['items' => [[
            'item_type' => 'Fisik', 'sifat_barang' => 'Tidak Habis Pakai',
            'asset_type_id' => $this->assetType->id, 'item_name' => 'Barang A',
            'quantity' => 1, 'unit' => 'Unit', 'unit_id' => $this->unitB->id,
            'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Unit A',
        ]]];

        $this->actingAs($requester)->post(route('requests.store'), $payload)
            ->assertSessionHasErrors('items.0.unit_id')
            ->assertSessionMissing('draft_cleanup');
        $this->assertDatabaseMissing('asset_requests', ['requester_id' => $requester->id]);

        $payload['items'][0]['unit_id'] = $this->unitA->id;
        $this->actingAs($requester)->post(route('requests.store'), $payload)
            ->assertRedirect(route('requests.index'))
            ->assertSessionHas('draft_cleanup', true);
        $request = AssetRequest::where('requester_id', $requester->id)->firstOrFail();
        $this->assertSame($this->unitA->id, $request->unit_id);
        $this->assertSame($this->unitA->id, $request->items()->firstOrFail()->unit_id);
    }

    public function test_request_form_renders_with_shared_autosave_initializer_and_item_repeater(): void
    {
        $requester = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);

        $this->actingAs($requester)->get(route('requests.create'))
            ->assertOk()
            ->assertSee('SinadasAutoSaveDraft', false)
            ->assertSee("formType: 'request'", false)
            ->assertSee('captureStructure', false)
            ->assertSee('data-autosave-include-hidden', false);

        $this->actingAs($requester)->withSession(['draft_cleanup' => true])->get(route('requests.index'))
            ->assertOk()
            ->assertSee('data-sinadas-draft-success="1"', false);

        $this->actingAs($requester)->withSession(['error' => 'Simulasi kegagalan'])->get(route('requests.create'))
            ->assertOk()
            ->assertSee('data-sinadas-draft-failure="1"', false);
    }

    public function test_request_creator_cannot_approve_or_disburse_but_an_independent_authorized_actor_can(): void
    {
        $creator = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitA->id]);
        $approver = User::factory()->create(['level' => 'Rektor', 'unit_id' => $this->unitA->id]);
        $finance = User::factory()->create(['level' => 'Keuangan', 'unit_id' => $this->unitA->id]);
        $request = $this->makeRequest($creator, $this->unitA, 'Diverifikasi');

        $this->actingAs($creator)->post(route('requests.approve', $request))->assertForbidden();
        $this->assertSame('Diverifikasi', $request->fresh()->status);

        $this->actingAs($approver)->post(route('requests.approve', $request))->assertRedirect(route('requests.index'));
        $this->assertSame('Disetujui', $request->fresh()->status);

        $selfDisbursement = $this->makeRequest($creator, $this->unitB, 'Disetujui');
        $selfDisbursement->items()->update(['approval_status' => 'approved']);
        $this->actingAs($creator)->post(route('requests.disburse', $selfDisbursement))->assertForbidden();
        $this->actingAs($finance)->post(route('requests.disburse', $selfDisbursement))->assertRedirect(route('requests.index'));
        $this->assertSame('Dana Cair', $selfDisbursement->fresh()->status);
    }

    public function test_six_stage_request_workflow_checks_the_actor_at_each_transition(): void
    {
        $creator = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $pj = User::factory()->create(['level' => 'PJ Pengadaan', 'unit_id' => $this->unitA->id]);
        $rektor = User::factory()->create(['level' => 'Rektor', 'unit_id' => $this->unitA->id]);
        $finance = User::factory()->create(['level' => 'Keuangan', 'unit_id' => $this->unitA->id]);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitA->id]);
        $request = $this->makeRequest($creator, $this->unitA);

        $this->actingAs($creator)->post(route('requests.verify', $request))->assertForbidden();
        $this->actingAs($pj)->post(route('requests.verify', $request))->assertRedirect(route('requests.index'));
        $this->assertSame('Diverifikasi', $request->fresh()->status);

        $this->actingAs($rektor)->post(route('requests.approve', $request))->assertRedirect(route('requests.index'));
        $this->actingAs($finance)->post(route('requests.disburse', $request))->assertRedirect(route('requests.index'));
        $this->assertSame('Dana Cair', $request->fresh()->status);

        $this->actingAs($sarpras)->post(route('requests.confirm', $request))->assertForbidden();
        $this->actingAs($pj)->post(route('requests.confirm', $request))->assertRedirect(route('requests.index'));
        $this->assertSame('Dikonfirmasi', $request->fresh()->status);
        $this->actingAs($sarpras)->get(route('requests.receive.form', $request))->assertOk();
    }

    public function test_sarpras_can_choose_target_unit_but_items_must_share_that_locked_unit(): void
    {
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitA->id]);
        $payload = ['items' => [
            ['item_type' => 'Fisik', 'sifat_barang' => 'Tidak Habis Pakai', 'asset_type_id' => $this->assetType->id, 'item_name' => 'Satu', 'quantity' => 1, 'unit' => 'Unit', 'unit_id' => $this->unitB->id, 'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Satu'],
            ['item_type' => 'Fisik', 'sifat_barang' => 'Tidak Habis Pakai', 'asset_type_id' => $this->assetType->id, 'item_name' => 'Dua', 'quantity' => 1, 'unit' => 'Unit', 'unit_id' => $this->unitA->id, 'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Dua'],
        ]];

        $this->actingAs($sarpras)->post(route('requests.store'), $payload)->assertSessionHasErrors('items.1.unit_id');
        $this->assertDatabaseMissing('asset_requests', ['requester_id' => $sarpras->id]);
    }

    public function test_user_management_blocks_privilege_escalation_and_self_role_or_unit_changes(): void
    {
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitA->id]);
        $admin = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitA->id]);

        $this->actingAs($sarpras)->post(route('users.store'), [
            'name' => 'Escalation', 'username' => 'escalation', 'email' => 'escalation@example.test',
            'password' => 'password', 'password_confirmation' => 'password', 'level' => 'Admin', 'unit_id' => $this->unitA->id,
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['username' => 'escalation']);

        $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => $admin->name, 'username' => $admin->username, 'email' => $admin->email,
            'level' => 'Mahasiswa', 'unit_id' => $this->unitB->id, 'status' => 'Aktif',
        ])->assertSessionHasErrors(['level', 'unit_id']);
        $this->assertSame($this->unitA->id, $admin->fresh()->unit_id);

        $this->actingAs($sarpras)->get(route('users.index'))->assertOk()->assertDontSee($admin->email);
        $this->actingAs($sarpras)->get(route('users.show', $admin))->assertForbidden();
    }

    public function test_reports_scope_html_and_exports_to_actor_unit_and_finance_gets_only_maintenance_summary(): void
    {
        $assetA = $this->makeAsset($this->unitA, 'Report Visible Unit A');
        $this->makeAsset($this->unitB, 'Report Hidden Unit B');
        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);

        $this->actingAs($kalab)->post(route('reports.generate'), [
            'type' => 'assets',
        ])->assertOk()->assertSee('Report Visible Unit A')->assertDontSee('Report Hidden Unit B');
        $this->actingAs($kalab)->post(route('reports.generate'), [
            'type' => 'assets', 'unit_id' => $this->unitB->id,
        ])->assertForbidden();

        Excel::fake();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'assets', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'assets', 'unit_id' => $this->unitA->id]))->assertOk();
        Excel::assertDownloaded('laporan-aset.xlsx');
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'assets', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'assets', 'unit_id' => $this->unitA->id]))->assertDownload('laporan-assets-rincian-bagian-1-dari-1.pdf');

        $assetB = Asset::where('unit_id', $this->unitB->id)->firstOrFail();
        $borrowA = Borrowing::create([
            'asset_id' => $assetA->id, 'borrower_name' => 'Borrower Unit A', 'borrower_role' => 'Mahasiswa',
            'borrow_date' => now()->subDay()->toDateString(), 'return_date' => now()->addDay()->toDateString(),
            'purpose' => 'Praktikum', 'status' => 'Aktif',
        ]);
        Borrowing::create([
            'asset_id' => $assetB->id, 'borrower_name' => 'Borrower Unit B Secret', 'borrower_role' => 'Mahasiswa',
            'borrow_date' => now()->subDay()->toDateString(), 'return_date' => now()->addDay()->toDateString(),
            'purpose' => 'Praktikum', 'status' => 'Aktif',
        ]);
        $this->actingAs($kalab)->post(route('reports.generate'), [
            'type' => 'borrowing',
        ])->assertOk()->assertSee('Borrower Unit A')->assertDontSee('Borrower Unit B Secret');
        $this->actingAs($kalab)->post(route('reports.generate'), ['type' => 'borrowing', 'unit_id' => $this->unitB->id])->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'borrowing', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'borrowing', 'unit_id' => $this->unitA->id]))->assertOk();
        Excel::assertDownloaded('laporan-peminjaman.xlsx');
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'borrowing', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'borrowing', 'unit_id' => $this->unitA->id]))->assertDownload('laporan-borrowing.pdf');

        $maintenance = Maintenance::create([
            'asset_id' => $assetA->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(),
            'cost' => 125000, 'description' => 'Detail internal unit A', 'technician' => 'Teknisi Rahasia',
            'status' => 'Selesai', 'recorded_by' => $kalab->id,
        ]);
        Maintenance::create([
            'asset_id' => $assetB->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(),
            'cost' => 44000, 'description' => 'Detail internal unit B', 'technician' => 'Teknisi Unit B',
            'status' => 'Selesai', 'recorded_by' => $kalab->id,
        ]);
        $this->actingAs($kalab)->post(route('reports.generate'), [
            'type' => 'maintenance',
        ])->assertOk()->assertSee($maintenance->maintenance_id)->assertDontSee('Detail internal unit B');
        $this->actingAs($kalab)->post(route('reports.generate'), ['type' => 'maintenance', 'unit_id' => $this->unitB->id])->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'maintenance', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'maintenance', 'unit_id' => $this->unitA->id]))->assertOk();
        Excel::assertDownloaded('laporan-pemeliharaan.xlsx');
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'maintenance', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($kalab)->get(route('reports.export.pdf', ['type' => 'maintenance', 'unit_id' => $this->unitA->id]))->assertDownload('laporan-maintenance.pdf');
        $finance = User::factory()->create(['level' => 'Keuangan', 'unit_id' => $this->unitA->id]);
        $this->actingAs($finance)->post(route('reports.generate'), ['type' => 'assets'])->assertForbidden();
        $this->actingAs($finance)->post(route('reports.generate'), ['type' => 'borrowing'])->assertForbidden();
        $this->actingAs($finance)->post(route('reports.generate'), ['type' => 'maintenance'])
            ->assertOk()->assertSee('125.000')->assertDontSee($maintenance->maintenance_id)
            ->assertDontSee('Detail internal unit A')->assertDontSee('Teknisi Rahasia');
        $this->actingAs($finance)->get(route('reports.export.excel', ['type' => 'maintenance']))->assertOk();
        Excel::assertDownloaded('ringkasan-biaya-pemeliharaan.xlsx');
        $this->actingAs($finance)->get(route('reports.export.pdf', ['type' => 'maintenance']))
            ->assertDownload('laporan-biaya-pemeliharaan.pdf');
    }

    public function test_activity_log_is_restricted_and_immutable_and_qr_management_is_admin_sarpras_only(): void
    {
        $admin = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitA->id]);
        $student = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]);
        $log = ActivityLog::create(['user_id' => $admin->id, 'action' => 'TEST', 'description' => 'Immutable log']);

        $this->actingAs($admin)->get(route('activity-logs.index'))->assertOk();
        $this->actingAs($student)->get(route('activity-logs.index'))->assertForbidden();
        try {
            $log->update(['description' => 'Changed']);
            $this->fail('Activity log update must be blocked.');
        } catch (LogicException $exception) {
            $this->assertSame('Activity logs are immutable.', $exception->getMessage());
        }
        try {
            $log->delete();
            $this->fail('Activity log deletion must be blocked.');
        } catch (LogicException $exception) {
            $this->assertSame('Activity logs are immutable.', $exception->getMessage());
        }

        $this->actingAs($admin)->get(route('qrcodes.index'))->assertOk();
        $asset = $this->makeAsset($this->unitA, 'QR Export Test');
        QrCode::create(['asset_id' => $asset->id, 'code_content' => $asset->qr_code, 'status' => 'Aktif']);
        $this->actingAs($admin)->get(route('qrcodes.export-pdf'))->assertDownload('daftar-qrcode.pdf');
        $this->actingAs($student)->get(route('qrcodes.index'))->assertForbidden();
        $this->actingAs($student)->post(route('assets.generate-qrcode'), [])->assertForbidden();
    }

    public function test_dashboard_widgets_and_api_only_show_role_appropriate_unit_data(): void
    {
        $this->makeAsset($this->unitA, 'Dashboard Unit A');
        $this->makeAsset($this->unitB, 'Dashboard Unit B Secret');
        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $student = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]);

        $this->actingAs($kalab)->get(route('dashboard'))->assertOk()
            ->assertSee('Dashboard Unit A')->assertDontSee('Dashboard Unit B Secret');
        $this->actingAs($kalab)->get(route('api.stats'))->assertOk()->assertJsonPath('total_assets', 1);
        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertDontSee('Dashboard Unit A')->assertDontSee('Dashboard Unit B Secret');
        $this->actingAs($student)->get(route('api.stats'))->assertOk()
            ->assertJsonPath('total_assets', 0)->assertJsonPath('total_asset_value', 0);
    }

    public function test_vendor_offer_download_is_private_to_authorized_procurement_and_institution_roles(): void
    {
        $requester = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $pjOther = User::factory()->create(['level' => 'PJ Pengadaan', 'unit_id' => $this->unitB->id]);
        $rektor = User::factory()->create(['level' => 'Rektor', 'unit_id' => $this->unitB->id]);
        $request = $this->makeRequest($requester, $this->unitA, 'Disetujui');
        $filePath = 'procurement-quotations/private-offer.pdf';
        Storage::disk('local')->put($filePath, 'private vendor quotation');
        $offer = ProcurementOffer::create([
            'asset_request_id' => $request->id, 'vendor_name' => 'Vendor Private', 'offer_date' => now(),
            'subtotal' => 1000, 'total_price' => 1000, 'status' => 'Diajukan', 'submitted_by' => $pjOther->id,
            'quotation_file' => $filePath,
        ]);

        $this->actingAs(User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitA->id]))
            ->get(route('procurement.download-quotation', $offer))->assertForbidden();
        $this->actingAs($rektor)->get(route('procurement.download-quotation', $offer))->assertDownload('private-offer.pdf');
    }
}
