<?php

namespace Tests\Feature\Uat;

use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\Location;
use App\Models\QrCode;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrossModuleWorkflowUatTest extends TestCase
{
    use DatabaseTransactions;

    public function test_request_receipt_creates_master_asset_qr_and_report_output(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $sarpras = User::factory()->create(['level' => 'Sarpras']);
        $unit = Unit::factory()->create(['name' => 'UAT Modular Lab', 'category' => 'Laboratorium']);
        $location = Location::create(['unit_id' => $unit->id, 'name' => 'Ruang UAT']);
        $type = AssetType::firstOrCreate(['code' => 'UAT'], ['name' => 'UAT Hardware']);

        $request = AssetRequest::create([
            'requester_id' => $sarpras->id, 'unit_id' => $unit->id, 'request_type' => 'aset',
            'status' => 'Dikonfirmasi', 'alasan_pengajuan' => 'Pengadaan Baru', 'priority' => 'Normal',
            'reason' => 'Perangkat uji lintas modul', 'period_month' => now()->month, 'period_year' => now()->year,
        ]);
        $item = AssetRequestItem::create([
            'asset_request_id' => $request->id, 'unit_id' => $unit->id, 'item_type' => 'Fisik',
            'sifat_barang' => 'Tidak Habis Pakai', 'asset_type_id' => $type->id, 'item_name' => 'Laptop UAT',
            'quantity' => 1, 'unit' => 'Unit', 'estimated_price_per_unit' => 10000000,
            'approval_status' => 'approved', 'priority' => 'Normal', 'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'UAT',
        ]);

        $this->actingAs($sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->toDateString(), 'penanggung_jawab_id' => $sarpras->id,
            'unit_id' => $unit->id, 'location_id' => $location->id, 'location_detail' => 'Meja UAT',
            'brand' => [$item->id => 'Vendor UAT'], 'model' => [$item->id => 'Model UAT'],
            'prices' => [$item->id => 9500000], 'received_quantities' => [$item->id => 1],
            'images' => [$item->id => [UploadedFile::fake()->image('uat.jpg')]],
            'serial_numbers' => [$item->id => ['UAT-SERIAL-001']], 'conditions' => [$item->id => ['Baik']],
            'category_data' => [$item->id => ['subkategori' => 'laptop']],
        ])->assertRedirect(route('requests.index'));

        $asset = \App\Models\Asset::where('serial_number', 'UAT-SERIAL-001')->firstOrFail();
        $qr = QrCode::where('asset_id', $asset->id)->firstOrFail();
        $token = Crypt::decryptString($qr->scan_token_ciphertext);

        $this->actingAs($sarpras)->get(route('assets-inv.show', $asset))->assertOk();
        $this->actingAs($sarpras)->get(route('qrcodes.scan', $token))->assertOk()->assertDontSee($token);
        $this->actingAs($sarpras)->post(route('reports.generate'), ['type' => 'assets'])
            ->assertOk()->assertSee('LAPORAN INVENTARIS ASET');
    }
}
