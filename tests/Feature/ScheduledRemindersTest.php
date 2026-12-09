<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use App\Models\BorrowingReturn;
use App\Models\IntangibleAsset;
use App\Models\Unit;
use App\Models\User;
use App\Notifications\BorrowingOverdueReminder;
use App\Notifications\IntangibleAssetExpiryReminder;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScheduledRemindersTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-09 07:30:00', 'Asia/Jakarta'));
        $this->unit = Unit::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_expiry_reminder_respects_all_required_date_boundaries_and_perpetual_license(): void
    {
        User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $this->expiryAsset('H-31', 31)->save();
        Artisan::call('intangible:check-expiry');
        $this->assertDatabaseCount('notifications', 0);

        $this->expiryAsset('H-30', 30)->save();
        $defaultWindow = $this->expiryAsset('default-window', 30);
        $defaultWindow->reminder_days = null;
        $defaultWindow->save();
        $this->expiryAsset('H-1', 1)->save();
        $this->expiryAsset('H-0', 0)->save();
        $this->expiryAsset('H+1', -1)->save();
        $perpetual = $this->expiryAsset('Perpetual', 30);
        $perpetual->license_type = 'Selamanya';
        $perpetual->expiry_date = null;
        $perpetual->save();

        Artisan::call('intangible:check-expiry');

        $this->assertDatabaseCount('notifications', 5);
        $events = DB::table('notifications')->pluck('data')->map(fn ($data) => json_decode($data, true)['event_type'])->all();
        sort($events);
        $expectedEvents = ['expired', 'expires_today', 'expiring_soon', 'expiring_soon', 'expiring_soon'];
        sort($expectedEvents);
        $this->assertSame($expectedEvents, $events);
        $this->assertSame('Kadaluarsa', IntangibleAsset::where('name', 'H+1')->value('status'));
        $expiredPayload = DB::table('notifications')->whereRaw("data::jsonb ->> 'event_type' = 'expired'")->value('data');
        $this->assertArrayNotHasKey('product_key', json_decode($expiredPayload, true));
    }

    public function test_expiry_reminders_skip_nonpositive_windows_and_inactive_recipients_but_use_active_pic_and_sarpras(): void
    {
        $inactivePic = User::factory()->create(['level' => 'Karyawan', 'status' => 'Nonaktif']);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $inactiveSarpras = User::factory()->create(['level' => 'Sarpras', 'status' => 'Nonaktif']);
        $asset = $this->expiryAsset('active-pic', 5, $inactivePic->id);
        $asset->save();
        $ignored = $this->expiryAsset('disabled-window', 0, $sarpras->id, 0);
        $ignored->save();

        Artisan::call('intangible:check-expiry');

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $sarpras->id, 'type' => IntangibleAssetExpiryReminder::class]);
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $inactivePic->id]);
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $inactiveSarpras->id]);
    }

    public function test_expiry_pic_who_is_also_sarpras_receives_one_notification_and_dedupe_includes_read_records(): void
    {
        $pic = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $asset = $this->expiryAsset('duplicate-pic', 3, $pic->id);
        $asset->save();

        Artisan::call('intangible:check-expiry');
        $this->assertDatabaseCount('notifications', 1);
        $notification = $pic->notifications()->firstOrFail();
        $notification->markAsRead();

        Artisan::call('intangible:check-expiry');
        $this->assertDatabaseCount('notifications', 1);

        Carbon::setTestNow(Carbon::parse('2026-12-10 07:30:00', 'Asia/Jakarta'));
        Artisan::call('intangible:check-expiry');
        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_expiry_command_supports_dry_run_without_mutation_or_notification(): void
    {
        User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $asset = $this->expiryAsset('dry-run-expired', -1);
        $asset->save();

        Artisan::call('intangible:check-expiry', ['--dry-run' => true]);

        $this->assertSame('Aktif', $asset->fresh()->status);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertStringContainsString('dry-run', Artisan::output());
    }

    public function test_expired_asset_can_retry_delivery_later_the_same_day_after_status_change(): void
    {
        $asset = $this->expiryAsset('retry-expired', -1);
        $asset->save();

        Artisan::call('intangible:check-expiry');
        $this->assertSame('Kadaluarsa', $asset->fresh()->status);
        $this->assertDatabaseCount('notifications', 0);

        $sarpras = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        Artisan::call('intangible:check-expiry');

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $sarpras->id, 'type' => IntangibleAssetExpiryReminder::class]);
    }

    public function test_overdue_reminders_include_only_remaining_quantities_and_leave_business_state_unchanged(): void
    {
        $borrower = User::factory()->create(['level' => 'Mahasiswa', 'status' => 'Aktif']);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $borrowing = $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->subDays(2)->toDateString());
        $item = $borrowing->items()->create([
            'asset_id' => $borrowing->asset_id,
            'asset_name_snapshot' => 'Proyektor',
            'handed_over_quantity' => 3,
            'returned_quantity' => 1,
            'lost_quantity' => 0,
            'requested_quantity' => 3,
            'approved_quantity' => 3,
        ]);
        $return = BorrowingReturn::create([
            'borrowing_id' => $borrowing->id,
            'returned_at' => now('Asia/Jakarta'),
            'overall_status' => 'Parsial',
        ]);
        $item->returnItems()->create([
            'borrowing_return_id' => $return->id,
            'quantity_returned' => 1,
            'quantity_lost' => 0,
            'condition' => 'B',
        ]);

        Artisan::call('borrowings:remind-overdue');

        $this->assertDatabaseCount('notifications', 2);
        $borrowerNotice = $borrower->notifications()->firstOrFail();
        $data = $borrowerNotice->data;
        $this->assertSame(2, $data['outstanding_items'][0]['quantity']);
        $this->assertSame(2, $data['days_overdue']);
        $this->assertSame('Dipinjam', $borrowing->fresh()->status);
        $this->assertNull($borrowing->fresh()->actual_return_date);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $sarpras->id, 'type' => BorrowingOverdueReminder::class]);
    }

    public function test_overdue_reminders_exclude_fully_returned_transactions_and_support_legacy_fallback(): void
    {
        $borrower = User::factory()->create(['level' => 'Mahasiswa', 'status' => 'Aktif']);
        User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $settled = $this->borrowing($borrower, 'Selesai', Carbon::today('Asia/Jakarta')->subDay()->toDateString());
        $settled->update(['actual_return_date' => Carbon::today('Asia/Jakarta')->toDateString()]);
        $fullyAccounted = $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->subDay()->toDateString());
        $fullyAccountedItem = $fullyAccounted->items()->create([
            'asset_id' => $fullyAccounted->asset_id,
            'asset_name_snapshot' => 'Sudah kembali',
            'handed_over_quantity' => 1,
            'returned_quantity' => 1,
            'requested_quantity' => 1,
            'approved_quantity' => 1,
        ]);
        $return = BorrowingReturn::create(['borrowing_id' => $fullyAccounted->id, 'returned_at' => now(), 'overall_status' => 'Baik']);
        $fullyAccountedItem->returnItems()->create([
            'borrowing_return_id' => $return->id,
            'quantity_returned' => 1,
            'quantity_lost' => 0,
            'condition' => 'B',
        ]);
        $dueToday = $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->toDateString());
        $legacy = $this->borrowing($borrower, 'Aktif', Carbon::today('Asia/Jakarta')->subDay()->toDateString());

        Artisan::call('borrowings:remind-overdue');

        $this->assertDatabaseCount('notifications', 2);
        $payload = $borrower->notifications()->firstOrFail()->data;
        $this->assertSame($legacy->id, $payload['borrowing_id']);
        $this->assertSame(1, $payload['outstanding_items'][0]['quantity']);
        $borrowingIds = DB::table('notifications')->pluck('data')->map(fn ($data) => json_decode($data, true)['borrowing_id'])->all();
        $this->assertNotContains($fullyAccounted->id, $borrowingIds);
        $this->assertNotContains($dueToday->id, $borrowingIds);
    }

    public function test_inactive_borrower_does_not_receive_reminder_but_active_sarpras_does(): void
    {
        $borrower = User::factory()->create(['level' => 'Mahasiswa', 'status' => 'Nonaktif']);
        $sarpras = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->subDay()->toDateString());

        Artisan::call('borrowings:remind-overdue');

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $sarpras->id, 'type' => BorrowingOverdueReminder::class]);
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $borrower->id]);
    }

    public function test_overdue_reminder_deduplicates_read_notifications_per_day_and_sends_next_day_again(): void
    {
        $borrower = User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->subDay()->toDateString());

        Artisan::call('borrowings:remind-overdue');
        $this->assertDatabaseCount('notifications', 1);
        $borrower->notifications()->firstOrFail()->markAsRead();
        Artisan::call('borrowings:remind-overdue');
        $this->assertDatabaseCount('notifications', 1);

        Carbon::setTestNow(Carbon::parse('2026-12-10 07:30:00', 'Asia/Jakarta'));
        Artisan::call('borrowings:remind-overdue');
        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_reminder_commands_support_dry_run_and_do_not_mutate_borrowing(): void
    {
        $borrower = User::factory()->create(['level' => 'Mahasiswa', 'status' => 'Aktif']);
        User::factory()->create(['level' => 'Sarpras', 'status' => 'Aktif']);
        $borrowing = $this->borrowing($borrower, 'Dipinjam', Carbon::today('Asia/Jakarta')->subDay()->toDateString());

        Artisan::call('borrowings:remind-overdue', ['--dry-run' => true]);

        $this->assertSame('Dipinjam', $borrowing->fresh()->status);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_scheduler_registers_each_reminder_once_at_0730_jakarta(): void
    {
        $events = app(Schedule::class)->events();
        $expiryEvents = collect($events)->filter(fn ($event) => str_contains($event->command, 'intangible:check-expiry'));
        $borrowingEvents = collect($events)->filter(fn ($event) => str_contains($event->command, 'borrowings:remind-overdue'));

        $this->assertCount(1, $expiryEvents);
        $this->assertCount(1, $borrowingEvents);
        foreach ([$expiryEvents->first(), $borrowingEvents->first()] as $event) {
            $this->assertSame('30 7 * * *', $event->expression);
            $this->assertSame('Asia/Jakarta', $event->timezone);
            $this->assertTrue($event->withoutOverlapping);
        }
    }

    public function test_notification_read_endpoints_only_update_the_authenticated_users_notifications(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->createNotification($owner, 'owner-key');
        $otherNotification = $this->createNotification($other, 'other-key');

        $this->actingAs($owner)
            ->post(route('notifications.read', $otherNotification->id))
            ->assertNotFound();
        $this->assertNull($otherNotification->fresh()->read_at);

        $ownerNotification = $owner->notifications()->firstOrFail();
        $this->actingAs($owner)
            ->post(route('notifications.read', $ownerNotification->id))
            ->assertRedirect();
        $this->assertNotNull($ownerNotification->fresh()->read_at);

        $unread = $this->createNotification($owner, 'owner-unread');
        $this->actingAs($owner)->post(route('notifications.read-all'))->assertRedirect();
        $this->assertNotNull($unread->fresh()->read_at);
        $this->assertNull($otherNotification->fresh()->read_at);
        $this->actingAs($owner)->get(route('guides.index'))->assertOk()->assertSee('Notifikasi');
    }

    public function test_notification_read_endpoints_require_authentication(): void
    {
        $this->post(route('notifications.read-all'))->assertRedirect(route('login'));
        $this->post(route('notifications.read', '00000000-0000-0000-0000-000000000000'))->assertRedirect(route('login'));
    }

    private function expiryAsset(string $name, int $daysUntilExpiry, ?int $picId = null, int $reminderDays = 30): IntangibleAsset
    {
        return IntangibleAsset::make([
            'asset_code' => 'NF-'.str_replace(['+', '-'], '', $name).'-'.random_int(1000, 9999),
            'name' => $name,
            'category' => 'Software',
            'vendor' => 'Test Vendor',
            'price' => 1000,
            'activation_date' => Carbon::today('Asia/Jakarta')->subYear()->toDateString(),
            'license_type' => 'Berlangganan',
            'expiry_date' => Carbon::today('Asia/Jakarta')->addDays($daysUntilExpiry)->toDateString(),
            'reminder_days' => $reminderDays,
            'unit_id' => $this->unit->id,
            'pic_id' => $picId,
            'status' => 'Aktif',
        ]);
    }

    private function borrowing(User $borrower, string $status, string $returnDate): Borrowing
    {
        $category = AssetCategory::firstOrCreate(['code' => 'SRT'], ['name' => 'Scheduled Reminder Test', 'is_active' => true]);
        $type = AssetType::firstOrCreate(['code' => 'SRT'], ['name' => 'Scheduled Reminder Asset', 'asset_category_id' => $category->id]);
        $batch = AssetBatch::forceCreate(['asset_type_id' => $type->id, 'name' => 'Aset reminder', 'price' => 100000, 'purchase_date' => now()->subYear()]);
        $asset = Asset::forceCreate([
            'asset_id' => 'SRT/'.random_int(100000, 999999),
            'asset_batch_id' => $batch->id,
            'serial_number' => 'SRT-'.random_int(100000, 999999),
            'unit_id' => $this->unit->id,
            'location' => 'Ruang Test',
            'condition' => 'Baik',
            'status' => 'Dipinjam',
            'qr_code' => 'SRT-QR-'.random_int(100000, 999999),
        ]);

        return Borrowing::forceCreate([
            'borrowing_id' => 'BRW-SRT-'.random_int(100000, 999999),
            'asset_id' => $asset->id,
            'borrower_name' => $borrower->name,
            'borrower_role' => in_array($borrower->level, ['Dosen', 'Mahasiswa', 'Staff', 'Karyawan'], true) ? $borrower->level : 'Mahasiswa',
            'borrower_user_id' => $borrower->id,
            'requester_unit_id' => $this->unit->id,
            'requester_unit_snapshot' => $this->unit->name,
            'borrow_date' => Carbon::today('Asia/Jakarta')->subDays(7)->toDateString(),
            'return_date' => $returnDate,
            'purpose' => 'Testing reminder',
            'status' => $status,
            'handed_over_at' => now('Asia/Jakarta'),
        ]);
    }

    private function createNotification(User $user, string $key)
    {
        $user->notify(new class($key) extends \Illuminate\Notifications\Notification {
            public function __construct(private string $key) {}
            public function via(object $notifiable): array { return ['database']; }
            public function toArray(object $notifiable): array { return ['dedupe_key' => $this->key, 'title' => 'Test']; }
        });

        return $user->notifications()->latest()->firstOrFail();
    }
}
