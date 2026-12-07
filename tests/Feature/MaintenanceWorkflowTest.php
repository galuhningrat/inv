<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Maintenance;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaintenanceWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    protected User $sarpras;
    protected User $kalabTI;
    protected User $kalabTE;
    protected User $teknisi;
    protected User $mahasiswa;
    protected User $mahasiswaLain;
    protected User $karyawan;
    protected Unit $unitTI;
    protected Unit $unitTE;
    protected Asset $assetTI;
    protected Asset $assetTE;

    protected function setUp(): void
    {
        parent::setUp();

        // ============ Units ============
        $this->unitTI = Unit::create([
            'name' => 'Laboratorium Komputer',
            'type' => 'Lab',
            'category' => 'Laboratorium',
            'asset_id_code' => 'UM',
        ]);
        $this->unitTE = Unit::create([
            'name' => 'Laboratorium Elektro',
            'type' => 'Lab',
            'category' => 'Laboratorium',
            'asset_id_code' => 'UM',
        ]);

        // ============ Users ============
        $this->sarpras       = User::factory()->create(['level' => 'Sarpras', 'unit_id' => $this->unitTI->id]);
        $this->kalabTI       = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitTI->id]);
        $this->kalabTE       = User::factory()->create(['level' => 'Kalab', 'unit_id' => $this->unitTE->id]);
        $this->teknisi       = User::factory()->create(['level' => 'Tim Pemeliharaan', 'unit_id' => $this->unitTI->id]);
        $this->mahasiswa     = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitTI->id]);
        $this->mahasiswaLain = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitTI->id]);
        $this->karyawan      = User::factory()->create(['level' => 'Karyawan', 'unit_id' => $this->unitTI->id]);

        // ============ Asset Category + Type ============
        $category = AssetCategory::firstOrCreate(
            ['code' => 'EQU'],
            ['name' => 'Equipment', 'is_active' => true]
        );
        $assetType = AssetType::firstOrCreate(
            ['code' => 'KOM'],
            ['name' => 'Komputer', 'asset_category_id' => $category->id]
        );
        // Pastikan category selalu set (kalau firstOrCreate menemukan type lama tanpa category)
        if (!$assetType->asset_category_id) {
            $assetType->update(['asset_category_id' => $category->id]);
        }

        // ============ Assets ============
        $batchTI = AssetBatch::forceCreate([
            'asset_type_id' => $assetType->id,
            'name' => 'Laptop TI Test',
            'brand' => 'Asus',
            'price' => 10000000,
            'purchase_date' => now()->subYear(),
        ]);
        $this->assetTI = Asset::forceCreate([
            'asset_id' => 'EQU/2026/UM/0001',
            'asset_batch_id' => $batchTI->id,
            'serial_number' => 'SN-TI-001',
            'unit_id' => $this->unitTI->id,
            'location' => 'Lab TI',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'QR-TI-001',
        ]);

        $batchTE = AssetBatch::forceCreate([
            'asset_type_id' => $assetType->id,
            'name' => 'Laptop TE Test',
            'brand' => 'Lenovo',
            'price' => 10000000,
            'purchase_date' => now()->subYear(),
        ]);
        $this->assetTE = Asset::forceCreate([
            'asset_id' => 'EQU/2026/UM/0002',
            'asset_batch_id' => $batchTE->id,
            'serial_number' => 'SN-TE-001',
            'unit_id' => $this->unitTE->id,
            'location' => 'Lab TE',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'QR-TE-001',
        ]);
    }

    /**
     * Helper: buat tiket maintenance via HTTP POST (jalur riil, bukan forceCreate).
     */
    private function createTicket(User $reporter, Asset $asset, array $override = []): Maintenance
    {
        $response = $this->actingAs($reporter)->post(route('maintenances.store'), array_merge([
            'asset_id' => $asset->id,
            'type' => 'Kuratif',
            'maintenance_date' => now()->format('Y-m-d'),
            'description' => 'Laptop tidak bisa menyala',
            'technician' => $reporter->name,
        ], $override));

        $response->assertSessionHasNoErrors();
        return Maintenance::latest('id')->first();
    }

    // ============================================================
    //  GROUP 1 — Pembuatan Tiket
    // ============================================================

    public function test_new_ticket_defaults_to_menunggu_verifikasi(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        $this->assertEquals('Menunggu Verifikasi', $ticket->status);
        $this->assertEquals(0, (int) $ticket->cost);
        $this->assertNull($ticket->verified_at);
        $this->assertNull($ticket->verified_by);
        $this->assertEquals($this->mahasiswa->id, $ticket->recorded_by);

        // Aset BELUM berubah status
        $this->assertEquals('Tersedia', $this->assetTI->fresh()->status);
    }

    // ============================================================
    //  GROUP 2 — Verifikasi (Happy Path + RBAC)
    // ============================================================

    public function test_kalab_can_verify_ticket_in_own_unit(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        $response = $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'Kerusakan valid, silakan proses']
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('maintenances.show', $ticket));

        $ticket->refresh();
        $this->assertEquals('Diterima', $ticket->status);
        $this->assertEquals($this->kalabTI->id, $ticket->verified_by);
        $this->assertNotNull($ticket->verified_at);
        $this->assertEquals('Kerusakan valid, silakan proses', $ticket->verification_notes);

        // Asset sekarang berstatus Maintenance
        $this->assertEquals('Maintenance', $this->assetTI->fresh()->status);
    }

    public function test_sarpras_can_verify_any_ticket(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        $response = $this->actingAs($this->sarpras)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'OK']
        );

        $response->assertSessionHasNoErrors();
        $this->assertEquals('Diterima', $ticket->fresh()->status);
    }

    // ============================================================
    //  GROUP 3 — Unit-Scope & Denial
    // ============================================================

    public function test_kalab_cannot_verify_ticket_in_other_unit(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        // Kalab TE mencoba verify tiket aset TI
        $response = $this->actingAs($this->kalabTE)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'Coba verify']
        );

        $response->assertStatus(403);
        $this->assertEquals('Menunggu Verifikasi', $ticket->fresh()->status);
        $this->assertNull($ticket->fresh()->verified_by);
    }

    public function test_mahasiswa_cannot_verify(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        $response = $this->actingAs($this->mahasiswa)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'Coba']
        );

        $response->assertStatus(403);
        $this->assertEquals('Menunggu Verifikasi', $ticket->fresh()->status);
    }

    public function test_cannot_verify_already_verified_ticket(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        // Verifikasi pertama
        $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'OK']
        );

        // Coba verifikasi ulang — harus ditolak
        $response = $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'Verifikasi ulang']
        );

        $response->assertStatus(403);
        $this->assertEquals('Diterima', $ticket->fresh()->status);
        // verification_notes tidak berubah
        $this->assertEquals('OK', $ticket->fresh()->verification_notes);
    }

    // ============================================================
    //  GROUP 4 — Update Status oleh Teknisi
    // ============================================================

    public function test_teknisi_cannot_update_before_verification(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        $response = $this->actingAs($this->teknisi)->put(
            route('maintenances.update', $ticket),
            [
                'status' => 'Dalam Proses',
                'cost' => 500000,
                'technician' => 'Teknisi A',
            ]
        );

        $response->assertStatus(403);
        $this->assertEquals('Menunggu Verifikasi', $ticket->fresh()->status);
        $this->assertEquals(0, (int) $ticket->fresh()->cost);
    }

    public function test_teknisi_can_update_after_verification(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        // Verifikasi dulu
        $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'OK']
        );

        // Teknisi update progres
        $response = $this->actingAs($this->teknisi)->put(
            route('maintenances.update', $ticket),
            [
                'status' => 'Dalam Proses',
                'technician' => 'Teknisi A',
                'description' => 'Sedang diganti motherboard',
                'cost_items' => [['category' => 'Komponen', 'description' => 'Motherboard', 'quantity' => 1, 'unit_price' => 500000]],
            ]
        );

        $response->assertSessionHasNoErrors();
        $ticket->refresh();
        $this->assertEquals('Dalam Proses', $ticket->status);
        $this->assertEquals(500000, (int) $ticket->cost);
        $this->assertEquals('Teknisi A', $ticket->technician);
    }

    // ============================================================
    //  GROUP 5 — Siklus Penutupan (Asset Return)
    // ============================================================

    public function test_completing_maintenance_returns_asset_to_available(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);

        // Verifikasi → asset berubah ke Maintenance
        $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket),
            ['verification_notes' => 'OK']
        );
        $this->assertEquals('Maintenance', $this->assetTI->fresh()->status);

        // Tiket harus melewati proses pengerjaan sebelum diselesaikan.
        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), ['status' => 'Dalam Proses'])
            ->assertSessionHasNoErrors();
        $response = $this->actingAs($this->teknisi)->put(
            route('maintenances.update', $ticket),
            [
                'status' => 'Selesai',
                'completion_condition' => 'Baik',
                'completion_notes' => 'Pengujian fungsi selesai.',
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertEquals('Selesai', $ticket->fresh()->status);

        // Asset kembali ke Tersedia + kondisi Baik
        $this->assertEquals('Tersedia', $this->assetTI->fresh()->status);
        $this->assertEquals('Baik', $this->assetTI->fresh()->condition);
        $this->actingAs($this->teknisi)->get(route('maintenances.pdf', [$ticket, 'record']))
            ->assertDownload('record-pemeliharaan-'.$ticket->maintenance_id.'.pdf');
    }

    // ============================================================
    //  GROUP 6 — Filter & Statistik Index
    // ============================================================

    public function test_index_filters_by_status(): void
    {
        $ticket1 = $this->createTicket($this->mahasiswa, $this->assetTI);
        $ticket2 = $this->createTicket($this->mahasiswa, $this->assetTI);

        // Verifikasi tiket 1
        $this->actingAs($this->kalabTI)->post(
            route('maintenances.verify', $ticket1),
            ['verification_notes' => 'OK']
        );

        $response = $this->actingAs($this->sarpras)
            ->get(route('maintenances.index', ['status' => 'Menunggu Verifikasi']));

        $response->assertStatus(200);
        $response->assertSee($ticket2->maintenance_id);
        $response->assertDontSee($ticket1->maintenance_id);
    }

    public function test_index_shows_status_cards(): void
    {
        $this->createTicket($this->mahasiswa, $this->assetTI);

        $response = $this->actingAs($this->sarpras)->get(route('maintenances.index'));

        $response->assertStatus(200);
        $response->assertSee('Menunggu Verifikasi');
        $response->assertSee('Dalam Proses');
        $response->assertSee('Selesai');
    }

    // ============================================================
    //  GROUP 7 — Data Isolation
    // ============================================================

    public function test_mahasiswa_only_sees_own_tickets(): void
    {
        $ticket1 = $this->createTicket($this->mahasiswa, $this->assetTI);
        $ticket2 = $this->createTicket($this->mahasiswaLain, $this->assetTI);

        $response = $this->actingAs($this->mahasiswa)->get(route('maintenances.index'));

        $response->assertStatus(200);
        $response->assertSee($ticket1->maintenance_id);
        $response->assertDontSee($ticket2->maintenance_id);
        $this->actingAs($this->mahasiswa)->get(route('maintenances.show', $ticket2))->assertForbidden();
        $this->actingAs($this->mahasiswa)->get(route('maintenances.show', $ticket1))->assertOk();
    }

    public function test_karyawan_only_sees_and_opens_own_tickets(): void
    {
        $own = $this->createTicket($this->karyawan, $this->assetTI);
        $other = $this->createTicket($this->mahasiswa, $this->assetTI);

        $this->actingAs($this->karyawan)->get(route('maintenances.index'))
            ->assertOk()
            ->assertSee($own->maintenance_id)
            ->assertDontSee($other->maintenance_id);
        $this->actingAs($this->karyawan)->get(route('maintenances.show', $own))->assertOk();
        $this->actingAs($this->karyawan)->get(route('maintenances.show', $other))->assertForbidden();
    }

    public function test_kalab_sees_and_opens_only_tickets_for_own_unit_assets(): void
    {
        $ownUnit = $this->createTicket($this->mahasiswaLain, $this->assetTI);
        $otherUnitReporter = User::factory()->create(['level' => 'Mahasiswa', 'unit_id' => $this->unitTE->id]);
        $otherUnit = $this->createTicket($otherUnitReporter, $this->assetTE);

        $this->actingAs($this->kalabTI)->get(route('maintenances.index'))
            ->assertOk()
            ->assertSee($ownUnit->maintenance_id)
            ->assertDontSee($otherUnit->maintenance_id);
        $this->actingAs($this->kalabTI)->get(route('maintenances.show', $ownUnit))->assertOk();
        $this->actingAs($this->kalabTI)->get(route('maintenances.show', $otherUnit))->assertForbidden();
    }

    public function test_reporter_is_scoped_to_own_unit_and_admin_can_report_cross_unit(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('maintenances.store'), [
            'asset_id' => $this->assetTE->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(),
            'description' => 'Lintas unit',
        ])->assertForbidden();

        $admin = User::factory()->create(['level' => 'Admin']);
        $this->actingAs($admin)->post(route('maintenances.store'), [
            'asset_id' => $this->assetTE->id, 'type' => 'Kuratif', 'maintenance_date' => now()->toDateString(),
            'description' => 'Laporan oleh admin',
        ])->assertRedirect();
        $this->assertDatabaseHas('maintenances', ['asset_id' => $this->assetTE->id, 'recorded_by' => $admin->id]);
    }

    public function test_borrowed_asset_is_never_overwritten_when_routine_ticket_is_verified(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);
        $this->assetTI->update(['status' => 'Dipinjam']);

        $this->actingAs($this->kalabTI)->post(route('maintenances.verify', $ticket), ['decision' => 'Diterima'])
            ->assertSessionHasErrors('status');
        $this->assertSame('Menunggu Verifikasi', $ticket->fresh()->status);
        $this->assertSame('Dipinjam', $this->assetTI->fresh()->status);
    }

    public function test_routine_ticket_can_be_rejected_without_changing_asset_state(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);
        $this->actingAs($this->kalabTI)->post(route('maintenances.verify', $ticket), [
            'decision' => 'Ditolak', 'verification_notes' => 'Tidak cukup informasi.',
        ])->assertRedirect();
        $this->assertSame('Ditolak', $ticket->fresh()->status);
        $this->assertSame('Tersedia', $this->assetTI->fresh()->status);
    }

    public function test_emergency_workflow_scopes_confirmation_records_durations_costs_and_rector_decision(): void
    {
        $ticket = $this->createEmergency($this->mahasiswa, $this->assetTI);
        $this->assertSame('Menunggu Konfirmasi Unit', $ticket->status);

        $this->actingAs($this->kalabTE)->post(route('maintenances.confirm-emergency', $ticket), ['secure_area' => 1])
            ->assertForbidden();
        $this->actingAs($this->kalabTI)->post(route('maintenances.confirm-emergency', $ticket), ['secure_area' => 1, 'notes' => 'Area aman'])
            ->assertRedirect();
        $this->actingAs($this->sarpras)->post(route('maintenances.activate-emergency', $ticket), ['priority' => 'Tinggi'])
            ->assertRedirect();
        $this->assertSame('Maintenance', $this->assetTI->fresh()->status);
        $this->assertNotNull($ticket->fresh()->incident->detected_at);
        $this->assertNotNull($ticket->fresh()->incident->unit_confirmed_at);
        $this->assertTrue($ticket->fresh()->incident->area_secured);
        $this->assertNotNull($ticket->fresh()->incident->emergency_activated_at);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->teknisi->id,
            'type' => \App\Notifications\MaintenanceEmergencyActivated::class,
        ]);

        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), [
            'status' => 'Dalam Penanganan',
            'incident' => ['technician_type' => 'Internal', 'technician_user_id' => $this->teknisi->id, 'emergency_actions' => 'Daya diputus'],
            'cost_items' => [['category' => 'Jasa', 'description' => 'Pemeriksaan', 'quantity' => 2, 'unit_price' => 125000]],
        ])->assertSessionHasNoErrors();
        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), [
            'status' => 'Laporan Menunggu Review Ketua STTI', 'completion_condition' => 'Baik',
            'incident' => ['technician_type' => 'Internal', 'technician_user_id' => $this->teknisi->id, 'emergency_actions' => 'Daya diputus', 'recommendation' => 'Kembali Beroperasi'],
            'cost_items' => [['category' => 'Jasa', 'description' => '', 'quantity' => '', 'unit_price' => '']],
        ])->assertSessionHasNoErrors();
        $this->assertSame('Maintenance', $this->assetTI->fresh()->status, 'Aset belum dilepas sebelum keputusan Rektor.');
        $this->assertSame('250000.00', $ticket->fresh()->cost);
        $this->assertSame(1, $ticket->costItems()->count());

        $this->actingAs($this->mahasiswa)->post(route('maintenances.emergency-decision', $ticket), [
            'decision' => 'Disetujui', 'notes' => 'Tidak berwenang.',
        ])->assertForbidden();

        $rektor = User::factory()->create(['level' => 'Rektor']);
        $this->actingAs($rektor)->get(route('maintenances.show', $ticket))->assertOk();
        $this->actingAs($rektor)->post(route('maintenances.emergency-decision', $ticket), [
            'decision' => 'Disetujui', 'notes' => 'Dapat digunakan kembali.',
        ])->assertRedirect();
        $ticket->refresh();
        $this->assertSame('Selesai', $ticket->status);
        $this->assertSame('250000.00', $ticket->cost);
        $this->assertSame('Tersedia', $this->assetTI->fresh()->status);
        $this->assertSame('Disetujui', $ticket->incident->rector_decision);
        $this->assertDatabaseHas('activity_logs', ['module' => 'maintenance', 'action' => 'MAINTENANCE_EMERGENCY_DECIDED']);
        $this->actingAs($rektor)->get(route('maintenances.pdf', [$ticket, 'emergency']))
            ->assertDownload('emergency-pemeliharaan-'.$ticket->maintenance_id.'.pdf');
    }

    public function test_emergency_response_does_not_overwrite_borrowed_asset(): void
    {
        $ticket = $this->createEmergency($this->mahasiswa, $this->assetTI);
        $this->assetTI->update(['status' => 'Dipinjam']);
        $this->actingAs($this->kalabTI)->post(route('maintenances.confirm-emergency', $ticket), ['secure_area' => 1])->assertRedirect();
        $this->actingAs($this->sarpras)->post(route('maintenances.activate-emergency', $ticket), ['priority' => 'Kritis'])->assertRedirect();
        $this->assertSame('Dipinjam', $this->assetTI->fresh()->status);
    }

    public function test_emergency_vendor_can_be_recorded_without_an_application_user(): void
    {
        $ticket = $this->createEmergency($this->mahasiswa, $this->assetTI);
        $this->actingAs($this->kalabTI)->post(route('maintenances.confirm-emergency', $ticket), ['secure_area' => 1]);
        $this->actingAs($this->sarpras)->post(route('maintenances.activate-emergency', $ticket), [
            'priority' => 'Tinggi', 'vendor_name' => 'Servis Listrik Cirebon', 'vendor_contact' => '0231-555555',
        ])->assertRedirect();
        $ticket->refresh();
        $this->assertSame('Servis Listrik Cirebon', $ticket->incident->vendor_name);
        $this->assertSame('0231-555555', $ticket->incident->vendor_contact);
    }

    public function test_preventive_report_is_supported_and_invalid_status_jump_is_rejected(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI, ['type' => 'Preventif', 'description' => 'Pemeriksaan berkala']);
        $this->actingAs($this->kalabTI)->post(route('maintenances.verify', $ticket), ['decision' => 'Diterima']);
        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), [
            'status' => 'Selesai', 'completion_condition' => 'Baik',
        ])->assertSessionHasErrors('status');
        $this->assertSame('Diterima', $ticket->fresh()->status);
    }

    public function test_emergency_rector_cannot_access_routine_ticket_or_update_it(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);
        $rektor = User::factory()->create(['level' => 'Rektor']);
        $this->actingAs($rektor)->get(route('maintenances.show', $ticket))->assertForbidden();
        $this->actingAs($rektor)->put(route('maintenances.update', $ticket), ['status' => 'Dalam Proses'])->assertForbidden();
    }

    public function test_completion_never_returns_damaged_asset_to_available(): void
    {
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);
        $this->actingAs($this->kalabTI)->post(route('maintenances.verify', $ticket), ['decision' => 'Diterima']);
        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), ['status' => 'Dalam Proses']);
        $this->actingAs($this->teknisi)->put(route('maintenances.update', $ticket), [
            'status' => 'Selesai', 'completion_condition' => 'Rusak Berat',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Maintenance', $this->assetTI->fresh()->status);
        $this->assertSame('Rusak Berat', $this->assetTI->fresh()->condition);
    }

    public function test_attachment_is_stored_on_private_local_disk_and_download_is_authorized(): void
    {
        Storage::fake('local');
        $ticket = $this->createTicket($this->mahasiswa, $this->assetTI);
        $response = $this->actingAs($this->mahasiswa)->post(route('maintenances.attachments.store', $ticket), [
            'category' => 'Invoice', 'file' => UploadedFile::fake()->create('invoice.pdf', 20, 'application/pdf'),
        ]);
        $response->assertRedirect();
        $attachment = $ticket->attachments()->firstOrFail();
        Storage::disk('local')->assertExists($attachment->storage_path);
        $this->actingAs($this->mahasiswa)->get(route('maintenances.attachments.download', [$ticket, $attachment]))->assertDownload('invoice.pdf');
        $this->actingAs($this->mahasiswaLain)->get(route('maintenances.attachments.download', [$ticket, $attachment]))->assertForbidden();
        $this->actingAs($this->mahasiswa)->post(route('maintenances.attachments.store', $ticket), [
            'category' => 'Invoice', 'file' => UploadedFile::fake()->create('unsafe.exe', 10, 'application/x-msdownload'),
        ])->assertSessionHasErrors('file');
    }

    public function test_maintenance_log_uses_null_actor_instead_of_a_fake_user(): void
    {
        $ticket = Maintenance::create([
            'asset_id' => $this->assetTI->id, 'type' => 'Preventif', 'maintenance_date' => now()->toDateString(),
            'description' => 'scheduled', 'technician' => 'Teknisi', 'recorded_by' => $this->mahasiswa->id,
            'status' => 'Menunggu Verifikasi', 'cost' => 0,
        ]);
        $this->assertDatabaseHas('maintenance_logs', ['maintenance_id' => $ticket->id, 'user_id' => null]);
    }

    private function createEmergency(User $reporter, Asset $asset): Maintenance
    {
        $response = $this->actingAs($reporter)->post(route('maintenances.store'), [
            'asset_id' => $asset->id, 'type' => 'Emergensi', 'maintenance_date' => now()->toDateString(),
            'description' => 'Korsleting terdeteksi', 'incident' => [
                'detected_at' => now()->subMinutes(5)->format('Y-m-d H:i:s'),
                'location' => $asset->location, 'chronology' => 'Asap terlihat pada perangkat.',
                'condition' => 'Berbau terbakar', 'operational_impact' => 'Ruang ditutup', 'urgency' => 'Tinggi',
            ],
        ]);
        $response->assertSessionHasNoErrors();
        return Maintenance::latest('id')->firstOrFail();
    }
}
