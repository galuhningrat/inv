<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\EmailNotificationLog;
use App\Models\Maintenance;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MaintenanceEmailTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;
    private Asset $asset;
    private User $reporter;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'queue.default' => 'database',
            'queue.connections.database.connection' => null,
            'queue.connections.database.table' => 'jobs',
        ]);
        $this->app->forgetInstance('queue');
        Queue::clearResolvedInstance('queue');

        $this->unit = Unit::create(['name' => 'Lab Email Test', 'type' => 'Lab', 'category' => 'Laboratorium', 'asset_id_code' => 'LET']);
        $this->reporter = $this->user('Mahasiswa', $this->unit);
        $category = AssetCategory::firstOrCreate(['code' => 'MET'], ['name' => 'Maintenance Email Test', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'MET'], ['name' => 'Maintenance Test Asset', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate(['asset_type_id' => $type->id, 'name' => 'Email Test Laptop', 'price' => 100000, 'purchase_date' => now()->subYear()]);
        $this->asset = Asset::forceCreate([
            'asset_id' => 'MET/'.random_int(10000, 99999),
            'serial_number' => 'MET-SN-'.random_int(10000, 99999),
            'asset_batch_id' => $batch->id,
            'unit_id' => $this->unit->id,
            'location' => 'Lab Email',
            'condition' => 'Baik',
            'status' => 'Tersedia',
            'qr_code' => 'MET-QR-'.random_int(10000, 99999),
        ]);
    }

    public function test_routine_maintenance_emails_follow_verification_and_update_transitions(): void
    {
        $kalab = $this->user('Kalab', $this->unit);
        $sarpras = $this->user('Sarpras', null);
        $technician = $this->user('Tim Pemeliharaan', $this->unit);
        $inactiveSarpras = $this->user('Sarpras', null, ['status' => 'Nonaktif']);

        $this->actingAs($this->reporter)->post(route('maintenances.store'), [
            'asset_id' => $this->asset->id,
            'type' => 'Kuratif',
            'maintenance_date' => now()->toDateString(),
            'description' => 'Perlu pemeriksaan rutin.',
        ])->assertRedirect();

        $ticket = Maintenance::query()->latest('id')->firstOrFail();
        $this->assertSame(1, $this->logsFor($ticket)->where('user_id', $kalab->id)->count());
        $this->assertSame(1, $this->logsFor($ticket)->where('user_id', $sarpras->id)->count());
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $inactiveSarpras->id, 'reference_id' => (string) $ticket->id]);

        $this->actingAs($kalab)->post(route('maintenances.verify', $ticket), ['decision' => 'Diterima'])->assertRedirect();
        $this->assertSame('Diterima', $ticket->fresh()->status);
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_verified')->where('user_id', $technician->id)->count());

        $this->actingAs($technician)->put(route('maintenances.update', $ticket), [
            'status' => 'Dalam Proses',
            'description' => 'Sedang diperiksa.',
        ])->assertRedirect();
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_status_changed')->where('user_id', $this->reporter->id)->count());

        $logsBeforeFieldEdit = $this->logsFor($ticket)->count();
        $ticket->update(['description' => 'Perubahan field biasa tanpa transisi']);
        $this->assertSame($logsBeforeFieldEdit, $this->logsFor($ticket)->count());
    }

    public function test_emergency_flow_filters_inactive_team_and_deduplicates_database_notification(): void
    {
        $kalab = $this->user('Kalab', $this->unit);
        $sarpras = $this->user('Sarpras', null);
        $team = $this->user('Tim Pemeliharaan', $this->unit);
        $inactiveTeam = $this->user('Tim Pemeliharaan', $this->unit, ['status' => 'Nonaktif']);

        $this->actingAs($this->reporter)->post(route('maintenances.store'), [
            'asset_id' => $this->asset->id,
            'type' => 'Emergensi',
            'maintenance_date' => now()->toDateString(),
            'description' => 'Gangguan darurat pada perangkat.',
            'incident' => [
                'detected_at' => now()->toDateTimeString(),
                'chronology' => 'Perangkat berhenti saat digunakan.',
                'urgency' => 'Tinggi',
            ],
        ])->assertRedirect();
        $ticket = Maintenance::query()->latest('id')->firstOrFail();
        $this->assertSame(1, $this->logsFor($ticket)->where('user_id', $kalab->id)->count());

        $this->actingAs($kalab)->post(route('maintenances.confirm-emergency', $ticket), ['secure_area' => 1])->assertRedirect();
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_emergency_confirmed')->where('user_id', $sarpras->id)->count());

        $this->actingAs($sarpras)->post(route('maintenances.activate-emergency', $ticket), ['priority' => 'Kritis'])->assertRedirect();
        $activatedLogs = $this->logsFor($ticket)->where('event_type', 'maintenance_emergency_activated');
        $this->assertSame(1, $activatedLogs->where('user_id', $team->id)->count());
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $inactiveTeam->id, 'reference_id' => (string) $ticket->id]);
        $this->assertDatabaseHas('notifications', [
            'type' => \App\Notifications\MaintenanceEmergencyActivated::class,
            'notifiable_id' => $team->id,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'type' => \App\Notifications\MaintenanceEmergencyActivated::class,
            'notifiable_id' => $inactiveTeam->id,
        ]);
        $this->assertDatabaseCount('notifications', 1);

        $rektor = $this->user('Rektor', null);
        $this->actingAs($team)->put(route('maintenances.update', $ticket), [
            'status' => 'Dalam Penanganan',
            'description' => 'Teknisi mulai menangani.',
        ])->assertRedirect();
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_status_changed')->where('user_id', $team->id)->count());

        $this->actingAs($team)->put(route('maintenances.update', $ticket), [
            'status' => 'Laporan Menunggu Review Ketua STTI',
            'description' => 'Penanganan selesai, menunggu review.',
            'completion_condition' => 'Baik',
            'completion_notes' => 'Perangkat siap digunakan.',
            'incident' => [
                'technician_type' => 'Internal',
                'technician_user_id' => $team->id,
                'technician_name' => $team->name,
                'recommendation' => 'Kembali Beroperasi',
                'emergency_actions' => 'Kabel daya diganti.',
            ],
        ])->assertRedirect();
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_emergency_review')->where('user_id', $rektor->id)->count());

        $this->actingAs($rektor)->post(route('maintenances.emergency-decision', $ticket), [
            'decision' => 'Disetujui',
            'notes' => 'Laporan diterima.',
        ])->assertRedirect();
        $this->assertSame(1, $this->logsFor($ticket)->where('event_type', 'maintenance_emergency_decided')->where('user_id', $this->reporter->id)->count());
    }

    private function logsFor(Maintenance $maintenance)
    {
        return EmailNotificationLog::query()->where('reference_type', 'maintenance')
            ->where('reference_id', (string) $maintenance->id)->get();
    }

    private function user(string $level, ?Unit $unit = null, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'level' => $level,
            'unit_id' => $unit?->id,
            'status' => 'Aktif',
            'email_verified_at' => now(),
        ], $attributes));
        $user->forceFill([
            'email_notifications_enabled' => true,
            'email_notification_preferences' => ['maintenances' => true],
        ])->save();

        return $user->fresh();
    }
}
