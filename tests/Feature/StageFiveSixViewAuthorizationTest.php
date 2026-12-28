<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\ProcurementOffer;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StageFiveSixViewAuthorizationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sidebar_links_follow_module_and_feature_gates(): void
    {
        $student = User::factory()->create(['level' => 'Mahasiswa']);
        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee(route('borrowings.index'))
            ->assertDontSee(route('users.index'))
            ->assertDontSee(route('activity-logs.index'))
            ->assertDontSee(route('qrcodes.index'))
            ->assertDontSee(route('reports.index'));

        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->actingAs($sarpras)->get(route('dashboard'))->assertOk()
            ->assertSee(route('users.index'))
            ->assertSee(route('activity-logs.index'))
            ->assertDontSee(route('qrcodes.index'));
    }

    public function test_report_cards_follow_report_type_gates(): void
    {
        $maintenanceTeam = User::factory()->create(['level' => 'Tim Pemeliharaan']);
        $this->actingAs($maintenanceTeam)->get(route('reports.index'))->assertOk()
            ->assertSee('Laporan Pemeliharaan')
            ->assertDontSee('Laporan Inventaris Aset')
            ->assertDontSee('Laporan Peminjaman')
            ->assertDontSee('Laporan Keuangan');

        $finance = User::factory()->create(['level' => 'Keuangan']);
        $this->actingAs($finance)->get(route('reports.index'))->assertOk()
            ->assertSee('Laporan Keuangan')
            ->assertSee('Laporan Pemeliharaan')
            ->assertDontSee('Laporan Inventaris Aset')
            ->assertDontSee('Laporan Peminjaman');
    }

    public function test_batch_edit_actions_and_endpoint_use_the_same_gate(): void
    {
        $unit = Unit::create(['name' => 'UI Asset Unit', 'category' => 'Laboratorium', 'asset_id_code' => 'UIA']);
        $category = AssetCategory::firstOrCreate(['code' => 'UIT'], ['name' => 'UI Test', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'UIX'], ['name' => 'UI Test Asset', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => 'Batch Otorisasi UI',
            'price' => 100000,
            'purchase_date' => now()->toDateString(),
        ]);
        Asset::forceCreate([
            'asset_batch_id' => $batch->id,
            'unit_id' => $unit->id,
            'serial_number' => 'UI-SERIAL-001',
            'location' => 'Ruang Uji',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'UI-QR-001',
        ]);

        $student = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $unit->id]);
        $this->actingAs($student)->get(route('assets-inv.group-detail', ['batch_id' => $batch->id]))->assertOk()
            ->assertDontSee(route('assets-inv.edit-batch', $batch));
        $this->actingAs($student)->get(route('assets-inv.edit-batch', $batch))->assertForbidden();

        $sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $unit->id]);
        $this->actingAs($sarpras)->get(route('assets-inv.group-detail', ['batch_id' => $batch->id]))->assertOk()
            ->assertSee(route('assets-inv.edit-batch', $batch));
        $this->actingAs($sarpras)->get(route('assets-inv.edit-batch', $batch))->assertOk();
    }

    public function test_procurement_controls_follow_procurement_offer_policy(): void
    {
        $unit = Unit::create(['name' => 'UI Procurement Unit', 'category' => 'Laboratorium', 'asset_id_code' => 'UIP']);
        $requester = User::factory()->create(['level' => 'Kalab', 'unit_id' => $unit->id]);
        $pj = User::factory()->create(['level' => 'PJ Pengadaan', 'unit_id' => $unit->id]);
        $rektor = User::factory()->create(['level' => 'Rektor', 'unit_id' => $unit->id]);

        $assetRequest = AssetRequest::create([
            'requester_id' => $requester->id,
            'unit_id' => $unit->id,
            'request_type' => 'aset',
            'status' => 'Disetujui',
            'period_month' => now()->month,
            'period_year' => now()->year,
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Pengujian antarmuka',
        ]);
        AssetRequestItem::forceCreate([
            'asset_request_id' => $assetRequest->id,
            'unit_id' => $unit->id,
            'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai',
            'item_name' => 'Perangkat Uji',
            'quantity' => 1,
            'unit' => 'Unit',
            'approval_status' => 'approved',
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Pengujian antarmuka',
        ]);
        $offer = ProcurementOffer::create([
            'asset_request_id' => $assetRequest->id,
            'vendor_name' => 'Vendor UI',
            'offer_date' => now(),
            'subtotal' => 500000,
            'total_price' => 500000,
            'status' => 'Diajukan',
            'submitted_by' => $pj->id,
        ]);

        $this->actingAs($pj)->get(route('procurement.index', $assetRequest))->assertOk()
            ->assertSee('Tambah Penawaran')
            ->assertDontSee('Pilih Vendor Ini');

        $this->actingAs($rektor)->get(route('procurement.index', $assetRequest))->assertOk()
            ->assertDontSee('Tambah Penawaran')
            ->assertSee('Pilih Vendor Ini');
    }
}
