<?php

namespace Tests\Feature\EmailNotifications;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\EmailNotificationLog;
use App\Models\IntangibleAsset;
use App\Models\Unit;
use App\Models\User;
use App\Notifications\BorrowingOverdueReminder;
use App\Notifications\IntangibleAssetExpiryReminder;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ScheduledEmailReminderTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-14 07:30:00', 'Asia/Jakarta'));
        config([
            'queue.default' => 'database',
            'queue.connections.database.connection' => null,
            'queue.connections.database.table' => 'jobs',
        ]);
        $this->app->forgetInstance('queue');
        Queue::clearResolvedInstance('queue');
        $this->unit = Unit::create(['name' => 'Scheduled Email Unit', 'type' => 'Program Studi', 'category' => 'Akademik', 'asset_id_code' => 'SEU']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_expiry_command_preserves_database_notices_and_emails_only_authorized_asset_managers_once_per_day(): void
    {
        $sarpras = $this->user('Sarpras');
        $authorizedPic = $this->user('Admin');
        $restrictedPic = $this->user('Karyawan');
        $this->expiryAsset('authorized-pic', $authorizedPic)->save();
        $this->expiryAsset('restricted-pic', $restrictedPic)->save();

        Artisan::call('intangible:check-expiry');

        $this->assertDatabaseCount('notifications', 4);
        $this->assertSame(1, EmailNotificationLog::query()->where('event_type', 'intangible_expiry_expiring_soon')
            ->where('user_id', $authorizedPic->id)->count());
        $this->assertSame(2, EmailNotificationLog::query()->where('event_type', 'intangible_expiry_expiring_soon')
            ->where('user_id', $sarpras->id)->count());
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $restrictedPic->id]);

        Artisan::call('intangible:check-expiry');
        $this->assertDatabaseCount('notifications', 4);
        $this->assertSame(3, EmailNotificationLog::query()->where('event_type', 'intangible_expiry_expiring_soon')->count());
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $restrictedPic->id, 'type' => IntangibleAssetExpiryReminder::class]);
    }

    public function test_overdue_command_emails_only_outstanding_legacy_items_and_keeps_daily_dedupe(): void
    {
        $borrower = $this->user('Mahasiswa');
        $sarpras = $this->user('Sarpras');
        $asset = $this->asset();
        $borrowing = Borrowing::forceCreate([
            'borrowing_id' => 'BRW-EMAIL-'.random_int(10000, 99999),
            'asset_id' => $asset->id,
            'borrower_name' => $borrower->name,
            'borrower_role' => 'Mahasiswa',
            'borrower_user_id' => $borrower->id,
            'requester_unit_id' => $this->unit->id,
            'requester_unit_snapshot' => $this->unit->name,
            'borrow_date' => Carbon::today('Asia/Jakarta')->subDays(7)->toDateString(),
            'return_date' => Carbon::today('Asia/Jakarta')->subDays(2)->toDateString(),
            'purpose' => 'Test reminder',
            'status' => 'Dipinjam',
            'handed_over_at' => now(),
        ]);

        Artisan::call('borrowings:remind-overdue');
        $this->assertSame(1, EmailNotificationLog::query()->where('reference_type', 'borrowing')->where('reference_id', (string) $borrowing->id)->where('user_id', $borrower->id)->count());
        $this->assertSame(1, EmailNotificationLog::query()->where('reference_type', 'borrowing')->where('reference_id', (string) $borrowing->id)->where('user_id', $sarpras->id)->count());
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $borrower->id, 'type' => BorrowingOverdueReminder::class]);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $sarpras->id, 'type' => BorrowingOverdueReminder::class]);

        Artisan::call('borrowings:remind-overdue');
        $this->assertSame(2, EmailNotificationLog::query()->where('event_type', 'borrowing_overdue_reminder')->count());
        $this->assertSame('Dipinjam', $borrowing->fresh()->status);
    }

    public function test_expiry_dry_run_creates_no_email_or_database_notification_and_does_not_expire_asset(): void
    {
        Mail::fake();
        $pic = $this->user('Admin');
        $asset = $this->expiryAsset('dry-run-expired', $pic, -1);
        $asset->save();
        $jobsBefore = DB::table('jobs')->count();

        Artisan::call('intangible:check-expiry', ['--dry-run' => true]);

        $this->assertSame('Aktif', $asset->fresh()->status);
        $this->assertSame(0, EmailNotificationLog::query()->count());
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        $this->assertDatabaseCount('notifications', 0);
        Mail::assertNothingOutgoing();
    }

    public function test_overdue_dry_run_creates_no_email_or_database_notification_and_does_not_change_borrowing(): void
    {
        Mail::fake();
        $borrower = $this->user('Mahasiswa');
        $this->user('Sarpras');
        $asset = $this->asset();
        $borrowing = Borrowing::forceCreate([
            'borrowing_id' => 'BRW-DRY-'.random_int(10000, 99999),
            'asset_id' => $asset->id,
            'borrower_name' => $borrower->name,
            'borrower_role' => 'Mahasiswa',
            'borrower_user_id' => $borrower->id,
            'requester_unit_id' => $this->unit->id,
            'requester_unit_snapshot' => $this->unit->name,
            'borrow_date' => Carbon::today('Asia/Jakarta')->subDays(7)->toDateString(),
            'return_date' => Carbon::today('Asia/Jakarta')->subDays(2)->toDateString(),
            'purpose' => 'Dry-run test',
            'status' => 'Dipinjam',
            'handed_over_at' => now(),
        ]);
        $jobsBefore = DB::table('jobs')->count();

        Artisan::call('borrowings:remind-overdue', ['--dry-run' => true]);

        $this->assertSame('Dipinjam', $borrowing->fresh()->status);
        $this->assertNull($borrowing->fresh()->actual_return_date);
        $this->assertSame('Dipinjam', $asset->fresh()->status);
        $this->assertSame(0, EmailNotificationLog::query()->count());
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        $this->assertDatabaseCount('notifications', 0);
        Mail::assertNothingOutgoing();
    }

    private function expiryAsset(string $name, User $pic, int $daysUntilExpiry = 3): IntangibleAsset
    {
        return IntangibleAsset::make([
            'name' => $name,
            'category' => 'Software',
            'vendor' => 'Test Vendor',
            'price' => 1000,
            'activation_date' => Carbon::today('Asia/Jakarta')->subYear()->toDateString(),
            'license_type' => 'Berlangganan',
            'expiry_date' => Carbon::today('Asia/Jakarta')->addDays($daysUntilExpiry)->toDateString(),
            'reminder_days' => 30,
            'unit_id' => $this->unit->id,
            'pic_id' => $pic->id,
            'status' => 'Aktif',
        ]);
    }

    private function asset(): Asset
    {
        $category = AssetCategory::firstOrCreate(['code' => 'SEM'], ['name' => 'Scheduled Email', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'SEM'], ['name' => 'Scheduled Email Asset', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate(['asset_type_id' => $type->id, 'name' => 'Aset reminder', 'price' => 100000, 'purchase_date' => now()->subYear()]);

        return Asset::forceCreate([
            'asset_id' => 'SEM/'.random_int(10000, 99999),
            'serial_number' => 'SEM-SN-'.random_int(10000, 99999),
            'asset_batch_id' => $batch->id,
            'unit_id' => $this->unit->id,
            'location' => 'Ruang reminder',
            'condition' => 'Baik',
            'status' => 'Dipinjam',
            'qr_code' => 'SEM-QR-'.random_int(10000, 99999),
        ]);
    }

    private function user(string $level): User
    {
        $user = User::factory()->create([
            'level' => $level,
            'unit_id' => $this->unit->id,
            'status' => 'Aktif',
            'email_verified_at' => now(),
        ]);
        $user->forceFill([
            'email_notifications_enabled' => true,
            'email_notification_preferences' => ['intangible' => true, 'borrowings' => true],
        ])->save();

        return $user->fresh();
    }
}
