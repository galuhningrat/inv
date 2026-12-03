<?php

namespace Tests\Feature;

use App\Models\AssetCategory;
use App\Models\AssetType;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CategorySchemaConsistencyTest extends TestCase
{
    use DatabaseTransactions;

    // 🔥 HELPER: Memastikan MSN dan KSC selalu ada di database testing
    protected function setUp(): void
    {
        parent::setUp();

        $mes = AssetCategory::where('code', 'MES')->first();
        if ($mes) {
            AssetType::firstOrCreate(
                ['code' => 'MSN'],
                ['name' => 'Mesin', 'asset_category_id' => $mes->id]
            );
        }

        $ksc = AssetCategory::where('code', 'KSC')->first();
        if ($ksc) {
            AssetType::firstOrCreate(
                ['code' => 'KSC'],
                ['name' => 'Komponen Umum', 'asset_category_id' => $ksc->id]
            );
        }
    }

    // ============================================================
    // GROUP 1 — Fillable & mass assignment
    // ============================================================

    public function test_asset_type_fillable_includes_asset_category_id(): void
    {
        $this->assertContains('asset_category_id', (new AssetType)->getFillable());
    }

    public function test_asset_type_create_persists_asset_category_id(): void
    {
        $cat = AssetCategory::where('code', 'SPB')->firstOrFail();

        $type = AssetType::create([
            'code' => 'TST',
            'name' => 'Test Type',
            'asset_category_id' => $cat->id,
        ]);

        $this->assertEquals(
            $cat->id,
            $type->fresh()->asset_category_id,
            'asset_category_id harus tersimpan via mass-assignment'
        );
    }

    // ============================================================
    // GROUP 2 — Setiap kategori punya minimal satu type
    // ============================================================

    public function test_every_category_has_at_least_one_type(): void
    {
        foreach (AssetCategory::all() as $cat) {
            $this->assertGreaterThan(
                0,
                $cat->types()->count(),
                "Kategori {$cat->code} tidak punya subkategori"
            );
        }
    }

    // ============================================================
    // GROUP 3 — Setiap type punya schema non-fallback
    // ============================================================

    public function test_every_asset_type_has_non_fallback_schema(): void
    {
        foreach (AssetType::all() as $type) {
            $schema = AssetType::getSchema($type->code);
            $this->assertGreaterThan(
                1,
                count($schema),
                "Schema {$type->code} masih fallback (kosong). Lengkapi getSchema('{$type->code}')."
            );
        }
    }

    // ============================================================
    // GROUP 4 — Fix ATK/APK swap
    // ============================================================

    public function test_atk_schema_is_not_perkakas(): void
    {
        $schema = AssetType::getSchema('ATK');
        $this->assertArrayNotHasKey('daya_listrik', $schema, 'ATK tidak boleh punya daya_listrik');
        $this->assertArrayHasKey('satuan_kemasan', $schema);
        $this->assertArrayHasKey('sifat_barang', $schema);
    }

    public function test_apk_schema_has_perkakas_subkategori(): void
    {
        $schema = AssetType::getSchema('APK');
        $this->assertArrayHasKey('subkategori', $schema);
        $this->assertArrayHasKey('listrik', $schema['subkategori']['options']);
        $this->assertArrayHasKey('modul', $schema['subkategori']['options']);
        $this->assertArrayNotHasKey(
            'komponen',
            $schema['subkategori']['options'],
            'komponen konsumsi sudah dipindah ke KSC'
        );
    }

    // ============================================================
    // GROUP 5 — ARS/KPB separation
    // ============================================================

    public function test_ars_schema_does_not_have_pustaka(): void
    {
        $schema = AssetType::getSchema('ARS');
        // subkategori dihapus total dari ARS
        $this->assertArrayNotHasKey('subkategori', $schema);
        $this->assertArrayHasKey('nama_arsip', $schema);
        $this->assertArrayHasKey('tingkat_akses', $schema);
    }

    public function test_kpb_schema_exists(): void
    {
        $schema = AssetType::getSchema('KPB');
        $this->assertArrayHasKey('judul', $schema);
        $this->assertArrayHasKey('penulis', $schema);
        $this->assertArrayHasKey('nomor_aksesion', $schema);
    }

    // ============================================================
    // GROUP 6 — MSN & KSC
    // ============================================================

    public function test_msn_type_exists_and_has_schema(): void
    {
        $this->assertDatabaseHas('asset_types', ['code' => 'MSN']);
        $schema = AssetType::getSchema('MSN');
        $this->assertArrayHasKey('subkategori', $schema);
        $this->assertArrayHasKey('sumber_energi', $schema);
    }

    public function test_ksc_type_exists_and_has_schema(): void
    {
        $this->assertDatabaseHas('asset_types', ['code' => 'KSC']);
        $schema = AssetType::getSchema('KSC');
        $this->assertArrayHasKey('subkategori', $schema);
        $this->assertArrayHasKey('stok', $schema);
    }

    // ============================================================
    // GROUP 7 — MES & KSC tidak dead-end
    // ============================================================

    public function test_mes_category_has_msn_type(): void
    {
        $mes = AssetCategory::where('code', 'MES')->firstOrFail();
        $this->assertGreaterThan(0, $mes->types()->count());
        $this->assertEquals('MSN', $mes->types()->first()->code);
    }

    public function test_ksc_category_has_ksc_type(): void
    {
        $ksc = AssetCategory::where('code', 'KSC')->firstOrFail();
        $this->assertGreaterThan(0, $ksc->types()->count());
        $this->assertEquals('KSC', $ksc->types()->first()->code);
    }
}
