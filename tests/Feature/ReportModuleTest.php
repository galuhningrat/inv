<?php

namespace Tests\Feature;

use App\Exports\AssetsExport;
use App\Exports\BorrowingsExport;
use App\Exports\FinancialExport;
use App\Exports\IntangibleAssetsExport;
use App\Exports\MaintenanceCostSummaryExport;
use App\Exports\MaintenancesExport;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use App\Models\BorrowingReturn;
use App\Models\BorrowingReturnItem;
use App\Models\IntangibleAsset;
use App\Models\Maintenance;
use App\Models\MaintenanceCostItem;
use App\Models\MaintenanceIncident;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ReportModuleTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unitA;
    private Unit $unitB;
    private AssetType $assetType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->unitA = Unit::factory()->create(['name' => 'Report Unit A', 'category' => 'Laboratorium']);
        $this->unitB = Unit::factory()->create(['name' => 'Report Unit B', 'category' => 'Laboratorium']);
        $category = AssetCategory::firstOrCreate(['code' => 'RPT'], ['name' => 'Report Tests', 'is_active' => true]);
        $this->assetType = AssetType::firstOrCreate(['code' => 'RPA'], ['name' => 'Aset Report', 'asset_category_id' => $category->id]);
    }

    private function asset(Unit $unit, string $name, float $price = 250000): Asset
    {
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $this->assetType->id, 'name' => $name, 'brand' => 'Vendor',
            'price' => $price, 'purchase_date' => now()->subMonth()->toDateString(),
        ]);

        return Asset::forceCreate([
            'asset_batch_id' => $batch->id, 'unit_id' => $unit->id, 'serial_number' => 'SER-'.$name,
            'location' => 'Ruang '.$name, 'condition' => 'Baik', 'status' => 'Tersedia', 'qr_code' => 'QR-'.$name,
        ]);
    }

    private function borrowing(User $borrower, Asset $asset, array $overrides = []): Borrowing
    {
        return Borrowing::create(array_merge([
            'asset_id' => $asset->id, 'borrower_name' => 'Peminjam Report', 'borrower_role' => 'Mahasiswa',
            'borrower_user_id' => $borrower->id, 'requester_unit_id' => $borrower->unit_id,
            'borrow_date' => now()->subDay()->toDateString(), 'return_date' => now()->addDay()->toDateString(),
            'purpose' => 'Praktikum', 'status' => 'Aktif',
        ], $overrides));
    }

    public function test_intangible_report_uses_allowlist_dynamic_expiry_and_all_three_outputs(): void
    {
        $asset = IntangibleAsset::factory()->create([
            'unit_id' => $this->unitA->id, 'name' => 'Report Software', 'product_key' => 'TOP-SECRET-KEY',
            'vendor' => 'Report Vendor',
            'access_url' => 'https://private.example.test/login', 'certificate_file' => 'private/cert.pdf',
            'expiry_date' => now()->subDay()->toDateString(), 'reminder_days' => 10,
            'category_data' => ['credential' => 'SECRET-CREDENTIAL'],
        ]);
        $upcoming = IntangibleAsset::factory()->create([
            'unit_id' => $this->unitA->id, 'vendor' => 'Upcoming Vendor', 'expiry_date' => now()->addDays(5)->toDateString(),
            'reminder_days' => 10, 'status' => 'Aktif',
        ]);
        $admin = User::factory()->create(['level' => 'Admin']);

        $this->assertTrue(Gate::forUser($admin)->allows('view-report', 'intangible'));
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'intangible'])
            ->assertOk()->assertSee('Report Software')->assertSee('Kedaluwarsa')->assertSee('Akan berakhir')
            ->assertDontSee('TOP-SECRET-KEY')->assertDontSee('private.example.test')->assertDontSee('SECRET-CREDENTIAL');

        Excel::fake();
        $this->actingAs($admin)->get(route('reports.export.excel', ['type' => 'intangible']))->assertOk();
        Excel::assertDownloaded('laporan-aset-non-fisik.xlsx');
        $this->actingAs($admin)->get(route('reports.export.pdf', ['type' => 'intangible']))
            ->assertDownload('laporan-aset-non-fisik.pdf');
        $this->assertDatabaseHas('intangible_assets', ['id' => $asset->id, 'status' => 'Aktif']);
        $this->assertDatabaseHas('intangible_assets', ['id' => $upcoming->id, 'status' => 'Aktif']);

        $row = (new IntangibleAssetsExport(collect([[
            'asset_code' => 'NF-1', 'name' => 'Report Software', 'category' => 'Software', 'vendor' => 'Vendor',
            'unit_name' => 'Unit A', 'pic_name' => null, 'activation_date' => now(), 'license_type' => 'Selamanya',
            'expiry_date' => null, 'status' => 'Aktif', 'expiry_indicator' => 'Tidak ditentukan',
        ]])))->map([
            'asset_code' => 'NF-1', 'name' => '=HYPERLINK("https://evil.test")', 'category' => 'Software', 'vendor' => 'Vendor',
            'unit_name' => 'Unit A', 'pic_name' => null, 'activation_date' => now(), 'license_type' => 'Selamanya',
            'expiry_date' => null, 'status' => 'Aktif', 'expiry_indicator' => 'Tidak ditentukan',
        ]);
        $this->assertStringStartsWith("'=", $row[1]);
    }

    public function test_intangible_unit_category_and_activation_date_filters_are_scoped(): void
    {
        IntangibleAsset::factory()->create(['unit_id' => $this->unitA->id, 'name' => 'Software Match', 'vendor' => 'Vendor A', 'activation_date' => '2026-11-10']);
        IntangibleAsset::factory()->create(['unit_id' => $this->unitA->id, 'category' => 'HAKI/Paten', 'name' => 'Patent Excluded', 'vendor' => 'Vendor B', 'activation_date' => '2026-11-10']);
        IntangibleAsset::factory()->create(['unit_id' => $this->unitA->id, 'name' => 'Old Excluded', 'vendor' => 'Vendor C', 'activation_date' => '2025-11-10']);
        IntangibleAsset::factory()->create(['unit_id' => $this->unitB->id, 'name' => 'Other Unit Excluded', 'vendor' => 'Vendor D']);
        $kaprodi = User::factory()->create(['level' => 'Kaprodi', 'unit_id' => $this->unitA->id]);

        $this->actingAs($kaprodi)->post(route('reports.generate'), [
            'type' => 'intangible', 'category' => 'Software', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
        ])->assertOk()->assertSee('Software Match')->assertDontSee('Patent Excluded')->assertDontSee('Old Excluded')->assertDontSee('Other Unit Excluded');
        $this->actingAs($kaprodi)->post(route('reports.generate'), ['type' => 'intangible', 'unit_id' => $this->unitB->id])->assertForbidden();
    }

    public function test_non_filter_roles_cannot_override_unit_and_filters_apply_to_preview_pdf_and_excel(): void
    {
        $assetA = $this->asset($this->unitA, 'Visible A');
        $this->asset($this->unitB, 'Hidden B');
        $reporter = User::factory()->create(['level' => 'Kaprodi', 'unit_id' => $this->unitA->id]);

        $this->actingAs($reporter)->post(route('reports.generate'), ['type' => 'assets', 'ids' => (string) $assetA->id, 'types' => 'asset'])
            ->assertOk()->assertSee('Visible A')->assertDontSee('Hidden B');
        $this->actingAs($reporter)->post(route('reports.generate'), ['type' => 'assets', 'unit_id' => $this->unitB->id])->assertForbidden();
        $this->actingAs($reporter)->get(route('reports.export.pdf', ['type' => 'assets', 'unit_id' => $this->unitB->id]))->assertForbidden();
        Excel::fake();
        $this->actingAs($reporter)->get(route('reports.export.excel', ['type' => 'assets', 'unit_id' => $this->unitB->id]))->assertForbidden();
        $this->actingAs($reporter)->get(route('reports.export.excel', ['type' => 'assets', 'unit_id' => $this->unitA->id]))->assertOk();
        Excel::assertDownloaded('laporan-aset.xlsx');
        $this->actingAs($reporter)->get(route('reports.export.pdf', ['type' => 'assets', 'unit_id' => $this->unitA->id]))->assertDownload('laporan-assets-rincian-bagian-1-dari-1.pdf');

        $admin = User::factory()->create(['level' => 'Admin']);
        $this->actingAs($admin)->post(route('reports.generate'), [
            'type' => 'assets', 'unit_id' => $this->unitA->id, 'ids' => (string) Asset::where('unit_id', $this->unitB->id)->firstOrFail()->id,
        ])->assertOk()->assertDontSee('Hidden B');

        $this->assertDatabaseHas('assets', ['id' => $assetA->id]);
        $this->actingAs(User::factory()->create(['level' => 'Mahasiswa']))
            ->post(route('reports.generate'), ['type' => 'assets'])->assertForbidden();
        $student = User::factory()->create(['level' => 'Mahasiswa']);
        $this->actingAs($student)->get(route('reports.export.pdf', ['type' => 'assets']))->assertForbidden();
        $this->actingAs($student)->get(route('reports.export.excel', ['type' => 'assets']))->assertForbidden();
        $this->assertDatabaseMissing('activity_logs', ['user_id' => $student->id, 'action' => 'EXPORT']);
    }

    public function test_scoped_borrowing_report_only_exposes_items_and_returns_owned_by_the_users_unit(): void
    {
        $assetA = $this->asset($this->unitA, 'Scoped Item A');
        $assetB = $this->asset($this->unitB, 'Hidden Scoped Item B');
        $borrower = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitB->id]);
        $borrowing = $this->borrowing($borrower, $assetA, ['requester_unit_id' => $this->unitB->id]);
        $itemA = BorrowingItem::create([
            'borrowing_id' => $borrowing->id, 'asset_id' => $assetA->id, 'asset_code_snapshot' => $assetA->asset_id,
            'asset_name_snapshot' => 'Scoped Item A', 'owner_unit_id' => $this->unitA->id,
            'approved_quantity' => 1, 'handed_over_quantity' => 1,
        ]);
        $itemB = BorrowingItem::create([
            'borrowing_id' => $borrowing->id, 'asset_id' => $assetB->id, 'asset_code_snapshot' => $assetB->asset_id,
            'asset_name_snapshot' => 'Hidden Scoped Item B', 'owner_unit_id' => $this->unitB->id,
            'approved_quantity' => 1, 'handed_over_quantity' => 1,
        ]);
        $return = BorrowingReturn::create([
            'borrowing_id' => $borrowing->id, 'returned_at' => now(), 'overall_status' => 'Sebagian',
        ]);
        BorrowingReturnItem::create(['borrowing_return_id' => $return->id, 'borrowing_item_id' => $itemA->id, 'quantity_returned' => 1, 'quantity_lost' => 0, 'condition' => 'B']);
        BorrowingReturnItem::create(['borrowing_return_id' => $return->id, 'borrowing_item_id' => $itemB->id, 'quantity_returned' => 1, 'quantity_lost' => 0, 'condition' => 'B']);

        $kalab = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $response = $this->actingAs($kalab)->post(route('reports.generate'), ['type' => 'borrowing'])
            ->assertOk()->assertSee('Scoped Item A')->assertDontSee('Hidden Scoped Item B');
        $reported = $response->viewData('data')->firstWhere('id', $borrowing->id);
        $this->assertCount(1, $reported->items);
        $this->assertSame($itemA->id, $reported->items->first()->id);
        $this->assertCount(1, $reported->returns->first()->items);
        $this->assertSame($itemA->id, $reported->returns->first()->items->first()->borrowing_item_id);

        Excel::fake();
        $this->actingAs($kalab)->get(route('reports.export.excel', ['type' => 'borrowing']))->assertOk();
        Excel::assertDownloaded('laporan-peminjaman.xlsx');
    }

    public function test_report_filter_ids_and_types_are_strict_and_limited(): void
    {
        $admin = User::factory()->create(['level' => 'Admin']);
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'assets', 'ids' => '1,not-an-id'])->assertStatus(422);
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'assets', 'ids' => '1,2', 'types' => 'asset'])->assertStatus(422);
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'assets', 'ids' => '1', 'types' => 'unknown'])->assertStatus(422);
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'financial', 'ids' => '1'])->assertStatus(422);
        $this->actingAs($admin)->post(route('reports.generate'), ['type' => 'assets', 'ids' => implode(',', range(1, 501))])->assertStatus(422);
    }

    public function test_borrowing_report_supports_multi_item_legacy_overdue_compensation_and_sanction(): void
    {
        $assetA = $this->asset($this->unitA, 'Borrow Item A');
        $assetB = $this->asset($this->unitA, 'Borrow Item B');
        $user = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitA->id]);
        $multi = $this->borrowing($user, $assetA, [
            'borrow_date' => now()->subDays(5)->toDateString(), 'return_date' => now()->subDay()->toDateString(),
            'compensation_required' => true, 'compensation_amount' => 75000, 'compensation_status' => 'Belum Dibayar',
            'academic_sanction_required' => true, 'academic_sanction_status' => 'Menunggu', 'academic_sanction_notes' => 'Tinjau prodi',
        ]);
        BorrowingItem::create(['borrowing_id' => $multi->id, 'asset_id' => $assetA->id, 'asset_code_snapshot' => $assetA->asset_id, 'asset_name_snapshot' => 'Borrow Item A', 'owner_unit_id' => $this->unitA->id, 'approved_quantity' => 1, 'handed_over_quantity' => 1]);
        BorrowingItem::create(['borrowing_id' => $multi->id, 'asset_id' => $assetB->id, 'asset_code_snapshot' => $assetB->asset_id, 'asset_name_snapshot' => 'Borrow Item B', 'owner_unit_id' => $this->unitA->id, 'approved_quantity' => 1, 'handed_over_quantity' => 1]);
        $legacy = $this->borrowing($user, $assetA, ['borrowing_id' => 'BRW-REPORT-LEGACY']);

        $this->actingAs($user)->post(route('reports.generate'), ['type' => 'borrowing'])
            ->assertOk()->assertSee('Borrow Item A')->assertSee('Borrow Item B')->assertSee('75.000')->assertSee('Tinjau prodi')->assertSee('Ya');
        $this->assertFalse($legacy->fresh()->isOverdue());

        Excel::fake();
        $this->actingAs($user)->get(route('reports.export.excel', ['type' => 'borrowing']))->assertOk();
        Excel::assertDownloaded('laporan-peminjaman.xlsx');
        $this->actingAs($user)->get(route('reports.export.pdf', ['type' => 'borrowing']))->assertDownload('laporan-borrowing.pdf');
        $this->assertSame(2, (new BorrowingsExport(collect([$multi])))->collection()->count());
    }

    public function test_borrowing_overdue_helper_distinguishes_open_and_returned_late_transactions(): void
    {
        $asset = $this->asset($this->unitA, 'Due Asset');
        $user = User::factory()->create(['level' => 'Admin']);
        $lateOpen = $this->borrowing($user, $asset, ['return_date' => now('Asia/Jakarta')->subDay()->toDateString(), 'status' => 'Aktif']);
        $returned = $this->borrowing($user, $asset, ['return_date' => now('Asia/Jakarta')->subDays(3)->toDateString(), 'actual_return_date' => now('Asia/Jakarta')->subDay()->toDateString(), 'status' => 'Selesai']);
        $returnedOnTime = $this->borrowing($user, $asset, ['return_date' => now('Asia/Jakarta')->subDays(2)->toDateString(), 'actual_return_date' => now('Asia/Jakarta')->subDays(3)->toDateString(), 'status' => 'Selesai']);
        $this->assertTrue($lateOpen->isOverdue());
        $this->assertFalse($returned->isOverdue());
        $this->assertTrue($returned->isLateForReport());
        $this->assertFalse($returnedOnTime->isLateForReport());
        $this->assertSame('Selesai', $returned->fresh()->status);
    }

    public function test_maintenance_emergency_vendor_decision_and_cost_use_only_maintenance_total(): void
    {
        $asset = $this->asset($this->unitA, 'Maintenance Asset');
        $user = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitA->id]);
        $maintenance = Maintenance::create([
            'asset_id' => $asset->id, 'type' => 'Emergensi', 'maintenance_date' => now()->toDateString(),
            'cost' => 125000, 'description' => 'Emergency repair', 'technician' => 'Vendor old field', 'status' => 'Selesai', 'recorded_by' => $user->id,
        ]);
        MaintenanceIncident::create([
            'maintenance_id' => $maintenance->id, 'detected_at' => now()->subHour(), 'chronology' => 'Power supply failed',
            'vendor_name' => 'Vendor External', 'technician_type' => 'Vendor Eksternal', 'technician_name' => 'Teknisi Vendor',
            'recommendation' => 'Ganti unit', 'rector_decision' => 'Disetujui', 'rector_notes' => 'Setuju tindak lanjut',
        ]);
        MaintenanceCostItem::create(['maintenance_id' => $maintenance->id, 'category' => 'Komponen', 'description' => 'Power supply', 'quantity' => 1, 'unit_price' => 125000, 'subtotal' => 125000]);

        $this->actingAs($user)->post(route('reports.generate'), ['type' => 'maintenance'])
            ->assertOk()->assertSee('Vendor External')->assertSee('Emergensi')->assertSee('Ganti unit')->assertSee('Setuju tindak lanjut');
        $this->assertSame(125000.0, (float) $maintenance->fresh()->cost);
        Excel::fake();
        $this->actingAs($user)->get(route('reports.export.excel', ['type' => 'maintenance']))->assertOk();
        Excel::assertDownloaded('laporan-pemeliharaan.xlsx');
        $this->actingAs($user)->get(route('reports.export.pdf', ['type' => 'maintenance']))->assertDownload('laporan-maintenance.pdf');
    }

    public function test_financial_metrics_are_separate_and_maintenance_totals_are_not_double_counted(): void
    {
        $asset = $this->asset($this->unitA, 'Finance Physical', 300000);
        $user = User::factory()->create(['level' => 'Admin', 'unit_id' => $this->unitA->id]);
        $maintenance = Maintenance::create([
            'asset_id' => $asset->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(), 'cost' => 40000,
            'description' => 'Finance test', 'technician' => 'Internal', 'status' => 'Selesai', 'recorded_by' => $user->id,
        ]);
        MaintenanceCostItem::create(['maintenance_id' => $maintenance->id, 'category' => 'Jasa', 'description' => 'Repair', 'quantity' => 1, 'unit_price' => 40000, 'subtotal' => 40000]);
        $request = AssetRequest::forceCreate([
            'requester_id' => $user->id, 'unit_id' => $this->unitA->id, 'request_type' => 'aset', 'status' => 'Disetujui',
            'period_month' => now()->month, 'period_year' => now()->year, 'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Approved purchase estimate',
        ]);
        AssetRequestItem::forceCreate([
            'asset_request_id' => $request->id, 'unit_id' => $this->unitA->id, 'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai', 'asset_type_id' => $this->assetType->id, 'item_name' => 'Procurement line',
            'quantity' => 2, 'unit' => 'Unit', 'estimated_price_per_unit' => 60000,
            'approval_status' => 'approved', 'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Approved',
        ]);
        AssetRequestItem::forceCreate([
            'asset_request_id' => $request->id, 'unit_id' => $this->unitA->id, 'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai', 'asset_type_id' => $this->assetType->id, 'item_name' => 'Unapproved procurement line',
            'quantity' => 1, 'unit' => 'Unit', 'estimated_price_per_unit' => 999000,
            'approval_status' => 'pending', 'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru', 'reason' => 'Still pending',
        ]);
        $borrowing = $this->borrowing($user, $asset, ['compensation_required' => true, 'compensation_amount' => 50000, 'compensation_status' => 'Dibayar']);

        $this->actingAs($user)->post(route('reports.generate'), ['type' => 'financial', 'unit_id' => $this->unitA->id])
            ->assertOk()->assertSee('Nilai Perolehan Inventaris Aset')->assertSee('Biaya Pemeliharaan Aktual')
            ->assertSee('Nilai ganti rugi ditetapkan')->assertSee('Nilai ganti rugi berstatus Dibayar')->assertSee('300.000')->assertSee('120.000')->assertSee('40.000')->assertSee('50.000')->assertDontSee('1.119.000');
        $this->assertSame('Dibayar', $borrowing->fresh()->compensation_status);
        Excel::fake();
        $this->actingAs($user)->get(route('reports.export.excel', ['type' => 'financial', 'unit_id' => $this->unitA->id]))->assertOk();
        Excel::assertDownloaded('laporan-keuangan.xlsx');
        $this->actingAs($user)->get(route('reports.export.pdf', ['type' => 'financial', 'unit_id' => $this->unitA->id]))->assertDownload('laporan-keuangan.pdf');
    }

    public function test_export_activity_log_records_format_period_unit_and_system_category(): void
    {
        $user = User::factory()->create(['level' => 'Admin']);
        $this->actingAs($user)->get(route('reports.export.pdf', ['type' => 'assets', 'start_date' => now()->subMonth()->toDateString(), 'end_date' => now()->toDateString()]))->assertDownload('laporan-assets-rincian-bagian-1-dari-1.pdf');
        $log = ActivityLog::where('action', 'EXPORT')->where('user_id', $user->id)->latest('id')->firstOrFail();
        $this->assertSame('system', $log->module);
        $this->assertStringContainsString('PDF', $log->description);
        $this->assertStringContainsString('periode', $log->description);
        $this->assertStringContainsString('Semua unit', $log->description);

        Excel::fake();
        $this->actingAs($user)->get(route('reports.export.excel', ['type' => 'assets']))->assertOk();
        $this->assertSame(2, ActivityLog::where('action', 'EXPORT')->where('user_id', $user->id)->count());
    }

    public function test_finance_maintenance_output_is_only_a_unit_cost_summary(): void
    {
        $asset = $this->asset($this->unitA, 'Finance private asset');
        $user = User::factory()->create(['level' => 'Admin']);
        Maintenance::create([
            'asset_id' => $asset->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(), 'cost' => 88000,
            'description' => 'Private details must not show', 'technician' => 'Private technician', 'status' => 'Selesai', 'recorded_by' => $user->id,
        ]);
        $finance = User::factory()->create(['level' => 'Keuangan']);
        $this->actingAs($finance)->post(route('reports.generate'), ['type' => 'maintenance'])
            ->assertOk()->assertSee('88.000')->assertDontSee('Private details must not show')->assertDontSee('Private technician');
        Excel::fake();
        $this->actingAs($finance)->get(route('reports.export.excel', ['type' => 'maintenance']))->assertOk();
        Excel::assertDownloaded('ringkasan-biaya-pemeliharaan.xlsx');
        $this->actingAs($finance)->get(route('reports.export.pdf', ['type' => 'maintenance']))->assertDownload('laporan-biaya-pemeliharaan.pdf');
    }

    public function test_all_report_export_classes_apply_text_formula_sanitization_and_pdf_uses_official_letterhead(): void
    {
        $financial = new FinancialExport([
            'total_assets' => 0, 'inventory_acquisition_value' => 0, 'approved_procurement_estimate' => 0,
            'maintenance_actual_cost' => 0, 'maintenance_records' => 0, 'compensation_assessed' => 0, 'compensation_reported_paid' => 0,
        ]);
        $emptySummary = ['rows' => collect(), 'total_records' => 0, 'total_cost' => 0];
        $exports = [
            new AssetsExport(collect()),
            new IntangibleAssetsExport(collect()),
            new BorrowingsExport(collect()),
            new MaintenancesExport(collect()),
            new MaintenanceCostSummaryExport($emptySummary),
            $financial,
        ];
        foreach ($exports as $export) {
            $method = new \ReflectionMethod($export, 'safeRow');
            $this->assertSame(["'=1+1", "'+cmd", "'-2", "'@SUM(A1:A2)", -5], $method->invoke($export, ['=1+1', '+cmd', '-2', '@SUM(A1:A2)', -5]));
        }
        $this->assertFileExists(public_path('assets/kop-surat-stti-asli.jpg'));
        $this->assertTrue(is_file(resource_path('views/reports/pdf/intangible.blade.php')));
    }
}
