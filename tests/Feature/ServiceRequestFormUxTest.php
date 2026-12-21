<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetRequest;
use App\Models\AssetType;
use App\Models\ServiceRequestItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ServiceRequestFormUxTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unit;
    private User $requester;

    protected function setUp(): void
    {
        parent::setUp();
        $suffix = strtoupper(substr(uniqid(), -6));
        $this->unit = Unit::create([
            'name' => 'Service UX '.$suffix,
            'category' => 'Laboratorium',
            'asset_id_code' => 'S'.$suffix,
        ]);
        $this->requester = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unit->id]);
    }

    public function test_each_service_category_form_renders_context_and_common_controls(): void
    {
        foreach (ServiceRequestItem::CATEGORIES as $category => $label) {
            $response = $this->actingAs($this->requester)->get(route('requests.create-service', $category));
            $response->assertOk()
                ->assertSee($label)
                ->assertSee('Unit Tujuan Layanan')
                ->assertSee('Estimasi Subtotal')
                ->assertSee('data-add-service-item', false)
                ->assertSee('data-service-price', false)
                ->assertSee('SERVICE_UI_CONFIG', false)
                ->assertSee('updateRentalDuration', false)
                ->assertSee('data-remove-service-item', false);
        }
    }

    public function test_all_service_categories_store_schema_data_and_server_computed_subtotals(): void
    {
        $category = AssetCategory::firstOrCreate(['code' => 'SUX'], ['name' => 'Service UX', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'SUX'], ['name' => 'Service UX Asset', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => 'Test Computer',
            'brand' => 'Test',
            'price' => 1000000,
            'purchase_date' => now()->subYear()->toDateString(),
        ]);
        $asset = Asset::forceCreate([
            'asset_id' => 'SUX/'.uniqid(),
            'asset_batch_id' => $batch->id,
            'serial_number' => 'SUX-SN-'.uniqid(),
            'unit_id' => $this->unit->id,
            'location' => 'Lab UX',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'SUX-QR-'.uniqid(),
        ]);

        $categoryData = [
            'pemeliharaan' => [
                'asset_id' => $asset->id, 'maintenance_type' => 'Preventif', 'location' => 'Lab UX',
                'damage_description' => 'Kalibrasi berkala', 'start_date' => '2027-01-10', 'end_date' => '2027-01-11', 'notes' => 'Jam kerja',
            ],
            'instalasi' => ['location' => 'Gedung A', 'target_date' => '2027-01-12', 'installation_scope' => 'Jaringan LAN'],
            'pelatihan' => [
                'participant_count' => 12, 'certification_target' => 'MTCNA', 'schedule_start' => '2027-01-15',
                'schedule_end' => '2027-01-16', 'venue' => 'Aula',
            ],
            'sewa' => [
                'start_date' => '2027-02-01', 'end_date' => '2027-02-05', 'duration' => 99,
                'duration_unit' => 'Hari', 'rental_purpose' => 'Kegiatan kampus',
            ],
            'konsultasi' => ['topic' => 'Audit jaringan', 'duration_days' => 3, 'output_target' => 'Laporan audit'],
        ];

        foreach ($categoryData as $serviceCategory => $serviceData) {
            $serviceData['other_category_field'] = 'must be dropped';
            $payload = ['items' => [[
                'item_name' => 'Layanan '.$serviceCategory,
                'specification' => 'Spesifikasi uji',
                'quantity' => 2,
                'unit' => 'Paket',
                'estimated_price_per_unit' => 125000,
                'unit_id' => $this->unit->id,
                'priority' => 'Normal',
                'reason' => 'Dibutuhkan oleh unit.',
                'service_data' => $serviceData,
            ]]];

            $response = $this->actingAs($this->requester)->post(route('requests.store-service', $serviceCategory), $payload);
            $response->assertRedirect(route('requests.index'));

            $request = AssetRequest::query()->where('service_category', $serviceCategory)->latest('id')->firstOrFail();
            $item = $request->serviceItems()->firstOrFail();
            $expectedServiceData = $serviceData;
            unset($expectedServiceData['other_category_field']);
            if ($serviceCategory === 'sewa') $expectedServiceData['duration'] = 5;
            $this->assertSame($expectedServiceData, $item->service_data);
            $this->assertEquals(250000, $item->subtotal);
            $this->assertEquals(250000, $request->total_estimated_price);
        }
    }

    public function test_date_ranges_and_rental_duration_unit_are_validated(): void
    {
        $invalidCases = [
            ['pemeliharaan', ['asset_id' => 1, 'maintenance_type' => 'Preventif', 'location' => 'Lab', 'start_date' => '2027-01-12', 'end_date' => '2027-01-11']],
            ['pelatihan', ['participant_count' => 2, 'certification_target' => 'MTCNA', 'schedule_start' => '2027-01-12', 'schedule_end' => '2027-01-11']],
            ['sewa', ['start_date' => '2027-01-12', 'end_date' => '2027-01-11', 'duration' => 1, 'duration_unit' => 'Hari']],
            ['sewa', ['start_date' => '2027-01-10', 'end_date' => '2027-01-11', 'duration' => 1, 'duration_unit' => 'Dekade']],
        ];

        foreach ($invalidCases as [$category, $serviceData]) {
            $payload = ['items' => [[
                'item_name' => 'Validasi '.$category, 'quantity' => 1, 'unit' => 'Paket', 'unit_id' => $this->unit->id,
                'priority' => 'Normal', 'reason' => 'Pengujian validasi', 'service_data' => $serviceData,
            ]]];
            $response = $this->actingAs($this->requester)->from(route('requests.create-service', $category))
                ->post(route('requests.store-service', $category), $payload);
            $response->assertRedirect(route('requests.create-service', $category))->assertSessionHasErrors();
        }
    }

    public function test_users_without_create_ability_are_denied_and_nonprivileged_unit_is_locked(): void
    {
        $unauthorized = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unit->id]);
        $this->actingAs($unauthorized)->get(route('requests.create-service', 'instalasi'))->assertForbidden();

        $otherUnit = Unit::create(['name' => 'Other Service Unit '.uniqid(), 'category' => 'Laboratorium', 'asset_id_code' => 'O'.substr(strtoupper(uniqid()), -6)]);
        $payload = ['items' => [[
            'item_name' => 'Instalasi', 'quantity' => 1, 'unit' => 'Paket', 'unit_id' => $otherUnit->id,
            'priority' => 'Normal', 'reason' => 'Pengujian scoping',
            'service_data' => ['location' => 'Lab', 'target_date' => '2027-01-12'],
        ]]];

        $this->actingAs($this->requester)
            ->from(route('requests.create-service', 'instalasi'))
            ->post(route('requests.store-service', 'instalasi'), $payload)
            ->assertRedirect(route('requests.create-service', 'instalasi'))
            ->assertSessionHasErrors('items.0.unit_id');
    }

    public function test_unknown_category_and_invalid_common_quantity_or_price_are_rejected(): void
    {
        $this->actingAs($this->requester)
            ->get(route('requests.create-service', 'unknown-category'))
            ->assertNotFound();

        $payload = ['items' => [[
            'item_name' => 'Instalasi', 'quantity' => 0, 'unit' => 'Paket', 'estimated_price_per_unit' => -1,
            'unit_id' => $this->unit->id, 'priority' => 'Normal', 'reason' => 'Validasi nilai umum',
            'service_data' => ['location' => 'Lab', 'target_date' => '2027-01-12'],
        ]]];

        $this->actingAs($this->requester)
            ->from(route('requests.create-service', 'instalasi'))
            ->post(route('requests.store-service', 'instalasi'), $payload)
            ->assertRedirect(route('requests.create-service', 'instalasi'))
            ->assertSessionHasErrors(['items.0.quantity', 'items.0.estimated_price_per_unit']);
    }
}
