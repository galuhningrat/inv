<?php

namespace Tests\Feature\EmailNotifications;

use App\Jobs\SendSinadasEmail;
use App\Mail\SinadasActionMail;
use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetCategory;
use App\Models\AssetType;
use App\Models\Borrowing;
use App\Models\EmailNotificationLog;
use App\Models\Unit;
use App\Models\User;
use App\Notifications\BorrowingOverdueReminder;
use App\Services\RoleEmailDispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class BorrowingEmailTest extends TestCase
{
    use RefreshDatabase;

    private Unit $requesterUnit;

    private Unit $unitB;

    private Unit $unitC;

    private Unit $unitD;

    private User $borrower;

    private AssetType $assetType;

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

        $this->requesterUnit = $this->makeUnit('Peminjam');
        $this->unitB = $this->makeUnit('Unit B');
        $this->unitC = $this->makeUnit('Unit C');
        $this->unitD = $this->makeUnit('Unit D');
        $this->borrower = $this->makeUser('Mahasiswa', $this->requesterUnit);

        $category = AssetCategory::firstOrCreate(['code' => 'BEM'], ['name' => 'Borrowing Email Test', 'is_active' => true]);
        $this->assetType = AssetType::firstOrCreate(['code' => 'BEM'], ['name' => 'Borrowing Email Asset', 'asset_category_id' => $category->id]);
    }

    public function test_new_request_sends_one_safe_email_to_active_eligible_sarpras_only(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $rektor = $this->makeUser('Rektor');
        $kalab = $this->makeUser('Kalab', $this->unitB);
        $asset = $this->makeAsset($this->requesterUnit, 'NEW');

        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$asset]))->assertRedirect();

        $borrowing = Borrowing::query()->latest('id')->firstOrFail();
        $this->assertSame(1, $this->logsFor($borrowing)->where('user_id', $sarpras->id)->count());
        $this->assertSame(1, $this->logsFor($borrowing)->count());
        $log = $this->logsFor($borrowing)->firstOrFail();
        $this->assertSame('queued', $log->status);
        $this->assertSame('borrowings', $log->category);
        $this->assertSame('borrowing', $log->reference_type);
        $this->assertSame(route('borrowings.show', $borrowing), $log->action_url);
        $this->assertStringNotContainsString('phone', strtolower(json_encode($log->metadata)));
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $rektor->id, 'reference_id' => (string) $borrowing->id]);
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $kalab->id, 'reference_id' => (string) $borrowing->id]);

        (new SendSinadasEmail($log->id))->handle(app(RoleEmailDispatcher::class));
        $this->assertSame('sent', $log->fresh()->status);
        Mail::assertSent(SinadasActionMail::class, fn (SinadasActionMail $mail): bool =>
            $mail->hasTo($sarpras->email)
            && $mail->categoryLabel === 'Peminjaman'
            && str_contains($mail->actionUrl, route('borrowings.show', $borrowing))
        );
    }

    public function test_cross_unit_multi_asset_forward_notifies_each_owner_kalab_once_then_rektor_on_clearance(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $kalabB = $this->makeUser('Kalab', $this->unitB);
        $kalabC = $this->makeUser('Kalab', $this->unitC);
        $kalabThird = $this->makeUser('Kalab', $this->unitD);
        $rektor = $this->makeUser('Rektor');
        $borrowing = $this->makeBorrowing([
            $this->makeAsset($this->unitB, 'B1'),
            $this->makeAsset($this->unitB, 'B2'),
            $this->makeAsset($this->unitC, 'C1'),
        ], 'Menunggu Pemeriksaan Sarpras');

        $this->actingAs($sarpras)->post(route('borrowings.review', $borrowing), ['decision' => 'forward'])->assertRedirect();

        $logs = $this->logsFor($borrowing);
        $this->assertSame(2, $logs->count());
        $this->assertSame(1, $logs->where('user_id', $kalabB->id)->count());
        $this->assertSame(1, $logs->where('user_id', $kalabC->id)->count(), json_encode(['logs' => $logs->pluck('user_id'), 'kalabs' => [$kalabB->id, $kalabC->id, $kalabThird->id]]));
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $kalabThird->id, 'reference_id' => (string) $borrowing->id]);
        $this->assertDatabaseMissing('email_notification_logs', ['user_id' => $rektor->id, 'reference_id' => (string) $borrowing->id]);

        $this->actingAs($kalabB)->post(route('borrowings.approve-cross-unit', $borrowing))->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Rektor', $borrowing->fresh()->status);
        $this->assertSame(1, $this->logsFor($borrowing)->where('user_id', $rektor->id)->count());
        $this->assertSame(3, $this->logsFor($borrowing)->count());
    }

    public function test_revision_returns_to_borrower_resubmission_returns_to_sarpras_and_same_unit_forward_goes_to_rektor(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $rektor = $this->makeUser('Rektor');
        $asset = $this->makeAsset($this->requesterUnit, 'SAME-UNIT');
        $borrowing = $this->makeBorrowing([$asset], 'Menunggu Pemeriksaan Sarpras');

        $this->actingAs($sarpras)->post(route('borrowings.review', $borrowing), ['decision' => 'revise', 'notes' => 'Lengkapi surat'])->assertRedirect();
        $this->assertSame(1, $this->logsFor($borrowing)->where('user_id', $this->borrower->id)->count());

        $this->actingAs($this->borrower)->put(route('borrowings.update-request', $borrowing), $this->requestPayload([$asset]))->assertRedirect();
        $this->assertSame(1, $this->logsFor($borrowing)->where('event_type', 'borrowing_resubmitted')->where('user_id', $sarpras->id)->count());

        $this->actingAs($sarpras)->post(route('borrowings.review', $borrowing), ['decision' => 'forward'])->assertRedirect();
        $this->assertSame('Menunggu Persetujuan Rektor', $borrowing->fresh()->status);
        $this->assertSame(1, $this->logsFor($borrowing)->where('event_type', 'borrowing_sarpras_forwarded')->where('user_id', $rektor->id)->count());
    }

    public function test_rektor_approval_notifies_borrower_and_sarpras_but_rejection_notifies_borrower(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $rektor = $this->makeUser('Rektor');
        $assetApproved = $this->makeAsset($this->requesterUnit, 'APPROVE');
        $approved = $this->makeBorrowing([$assetApproved], 'Menunggu Persetujuan Rektor');

        $this->actingAs($rektor)->post(route('borrowings.approve', $approved), ['decision' => 'approve'])->assertRedirect();
        $approvedLogs = $this->logsFor($approved);
        $this->assertSame(1, $approvedLogs->where('user_id', $this->borrower->id)->count());
        $this->assertSame(1, $approvedLogs->where('user_id', $sarpras->id)->count(), json_encode(['logs' => $approvedLogs->pluck('user_id'), 'sarpras' => $sarpras->id, 'level' => $sarpras->fresh()->level]));
        $borrowerLog = $approvedLogs->firstWhere('user_id', $this->borrower->id);
        (new SendSinadasEmail($borrowerLog->id))->handle(app(RoleEmailDispatcher::class));
        Mail::assertSent(SinadasActionMail::class, fn (SinadasActionMail $mail): bool =>
            $mail->hasTo($this->borrower->email)
            && $mail->categoryLabel === 'Peminjaman'
            && $mail->actionUrl === route('borrowings.show', $approved)
        );
        $this->actingAs($this->borrower)->get(route('borrowings.show', $approved))->assertOk();

        $assetRejected = $this->makeAsset($this->requesterUnit, 'REJECT');
        $rejected = $this->makeBorrowing([$assetRejected], 'Menunggu Persetujuan Rektor');
        $this->actingAs($rektor)->post(route('borrowings.approve', $rejected), ['decision' => 'reject', 'notes' => 'Tidak disetujui'])->assertRedirect();
        $rejectedLogs = $this->logsFor($rejected);
        $this->assertSame(1, $rejectedLogs->where('user_id', $this->borrower->id)->count());
        $this->assertSame(1, $rejectedLogs->count());
    }

    public function test_damaged_return_and_follow_up_resolution_notify_borrower_and_sarpras(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $rektor = $this->makeUser('Rektor');
        $asset = $this->makeAsset($this->requesterUnit, 'DAMAGE', 'Dipinjam');
        $borrowing = $this->makeBorrowing([$asset], 'Dipinjam', [
            'compensation_required' => true,
            'compensation_status' => 'Belum Dibayar',
            'academic_sanction_required' => false,
        ]);
        $item = $borrowing->items()->firstOrFail();

        $this->actingAs($sarpras)->post(route('borrowings.return', $borrowing), [
            'items' => [$item->id => ['quantity' => 1, 'lost' => false, 'condition' => 'RR', 'notes' => 'Goresan ringan']],
            'overall_status' => 'Terdapat Kerusakan',
            'condition_notes' => 'Perlu diperiksa lebih lanjut',
        ])->assertRedirect();

        $this->assertSame('Perlu Tindak Lanjut', $borrowing->fresh()->status);
        $returnLogs = $this->logsFor($borrowing);
        $this->assertSame(1, $returnLogs->where('user_id', $this->borrower->id)->count());
        $this->assertSame(1, $returnLogs->where('user_id', $sarpras->id)->count(), json_encode(['logs' => $returnLogs->pluck('user_id'), 'sarpras' => $sarpras->id, 'level' => $sarpras->fresh()->level]));

        $this->actingAs($rektor)->post(route('borrowings.compensation', $borrowing), [
            'required' => false,
            'status' => 'Tidak Dikenakan',
        ])->assertRedirect();

        $this->assertSame('Selesai', $borrowing->fresh()->status);
        $followUpLogs = $this->logsFor($borrowing)->where('event_type', 'borrowing_closed');
        $this->assertSame(1, $followUpLogs->where('user_id', $this->borrower->id)->count());
        $this->assertSame(1, $followUpLogs->where('user_id', $sarpras->id)->count());
        foreach ($this->logsFor($borrowing) as $log) {
            $this->assertStringNotContainsString('condition_notes', json_encode($log->metadata));
            $this->assertStringNotContainsString('compensation_amount', json_encode($log->metadata));
        }
    }

    public function test_kalab_rejection_handover_cancellation_and_ordinary_partial_return_routes_have_expected_email_behavior(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras');
        $kalab = $this->makeUser('Kalab', $this->unitB);

        $crossUnit = $this->makeBorrowing([$this->makeAsset($this->unitB, 'KALAB-REJECT')], 'Menunggu Persetujuan Kalab/Aslab');
        $this->actingAs($kalab)->post(route('borrowings.reject-cross-unit', $crossUnit), ['kalab_rejection_notes' => 'Tidak dapat dipenuhi.'])->assertRedirect();
        $this->assertSame(1, $this->logsFor($crossUnit)->where('event_type', 'borrowing_kalab_rejected')->where('user_id', $this->borrower->id)->count());

        $handoverAsset = $this->makeAsset($this->requesterUnit, 'HANDOVER');
        $handover = $this->makeBorrowing([$handoverAsset], 'Disetujui');
        $handoverItem = $handover->items->firstOrFail();
        $this->actingAs($sarpras)->post(route('borrowings.handover', $handover), [
            'items' => [$handoverItem->id => ['condition' => 'B']],
        ])->assertRedirect();
        $this->assertSame(1, $this->logsFor($handover)->where('event_type', 'borrowing_handed_over')->where('user_id', $this->borrower->id)->count());

        $cancel = $this->makeBorrowing([$this->makeAsset($this->requesterUnit, 'CANCEL')], 'Menunggu Pemeriksaan Sarpras');
        $this->actingAs($this->borrower)->post(route('borrowings.cancel', $cancel))->assertRedirect();
        $this->assertSame(1, $this->logsFor($cancel)->where('event_type', 'borrowing_cancelled')->where('user_id', $sarpras->id)->count());

        $first = $this->makeAsset($this->requesterUnit, 'PARTIAL-A', 'Dipinjam');
        $second = $this->makeAsset($this->requesterUnit, 'PARTIAL-B', 'Dipinjam');
        $partial = $this->makeBorrowing([$first, $second], 'Dipinjam');
        $firstItem = $partial->items->firstOrFail();
        $this->actingAs($sarpras)->post(route('borrowings.return', $partial), [
            'items' => [$firstItem->id => ['quantity' => 1, 'lost' => false, 'condition' => 'B']],
            'overall_status' => 'Baik dan Lengkap',
        ])->assertRedirect();
        $this->assertSame('Proses Pengembalian', $partial->fresh()->status);
        $this->assertSame(0, $this->logsFor($partial)->count());
    }

    public function test_in_progress_academic_sanction_dispatches_only_safe_borrower_email(): void
    {
        Mail::fake();
        $kaprodi = $this->makeUser('Kaprodi', $this->requesterUnit);
        $sarpras = $this->makeUser('Sarpras');
        $borrowing = $this->makeBorrowing([
            $this->makeAsset($this->requesterUnit, 'SANCTION'),
        ], 'Perlu Tindak Lanjut', [
            'academic_sanction_required' => true,
            'academic_sanction_status' => 'Menunggu',
            'compensation_required' => true,
            'compensation_status' => 'Belum Dibayar',
        ]);
        $privateNotes = 'RAHASIA-SANKSI-DO-NOT-EMAIL';

        $this->actingAs($kaprodi)->post(route('borrowings.sanction', $borrowing), [
            'required' => true,
            'notes' => $privateNotes,
            'status' => 'Diproses',
        ])->assertRedirect();

        $this->assertSame('Perlu Tindak Lanjut', $borrowing->fresh()->status);
        $logs = $this->logsFor($borrowing)->where('event_type', 'borrowing_academic_sanction_updated');
        $this->assertSame(1, $logs->where('user_id', $this->borrower->id)->count());
        $this->assertSame('queued', $logs->firstOrFail()->status);
        $this->assertDatabaseMissing('email_notification_logs', [
            'event_type' => 'borrowing_academic_sanction_updated',
            'user_id' => $sarpras->id,
            'reference_id' => (string) $borrowing->id,
        ]);
        $this->assertStringNotContainsString($privateNotes, json_encode($logs->first()->metadata));

        (new SendSinadasEmail($logs->first()->id))->handle(app(RoleEmailDispatcher::class));
        $this->assertSame('sent', $logs->first()->fresh()->status);
        Mail::assertSent(SinadasActionMail::class, fn (SinadasActionMail $mail): bool =>
            $mail->hasTo($this->borrower->email)
            && $mail->categoryLabel === 'Peminjaman'
            && ! str_contains($mail->summary, $privateNotes)
            && ! str_contains(json_encode($mail->details), $privateNotes)
        );
    }

    public function test_rollback_and_non_transition_edits_create_no_email_and_disabled_recipient_keeps_database_notification(): void
    {
        Mail::fake();
        $sarpras = $this->makeUser('Sarpras', null, ['email_notifications_enabled' => true, 'email_notification_preferences' => ['borrowings' => false]]);
        $unverifiedSarpras = $this->makeUser('Sarpras', null, ['email_notifications_enabled' => true, 'email_notification_preferences' => ['borrowings' => true], 'email_verified_at' => null]);
        $asset = $this->makeAsset($this->requesterUnit, 'ROLLBACK');
        $databaseNotificationBorrowing = $this->makeBorrowing([$asset], 'Dipinjam');
        $sarpras->notify(new BorrowingOverdueReminder($databaseNotificationBorrowing, [], 1, 'borrowing-email-regression'));
        $notificationId = $sarpras->notifications()->firstOrFail()->id;

        $jobsBefore = DB::table('jobs')->count();
        try {
            DB::transaction(function () use ($asset): void {
                $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$asset]))->assertRedirect();
                throw new RuntimeException('Rollback test transaction');
            });
        } catch (RuntimeException $exception) {
            $this->assertSame('Rollback test transaction', $exception->getMessage());
        }

        $this->assertSame(0, EmailNotificationLog::where('event_type', 'borrowing_requested')->count());
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        $this->assertDatabaseHas('notifications', ['id' => $notificationId, 'notifiable_id' => $sarpras->id]);

        $successfulAsset = $this->makeAsset($this->requesterUnit, 'PREFERENCE');
        $this->actingAs($this->borrower)->post(route('borrowings.store'), $this->requestPayload([$successfulAsset]))->assertRedirect();
        $created = Borrowing::query()->latest('id')->firstOrFail();
        $logs = $this->logsFor($created);
        $this->assertSame('skipped', $logs->where('user_id', $sarpras->id)->value('status'));
        $this->assertSame('preference_disabled', $logs->where('user_id', $sarpras->id)->value('error_code'));
        $this->assertSame('skipped', $logs->where('user_id', $unverifiedSarpras->id)->value('status'), json_encode(['log_users' => $logs->pluck('user_id'), 'unverified' => $unverifiedSarpras->id, 'level' => $unverifiedSarpras->fresh()->level]));
        $this->assertSame('email_unverified', $logs->where('user_id', $unverifiedSarpras->id)->value('error_code'));
        $this->assertSame($jobsBefore, DB::table('jobs')->count());
        $this->assertDatabaseHas('notifications', ['id' => $notificationId, 'notifiable_id' => $sarpras->id]);

        $ordinaryEdit = $this->makeBorrowing([$this->makeAsset($this->requesterUnit, 'EDIT')], 'Menunggu Pemeriksaan Sarpras');
        $ordinaryEdit->update(['purpose' => 'Perubahan keterangan biasa']);
        $this->assertSame(0, $this->logsFor($ordinaryEdit)->count());
        Mail::assertNothingOutgoing();
    }

    private function makeUnit(string $name): Unit
    {
        return Unit::create(['name' => 'Borrowing Email '.$name, 'type' => 'Program Studi', 'category' => 'Akademik', 'asset_id_code' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 2)).random_int(10, 99)]);
    }

    private function makeUser(string $level, ?Unit $unit = null, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge(['level' => $level, 'unit_id' => $unit?->id, 'status' => 'Aktif', 'email_verified_at' => now()], $attributes));
        $user->forceFill(array_merge([
            'email_notifications_enabled' => true,
            'email_notification_preferences' => ['borrowings' => true],
        ], $attributes))->save();

        return $user->fresh();
    }

    private function makeAsset(Unit $unit, string $suffix, string $status = 'Tersedia'): Asset
    {
        $batch = AssetBatch::forceCreate(['asset_type_id' => $this->assetType->id, 'name' => 'Email Asset '.$suffix, 'price' => 100000, 'purchase_date' => now()->subYear()]);

        return Asset::forceCreate([
            'asset_id' => 'BEM/2026/'.$suffix.'/'.random_int(1000, 9999),
            'serial_number' => 'BEM-SN-'.$suffix.'-'.random_int(1000, 9999),
            'asset_batch_id' => $batch->id,
            'unit_id' => $unit->id,
            'location' => 'Ruang Test',
            'condition' => $status === 'Dipinjam' ? 'Rusak Ringan' : 'Baik',
            'status' => $status,
            'qr_code' => 'BEM-QR-'.$suffix.'-'.random_int(1000, 9999),
        ]);
    }

    private function makeBorrowing(array $assets, string $status, array $attributes = []): Borrowing
    {
        $borrowing = Borrowing::forceCreate(array_merge([
            'borrowing_id' => 'BRW-EMAIL-'.random_int(10000, 99999),
            'asset_id' => $assets[0]->id,
            'borrower_name' => $this->borrower->name,
            'borrower_role' => 'Mahasiswa',
            'borrower_user_id' => $this->borrower->id,
            'requester_unit_id' => $this->requesterUnit->id,
            'requester_unit_snapshot' => $this->requesterUnit->name,
            'organization_name' => 'UKM Email Test',
            'borrower_phone' => '081200000000',
            'usage_location' => 'Aula',
            'borrow_date' => now()->subDay()->toDateString(),
            'return_date' => now()->addDays(3)->toDateString(),
            'purpose' => 'Kegiatan unit',
            'status' => $status,
            'handed_over_at' => $status === 'Dipinjam' ? now() : null,
        ], $attributes));

        foreach ($assets as $asset) {
            $borrowing->items()->create([
                'asset_id' => $asset->id,
                'asset_code_snapshot' => $asset->asset_id,
                'asset_name_snapshot' => $asset->batch->name,
                'owner_unit_id' => $asset->unit_id,
                'owner_unit_snapshot' => $asset->unit->name,
                'requested_quantity' => 1,
                'approved_quantity' => 1,
                'handed_over_quantity' => $status === 'Dipinjam' ? 1 : 0,
                'returned_quantity' => 0,
                'lost_quantity' => 0,
                'unit' => 'unit',
            ]);
        }

        return $borrowing->fresh(['items', 'requesterUnit', 'requester']);
    }

    private function requestPayload(array $assets): array
    {
        return [
            'organization_name' => 'UKM Email Test',
            'borrower_name' => $this->borrower->name,
            'borrower_phone' => '081200000000',
            'usage_location' => 'Aula',
            'purpose' => 'Kegiatan unit',
            'borrower_role' => 'Mahasiswa',
            'borrow_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'return_date' => now('Asia/Jakarta')->addDays(4)->toDateString(),
            'items' => array_map(fn (Asset $asset): array => ['asset_id' => $asset->id, 'quantity' => 1, 'unit' => 'unit', 'note' => 'Catatan aman'], $assets),
        ];
    }

    private function logsFor(Borrowing $borrowing)
    {
        return EmailNotificationLog::query()->where('reference_type', 'borrowing')->where('reference_id', (string) $borrowing->id)->get();
    }
}
