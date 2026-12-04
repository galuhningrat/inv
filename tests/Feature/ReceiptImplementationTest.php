<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\IntangibleAsset;
use App\Models\Location;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReceiptImplementationTest extends TestCase
{
    use DatabaseTransactions;

    private User $sarpras;
    private User $mahasiswa;
    private Unit $unitA;
    private Unit $unitB;
    private Location $locationA;
    private Location $locationB;
    private AssetType $type;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->sarpras = User::factory()->create(['level' => 'Sarpras']);
        $this->mahasiswa = User::factory()->create(['level' => 'Mahasiswa']);
        $this->unitA = Unit::factory()->create(['name' => 'Unit Pemohon', 'category' => 'Laboratorium']);
        $this->unitB = Unit::factory()->create(['name' => 'Unit Tujuan', 'category' => 'Prodi']);
        $this->locationA = Location::create(['unit_id' => $this->unitA->id, 'name' => 'Ruang A']);
        $this->locationB = Location::create(['unit_id' => $this->unitB->id, 'name' => 'Ruang B']);
        $this->type = AssetType::firstOrCreate(['code' => 'KOM'], ['name' => 'Komputer & Laptop']);
    }

    private function requestWithItem(string $itemType = 'Fisik', string $sifat = 'Tidak Habis Pakai', int $quantity = 2): array
    {
        $request = AssetRequest::create([
            'requester_id' => $this->mahasiswa->id,
            'unit_id' => $this->unitA->id,
            'request_type' => 'aset',
            'status' => 'Dikonfirmasi',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'priority' => 'Normal',
            'reason' => 'Kebutuhan unit',
            'period_month' => now()->month,
            'period_year' => now()->year,
        ]);

        $item = AssetRequestItem::create([
            'asset_request_id' => $request->id,
            'unit_id' => $this->unitA->id,
            'item_type' => $itemType,
            'sifat_barang' => $sifat,
            'asset_type_id' => $itemType === 'Fisik' ? $this->type->id : null,
            'category' => $itemType === 'Non-Fisik' ? 'Software' : null,
            'item_name' => $itemType === 'Fisik' ? 'Laptop Uji' : 'Lisensi Uji',
            'quantity' => $quantity,
            'unit' => $itemType === 'Fisik' ? 'Unit' : 'Lisensi',
            'estimated_price_per_unit' => 1000000,
            'approval_status' => 'approved',
            'priority' => 'Normal',
            'alasan_pengajuan' => 'Pengadaan Baru',
            'reason' => 'Kebutuhan unit',
        ]);

        return [$request, $item];
    }

    private function physicalPayload(AssetRequestItem $item, int $count, array $serials, array $placements = []): array
    {
        return [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => $count],
            'brand' => [$item->id => 'ASUS'],
            'model' => [$item->id => 'ROG'],
            'prices' => [$item->id => 1000000],
            'category_data' => [$item->id => ['subkategori' => 'laptop']],
            'serial_numbers' => [$item->id => $serials],
            'conditions' => [$item->id => array_fill(0, $count, 'Baik')],
            'images' => [$item->id => array_map(fn ($index) => UploadedFile::fake()->image("unit-{$index}.jpg"), range(1, $count))],
            'placements' => [$item->id => $placements],
        ];
    }

    public function test_partial_physical_receipts_are_accumulated_and_each_asset_can_be_assigned_to_its_unit(): void
    {
        [$request, $item] = $this->requestWithItem(quantity: 2);

        $first = $this->physicalPayload($item, 1, ['SN-UNIT-B'], [
            0 => ['unit_id' => $this->unitB->id, 'location_id' => $this->locationB->id, 'location_detail' => 'Meja 1'],
        ]);
        $first['receipt_proof_files'] = [$item->id => UploadedFile::fake()->create('nota-1.pdf', 100, 'application/pdf')];
        $response = $this->actingAs($this->sarpras)->post(route('requests.receive', $request), $first);
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('draft_cleanup', true);
        $this->assertEquals('Diterima Sebagian', $request->fresh()->status);
        $this->assertEquals(1, $item->fresh()->received_quantity);
        $asset = Asset::where('serial_number', 'SN-UNIT-B')->firstOrFail();
        $this->assertEquals($item->id, $asset->asset_request_item_id);
        $this->assertEquals($this->unitB->id, $asset->unit_id);
        $this->assertEquals($this->locationB->id, $asset->location_id);

        $second = $this->physicalPayload($item, 1, ['SN-UNIT-A'], [
            0 => ['unit_id' => $this->unitA->id, 'location_id' => $this->locationA->id, 'location_detail' => 'Meja 2'],
        ]);
        $this->actingAs($this->sarpras)->post(route('requests.receive', $request), $second)->assertSessionHasNoErrors();
        $this->assertEquals('Diterima', $request->fresh()->status);
        $this->assertEquals(2, $item->fresh()->received_quantity);
        $this->assertDatabaseCount('assets', 2);
    }

    public function test_receipt_rejects_a_location_that_belongs_to_a_different_selected_unit(): void
    {
        [$request, $item] = $this->requestWithItem(quantity: 1);
        $payload = $this->physicalPayload($item, 1, ['SN-MISMATCH'], [
            0 => ['unit_id' => $this->unitB->id, 'location_id' => $this->locationA->id],
        ]);

        $this->actingAs($this->sarpras)
            ->post(route('requests.receive', $request), $payload)
            ->assertSessionHasErrors("placements.{$item->id}.0.location_id");
        $this->assertDatabaseCount('assets', 0);
    }

    public function test_receive_form_renders_the_remaining_count_and_per_unit_placement_controls(): void
    {
        [$request] = $this->requestWithItem(quantity: 2);

        $this->actingAs($this->sarpras)
            ->get(route('requests.receive.form', $request))
            ->assertOk()
            ->assertSee('Jumlah Diterima Tahap Ini')
            ->assertSee('Unit Penempatan')
            ->assertSee('Terapkan Lokasi Default ke Semua Unit')
            ->assertSee('id="receiveForm"', false)
            ->assertSee('SinadasAutoSaveDraft', false)
            ->assertSee('request-receive', false);
    }

    public function test_lab_computer_room_belongs_to_lab_unit_and_can_be_selected_for_receipt(): void
    {
        $laboratory = Unit::where('name', 'Laboratorium Komputer')->firstOrFail();
        $room = Location::where('name', 'Lab. Komputer')->firstOrFail();

        $this->assertSame('Laboratorium Komputer', $room->unit->name);
        $this->assertSame('Laboratorium', $room->unit->category);
        $this->assertNotSame('Teknik Informatika', $room->unit->name);

        [$request, $item] = $this->requestWithItem(quantity: 1);
        $payload = $this->physicalPayload($item, 1, ['SN-LAB-KOMPUTER'], [
            0 => [
                'unit_id' => $laboratory->id,
                'location_id' => $room->id,
                'location_detail' => 'Meja Praktikum',
            ],
        ]);

        $this->actingAs($this->sarpras)
            ->get(route('requests.receive.form', $request))
            ->assertOk()
            ->assertSee('Laboratorium Komputer')
            ->assertSee('Lab. Komputer');

        $this->actingAs($this->sarpras)
            ->post(route('requests.receive', $request), $payload)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('assets', [
            'serial_number' => 'SN-LAB-KOMPUTER',
            'unit_id' => $laboratory->id,
            'location_id' => $room->id,
        ]);
    }

    public function test_validation_errors_and_physical_dynamic_old_values_are_rendered_again(): void
    {
        [$request, $item] = $this->requestWithItem(quantity: 1);
        $payload = [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
            'brand' => [$item->id => 'ASUS Lama'],
            'prices' => [$item->id => 1250000],
            'category_data' => [$item->id => ['subkategori' => 'laptop', 'garansi_berakhir' => '2028-08-01']],
            'unit_names' => [$item->id => ['Unit Lama']],
            'serial_numbers' => [$item->id => ['SN-LAMA-01']],
            'conditions' => [$item->id => ['Rusak Ringan']],
            'unit_data' => [$item->id => [0 => ['processor' => 'Ryzen Lama']]],
            'placements' => [$item->id => [0 => ['unit_id' => $this->unitB->id, 'location_id' => $this->locationB->id, 'location_detail' => 'Rak Lama']]],
        ];

        $this->actingAs($this->sarpras)
            ->from(route('requests.receive.form', $request))
            ->post(route('requests.receive', $request), $payload)
            ->assertRedirect(route('requests.receive.form', $request))
            ->assertSessionHasErrors("images.{$item->id}.0");

        $this->get(route('requests.receive.form', $request))
            ->assertOk()
            ->assertSee('Penerimaan belum tersimpan. Periksa kesalahan berikut:')
            ->assertSee('value="laptop" selected', false)
            ->assertSee('value="2028-08-01"', false)
            ->assertSee('value="Unit Lama"', false)
            ->assertSee('value="SN-LAMA-01"', false)
            ->assertSee('value="Ryzen Lama"', false)
            ->assertSee('value="' . $this->unitB->id . '" selected', false)
            ->assertSee('value="' . $this->locationB->id . '" selected', false)
            ->assertSee('value="Rak Lama"', false);
    }

    public function test_validation_errors_and_non_physical_dynamic_old_values_are_rendered_again(): void
    {
        [$request, $item] = $this->requestWithItem('Non-Fisik', 'Tidak Habis Pakai', 1);
        $payload = [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
            'categories' => [$item->id => 'Software'],
            'vendors' => [$item->id => 'Vendor Lama'],
            'prices' => [$item->id => 1000000],
            'license_types' => [$item->id => 'Perpetual'],
            'billing_models' => [$item->id => 'Sekali Bayar'],
            'category_data' => [$item->id => ['product_name' => 'Produk Lama', 'publisher' => 'Penerbit Lama', 'license_model' => 'Per User']],
            'assigned_emails' => [$item->id => ['bukan-email']],
        ];

        $this->actingAs($this->sarpras)
            ->from(route('requests.receive.form', $request))
            ->post(route('requests.receive', $request), $payload)
            ->assertRedirect(route('requests.receive.form', $request))
            ->assertSessionHasErrors("assigned_emails.{$item->id}.0");

        $this->get(route('requests.receive.form', $request))
            ->assertOk()
            ->assertSee('Penerimaan belum tersimpan. Periksa kesalahan berikut:')
            ->assertSee('value="Software"', false)
            ->assertSee('data-old-values=', false)
            ->assertSee('Produk Lama', false)
            ->assertSee('Penerbit Lama', false)
            ->assertSee('value="Per User"', false)
            ->assertSee('value="bukan-email"', false);
    }

    public function test_receipt_proof_is_private_and_download_is_authorized(): void
    {
        [$request, $item] = $this->requestWithItem('Fisik', 'Habis Pakai', 2);
        $proof = UploadedFile::fake()->create('bast.pdf', 100, 'application/pdf');
        $this->actingAs($this->sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
            'receipt_proof_files' => [$item->id => $proof],
        ])->assertSessionHasNoErrors();

        $item->refresh();
        $this->assertNotNull($item->receipt_proof_file);
        Storage::disk('local')->assertExists($item->receipt_proof_file);
        Storage::disk('public')->assertMissing($item->receipt_proof_file);
        $this->actingAs($this->sarpras)->get(route('requests.receipt-proof.download', $item))->assertOk();
        $this->actingAs($this->mahasiswa)->get(route('requests.receipt-proof.download', $item))->assertForbidden();
    }

    public function test_partial_receipt_cannot_exceed_remaining_quantity_on_a_later_stage(): void
    {
        [$request, $item] = $this->requestWithItem('Fisik', 'Habis Pakai', 2);
        $first = $this->actingAs($this->sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
        ]);
        $first->assertSessionHasNoErrors();

        $this->actingAs($this->sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 2],
        ])->assertSessionHasErrors("received_quantities.{$item->id}")
            ->assertSessionMissing('draft_cleanup');

        $this->assertEquals(1, $item->fresh()->received_quantity);
        $this->assertDatabaseCount('light_receipt_logs', 1);
        $this->assertEquals('Diterima Sebagian', $request->fresh()->status);
    }

    public function test_non_physical_owner_and_assignment_are_saved_without_a_second_unit_column(): void
    {
        [$request, $item] = $this->requestWithItem('Non-Fisik', 'Tidak Habis Pakai', 1);
        $pic = User::factory()->create(['level' => 'Karyawan']);
        $response = $this->actingAs($this->sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
            'categories' => [$item->id => 'Software'],
            'vendors' => [$item->id => 'Vendor'],
            'prices' => [$item->id => 1000000],
            'license_types' => [$item->id => 'Perpetual'],
            'category_data' => [$item->id => ['product_name' => 'Software Uji', 'license_model' => 'Per Device']],
            'intangible_units' => [$item->id => $this->unitB->id],
            'penanggung_jawab_id' => $pic->id,
            'assigned_emails' => [$item->id => ['pemakai@example.test']],
        ]);
        $response->assertSessionHasNoErrors();

        $asset = IntangibleAsset::firstOrFail();
        $this->assertEquals($this->unitB->id, $asset->unit_id);
        $this->assertEquals($pic->id, $asset->pic_id);
        $this->assertSame('pemakai@example.test', $asset->assigned_user_email);
        $this->assertEquals($item->id, $asset->asset_request_item_id);
    }

    public function test_product_key_is_encrypted_in_its_column_and_removed_from_category_json(): void
    {
        [$request, $item] = $this->requestWithItem('Non-Fisik', 'Tidak Habis Pakai', 1);
        $key = 'PRIVATE-KEY-12345';
        $response = $this->actingAs($this->sarpras)->post(route('requests.receive', $request), [
            'purchase_date' => now()->format('Y-m-d'),
            'received_quantities' => [$item->id => 1],
            'categories' => [$item->id => 'Software'],
            'vendors' => [$item->id => 'Vendor'],
            'prices' => [$item->id => 1000000],
            'license_types' => [$item->id => 'Perpetual'],
            'category_data' => [$item->id => [
                'product_name' => 'Software Uji',
                'license_model' => 'Per Device',
                'product_key' => 'SHOULD-NOT-PERSIST-IN-JSON',
            ]],
            'product_keys' => [$item->id => [$key]],
        ]);
        $response->assertSessionHasNoErrors();

        $asset = IntangibleAsset::firstOrFail();
        $this->assertSame($key, $asset->product_key);
        $this->assertNotSame($key, $asset->getRawOriginal('product_key'));
        $this->assertArrayNotHasKey('product_key', $asset->category_data ?? []);
        $this->assertArrayNotHasKey('assigned_user_email', $asset->category_data ?? []);
        $this->assertDatabaseHas('intangible_assets', [
            'id' => $asset->id,
            'asset_request_item_id' => $item->id,
        ]);
    }

    public function test_non_receiving_role_cannot_open_receipt_form_or_download_proof(): void
    {
        [$request, $item] = $this->requestWithItem('Fisik', 'Habis Pakai', 1);
        $this->actingAs($this->mahasiswa)->get(route('requests.receive.form', $request))->assertForbidden();
        $item->receipt_proof_file = 'not-a-real-file.pdf';
        $item->save();
        $this->actingAs($this->mahasiswa)->get(route('requests.receipt-proof.download', $item))->assertForbidden();
    }
}
