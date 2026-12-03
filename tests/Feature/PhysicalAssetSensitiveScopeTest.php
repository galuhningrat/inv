<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhysicalAssetSensitiveScopeTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unitOwn;
    private Unit $unitOther;
    private Asset $asset;
    private Asset $standardAsset;
    private User $studentOwn;
    private User $studentOther;
    private User $sarpras;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $this->unitOwn = Unit::create(['name' => 'Unit Audit A', 'type' => 'Lab', 'category' => 'Laboratorium', 'asset_id_code' => 'UA']);
        $this->unitOther = Unit::create(['name' => 'Unit Audit B', 'type' => 'Lab', 'category' => 'Laboratorium', 'asset_id_code' => 'UB']);
        $this->studentOwn = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitOwn->id]);
        $this->studentOther = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitOther->id]);
        $this->sarpras = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitOwn->id]);

        $category = AssetCategory::firstOrCreate(['code' => 'BLD'], ['name' => 'Bangunan', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'TNH'], ['name' => 'Tanah', 'asset_category_id' => $category->id]);
        if (! $type->asset_category_id) {
            $type->update(['asset_category_id' => $category->id]);
        }

        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => 'Aset Audit Sensitif',
            'price' => 987654321,
            'purchase_date' => now()->subYear(),
            'category_data' => [
                'subkategori' => 'HM',
                'luas_m2' => 800,
                'no_sertifikat' => 'SERTIFIKAT-RAHASIA-8891',
                'file_sertifikat' => 'legal-documents/batch/sertifikat-rahasia.pdf',
            ],
        ]);
        Storage::disk('public')->put('legal-documents/batch/sertifikat-rahasia.pdf', 'private document');
        $this->asset = Asset::forceCreate([
            'asset_id' => 'BLD/2026/UA/0001',
            'asset_batch_id' => $batch->id,
            'serial_number' => 'SERIAL-TANAH-123',
            'unit_id' => $this->unitOther->id,
            'location' => 'Lokasi internal',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'QR-AUDIT-SECRET',
        ]);

        $computerType = AssetType::firstOrCreate(['code' => 'KOM'], ['name' => 'Komputer', 'asset_category_id' => $category->id]);
        if (! $computerType->asset_category_id) {
            $computerType->update(['asset_category_id' => $category->id]);
        }
        $computerBatch = AssetBatch::forceCreate([
            'asset_type_id' => $computerType->id,
            'name' => 'Laptop Audit Sensitif',
            'price' => 987654321,
            'purchase_date' => now()->subYear(),
            'category_data' => ['subkategori' => 'laptop'],
        ]);
        $this->standardAsset = Asset::forceCreate([
            'asset_id' => 'BLD/2026/UA/0002',
            'asset_batch_id' => $computerBatch->id,
            'serial_number' => 'SERIAL-RAHASIA-123',
            'unit_id' => $this->unitOther->id,
            'location' => 'Lab internal',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'QR-AUDIT-SECRET-2',
        ]);
    }

    public function test_cross_unit_detail_masks_price_serial_and_internal_documents(): void
    {
        $response = $this->actingAs($this->studentOwn)->get(route('assets-inv.show', $this->standardAsset));

        $response->assertOk()
            ->assertSee('Terbatas')
            ->assertDontSee('987654321')
            ->assertDontSee('SERIAL-RAHASIA-123')
            ->assertDontSee('SERTIFIKAT-RAHASIA-8891')
            ->assertDontSee('sertifikat-rahasia.pdf');
    }

    public function test_same_unit_and_sarpras_can_view_sensitive_asset_data(): void
    {
        $sameUnit = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitOther->id]);

        $this->actingAs($sameUnit)->get(route('assets-inv.show', $this->standardAsset))
            ->assertOk()
            ->assertSee('SERIAL-RAHASIA-123')
            ->assertSee('987.654.321');

        $this->actingAs($this->sarpras)->get(route('assets-inv.show', $this->standardAsset))
            ->assertOk()
            ->assertSee('SERIAL-RAHASIA-123')
            ->assertSee('987.654.321');
    }

    public function test_cross_unit_user_cannot_download_internal_attachment_but_owner_can(): void
    {
        $url = route('assets-inv.document.download', [$this->asset, 'batch', 'file_sertifikat']);
        $this->actingAs($this->studentOwn)->get($url)->assertForbidden();

        $sameUnit = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitOther->id]);
        $this->actingAs($sameUnit)->get($url)->assertOk();
    }

    public function test_dashboard_api_does_not_reveal_other_units_asset_value(): void
    {
        $this->actingAs($this->studentOwn)->get(route('api.stats'))
            ->assertOk()
            ->assertJsonPath('total_asset_value', 0);

        $response = $this->actingAs($this->sarpras)->get(route('api.stats'));
        $response->assertOk();
        $this->assertGreaterThan(0, $response->json('total_asset_value'));
    }
}
