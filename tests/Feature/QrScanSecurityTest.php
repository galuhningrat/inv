<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\QrCode;
use App\Models\Unit;
use App\Models\User;
use App\Support\QrScanToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class QrScanSecurityTest extends TestCase
{
    use DatabaseTransactions;

    private Unit $unitA;
    private Unit $unitB;
    private User $owner;
    private User $otherUnitUser;
    private Asset $assetA;
    private Asset $assetB;
    private QrCode $qrA;
    private QrCode $qrB;
    private string $tokenA;
    private string $tokenB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->unitA = Unit::create(['name' => 'QR Unit A', 'type' => 'Akademik', 'category' => 'Akademik', 'asset_id_code' => 'QA']);
        $this->unitB = Unit::create(['name' => 'QR Unit B', 'type' => 'Akademik', 'category' => 'Akademik', 'asset_id_code' => 'QB']);
        $this->owner = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitA->id]);
        $this->otherUnitUser = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitB->id]);

        $category = AssetCategory::firstOrCreate(['code' => 'QRT'], ['name' => 'QR Test', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'QRT'], ['name' => 'QR Test Type', 'asset_category_id' => $category->id]);
        $batchA = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => 'Laptop Scan A',
            'brand' => 'Brand A',
            'price' => 1000,
            'purchase_date' => now()->subYear(),
        ]);
        $batchB = AssetBatch::forceCreate([
            'asset_type_id' => $type->id,
            'name' => 'Laptop Scan B',
            'brand' => 'Brand B',
            'price' => 2000,
            'purchase_date' => now()->subYear(),
        ]);

        $this->assetA = Asset::forceCreate([
            'asset_batch_id' => $batchA->id,
            'asset_id' => 'QRT/2026/QA/0001',
            'unit_id' => $this->unitA->id,
            'serial_number' => 'QRT-SN-001',
            'location' => 'Ruang Unit A',
            'location_detail' => 'Rak A-1',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'LEGACY-QR-A',
        ]);
        $this->assetB = Asset::forceCreate([
            'asset_batch_id' => $batchB->id,
            'asset_id' => 'QRT/2026/QB/0001',
            'unit_id' => $this->unitB->id,
            'serial_number' => 'QRT-SN-002',
            'location' => 'Ruang Unit B',
            'location_detail' => 'Rak B-2',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'LEGACY-QR-B',
        ]);

        $this->tokenA = QrScanToken::issue();
        $this->tokenB = QrScanToken::issue();
        $this->qrA = QrCode::create([
            'asset_id' => $this->assetA->id,
            'code_content' => 'LEGACY-QR-A',
            'status' => 'Aktif',
        ]);
        $this->qrA->forceFill([
            'scan_token_hash' => QrScanToken::hash($this->tokenA),
            'scan_token_ciphertext' => Crypt::encryptString($this->tokenA),
        ])->save();
        $this->qrB = QrCode::create([
            'asset_id' => $this->assetB->id,
            'code_content' => 'LEGACY-QR-B',
            'status' => 'Aktif',
        ]);
        $this->qrB->forceFill([
            'scan_token_hash' => QrScanToken::hash($this->tokenB),
            'scan_token_ciphertext' => Crypt::encryptString($this->tokenB),
        ])->save();
    }

    public function test_01_active_valid_token_returns_the_matching_scan_asset_and_secure_headers(): void
    {
        $response = $this->actingAs($this->owner)->get(route('qrcodes.scan', $this->tokenA));

        $response->assertOk()->assertSee('Laptop Scan A')->assertSee('Rak A-1')
            ->assertDontSee($this->tokenA)->assertDontSee('QRT-SN-001')->assertDontSee('LEGACY-QR-A');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('Referrer-Policy', 'no-referrer');
    }

    public function test_02_invalid_token_gets_generic_not_found_without_asset_data(): void
    {
        $response = $this->actingAs($this->owner)->get(route('qrcodes.scan', QrScanToken::issue()));

        $response->assertNotFound()->assertSee('QR tidak tersedia atau Anda tidak memiliki akses.')->assertDontSee('Laptop Scan A');
    }

    public function test_03_inactive_qr_cannot_be_scanned(): void
    {
        $this->qrA->update(['status' => 'Nonaktif']);

        $this->actingAs($this->owner)->get(route('qrcodes.scan', $this->tokenA))
            ->assertNotFound()->assertDontSee('Laptop Scan A');
    }

    public function test_04_rotated_token_revokes_old_value_and_keeps_new_value_valid(): void
    {
        $old = $this->tokenA;
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']))
            ->post(route('qrcodes.regenerate-token', $this->qrA));

        $this->qrA->refresh();
        $new = Crypt::decryptString($this->qrA->scan_token_ciphertext);
        $this->assertNotSame($old, $new);
        $this->assertSame(QrScanToken::hash($new), $this->qrA->scan_token_hash);
        $this->actingAs($this->owner)->get(route('qrcodes.scan', $old))->assertNotFound();
        $this->get(route('qrcodes.scan', $new))->assertOk()->assertSee('Laptop Scan A');
    }

    public function test_05_scan_requires_authentication_and_redirect_has_security_headers(): void
    {
        $response = $this->get(route('qrcodes.scan', $this->tokenA));

        $response->assertRedirect(route('login'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('Referrer-Policy', 'no-referrer');
    }

    public function test_06_role_without_scan_ability_is_denied_generically(): void
    {
        $user = User::factory()->create(['level' => 'Administrasi', 'unit_id' => $this->unitA->id]);

        $this->actingAs($user)->get(route('qrcodes.scan', $this->tokenA))
            ->assertNotFound()->assertDontSee('Laptop Scan A');
    }

    public function test_07_same_unit_user_can_scan_asset_in_own_unit(): void
    {
        $this->actingAs($this->owner)->get(route('qrcodes.scan', $this->tokenA))
            ->assertOk()->assertSee('QRT/2026/QA/0001');
    }

    public function test_08_changing_to_another_units_token_does_not_cross_unit_boundary(): void
    {
        $this->actingAs($this->owner)->get(route('qrcodes.scan', $this->tokenB))
            ->assertNotFound()->assertDontSee('Laptop Scan B');
    }

    public function test_09_direct_delete_request_is_denied_for_role_without_qr_management_permission(): void
    {
        $this->actingAs($this->owner)->delete(route('qrcodes.destroy', $this->qrA))->assertForbidden();
        $this->assertDatabaseHas('qr_codes', ['id' => $this->qrA->id, 'status' => 'Aktif']);
    }

    public function test_10_direct_disable_request_is_denied_for_role_without_qr_management_permission(): void
    {
        $this->actingAs($this->owner)->post(route('qrcodes.toggle-status', $this->qrA))->assertForbidden();
        $this->assertDatabaseHas('qr_codes', ['id' => $this->qrA->id, 'status' => 'Aktif']);
    }

    public function test_11_scan_url_is_a_camera_openable_absolute_route_without_localhost_when_configured(): void
    {
        config(['app.url' => 'https://sinadas.example']);
        URL::forceRootUrl('https://sinadas.example');
        URL::forceScheme('https');

        $url = QrScanToken::url($this->qrA);

        $this->assertSame('https://sinadas.example/scan/' . $this->tokenA, $url);
        $this->assertStringNotContainsString('localhost', $url);
        $this->assertStringNotContainsString('127.0.0.1', $url);
    }

    public function test_12_print_and_pdf_paths_use_the_same_active_token_and_skip_inactive_codes(): void
    {
        $this->actingAs(User::factory()->create(['level' => 'Sarpras']));
        $url = QrScanToken::url($this->qrA);

        $this->get(route('qrcodes.print', $this->qrA))->assertOk();
        $this->get(route('qrcodes.pdf', $this->qrA))->assertOk();
        $this->get(route('qrcodes.export-pdf'))->assertOk();
        $this->get(route('qrcodes.print-batch', ['batch_id' => $this->assetA->asset_batch_id]))->assertOk();
        $this->get(route('qrcodes.pdf-batch', ['batch_id' => $this->assetA->asset_batch_id]))->assertOk();
        $showResponse = $this->get(route('qrcodes.show', $this->qrA))->assertOk();
        $this->assertStringContainsString(str_replace('/', '\\/', $url), $showResponse->getContent());

        $this->qrA->update(['status' => 'Nonaktif']);
        $this->get(route('qrcodes.print', $this->qrA))->assertNotFound();
    }

    public function test_13_legacy_public_detail_bypass_is_closed(): void
    {
        $this->get('/detail?qrcode=LEGACY-QR-A')->assertNotFound();
    }

    public function test_14_soft_deleted_asset_cannot_be_resolved_by_an_active_qr(): void
    {
        $this->assetA->delete();

        $this->actingAs($this->owner)->get(route('qrcodes.scan', $this->tokenA))
            ->assertNotFound()->assertDontSee('Laptop Scan A');
    }

    public function test_15_scan_route_rate_limits_repeated_requests(): void
    {
        $this->actingAs($this->owner);
        for ($i = 0; $i < 30; $i++) {
            $this->get(route('qrcodes.scan', $this->tokenA))->assertOk();
        }

        $limited = $this->get(route('qrcodes.scan', $this->tokenA))->assertTooManyRequests();
        $this->assertStringContainsString('no-store', (string) $limited->headers->get('Cache-Control'));
    }

    public function test_16_authenticated_browser_session_still_obeys_role_and_unit_scope(): void
    {
        $this->actingAs($this->otherUnitUser)->withSession(['browser' => 'second'])
            ->get(route('qrcodes.scan', $this->tokenA))
            ->assertNotFound()->assertDontSee('Laptop Scan A');
    }

    public function test_17_all_approved_cross_unit_roles_can_scan_assets_across_units(): void
    {
        foreach (['Admin', 'Sarpras', 'Rektor', 'PJ Pengadaan', 'Keuangan'] as $role) {
            $user = User::factory()->create(['level' => $role]);
            $this->actingAs($user)->get(route('qrcodes.scan', $this->tokenB))
                ->assertOk()->assertSee('Laptop Scan B');
        }
    }

    public function test_18_scan_token_is_32_byte_url_safe_base64_without_padding(): void
    {
        $token = QrScanToken::issue();

        $this->assertSame(43, strlen($token));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9_-]{43}$/', $token);
        $this->assertSame(32, strlen(base64_decode(strtr($token, '-_', '+/') . '=', true)));
    }
}
