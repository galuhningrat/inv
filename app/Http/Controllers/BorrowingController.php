<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\BorrowingEvent;
use App\Services\RoleEmailDispatcher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    private const ACTIVE_STATUSES = ['Menunggu Pemeriksaan Sarpras', 'Perlu Perbaikan', 'Diajukan Kembali', 'Menunggu Persetujuan Kalab/Aslab', 'Menunggu Persetujuan Rektor', 'Disetujui', 'Menunggu Serah Terima', 'Dipinjam', 'Proses Pengembalian', 'Perlu Tindak Lanjut', 'Aktif', 'Terlambat'];

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Borrowing::with(['items.asset.batch.assetType', 'requesterUnit']);
        if (in_array($user->level, ['Admin', 'Sarpras', 'Rektor'], true)) {
            // institution wide operational/reviewer scope
        } elseif (in_array($user->level, ['Kalab', 'Aslab'], true)) {
            $unitIds = \App\Models\Unit::relatedUnitIds($user->unit_id);
            $query->where(fn ($q) => $q->whereIn('owner_unit_id', $unitIds ?: [-1])->orWhereHas('items', fn ($iq) => $iq->whereIn('owner_unit_id', $unitIds ?: [-1])));
        } elseif ($user->level === 'Kaprodi') {
            $query->where('requester_unit_id', $user->unit_id ?? -1);
        } else {
            $query->where('borrower_user_id', $user->id);
        }
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('borrowing_id', 'ilike', '%'.$request->q.'%')->orWhere('borrower_name', 'ilike', '%'.$request->q.'%'));
        }
        if ($request->filled('status')) {
            if ($request->string('status')->value() === 'Terlambat') {
                $query->whereNull('actual_return_date')->whereDate('return_date', '<', now('Asia/Jakarta')->toDateString())
                    ->whereIn('status', ['Aktif', 'Dipinjam', 'Terlambat', 'Proses Pengembalian', 'Perlu Tindak Lanjut']);
            } else {
                $query->where('status', $request->string('status'));
            }
        }
        if ($request->filled('unit_id') && in_array($user->level, ['Admin', 'Sarpras', 'Rektor'], true)) {
            $query->where('requester_unit_id', $request->integer('unit_id'));
        }
        $borrowings = $query->latest()->paginate(15)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        Gate::authorize('create', Borrowing::class);
        $availableAssets = Asset::with(['batch.assetType', 'unit'])->where('status', 'Tersedia')->orderBy('asset_id')->get();
        $units = \App\Models\Unit::orderBy('name')->get();
        $labLocations = \App\Models\Location::orderBy('name')->get();
        $serviceRequests = \App\Models\AssetRequest::with('serviceItems')
            ->where('request_type', 'jasa')
            ->whereNotIn('status', ['Ditolak', 'Dibatalkan'])
            ->latest()
            ->take(40)
            ->get();

        return view('borrowings.create', compact('availableAssets', 'units', 'labLocations', 'serviceRequests'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Borrowing::class);
        $category = $request->input('borrowing_category', 'barang');
        $rules = [
            'borrowing_category' => 'nullable|in:barang,ruangan,jasa',
            'owner_unit_id' => 'nullable|integer|exists:units,id',
            'service_request_id' => 'nullable|integer|exists:asset_requests,id',
                'room_name' => [$category === 'ruangan' ? 'required' : 'nullable', 'string', 'max:255'],
            'borrower_identifier' => 'nullable|string|max:80',
            'borrower_status_label' => 'nullable|string|max:50',
            'borrower_email' => 'nullable|email|max:150',
            'activity_type' => 'nullable|string|max:80',
            'start_time' => 'nullable|string|max:20',
            'end_time' => 'nullable|string|max:20',
            'participant_count' => 'nullable|integer|min:1|max:500',
            'required_devices' => 'nullable|string|max:1000',
            'supervisor_lecturer' => 'nullable|string|max:150',
            'organization_name' => 'required|string|max:255', 'borrower_name' => 'required|string|max:255', 'borrower_phone' => 'required|string|max:40',
            'usage_location' => 'required|string|max:255', 'purpose' => 'required|string|max:5000', 'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date', 'borrower_role' => 'required|in:Dosen,Mahasiswa,Staff,Karyawan',
            'items' => $category === 'barang' ? 'required|array|min:1' : 'nullable|array',
            'items.*.asset_id' => $category === 'barang' ? 'required|integer|distinct|exists:assets,id' : 'nullable|integer|distinct|exists:assets,id',
            'items.*.quantity' => 'nullable|integer|in:1', 'items.*.unit' => 'nullable|string|max:50', 'items.*.note' => 'nullable|string|max:1000',
        ];
        $data = $request->validate($rules);

        [$borrowing, $event] = DB::transaction(function () use ($request, $data, $category) {
            $itemRows = collect($data['items'] ?? [])->filter(fn ($r) => ! empty($r['asset_id']))->values();
            $ids = $itemRows->pluck('asset_id')->map(fn ($id) => (int) $id)->sort()->values();
            $assets = $ids->isNotEmpty()
                ? Asset::with(['batch.assetType', 'unit'])->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id')
                : collect();

            if ($assets->count() !== $ids->count()) {
                throw ValidationException::withMessages(['items' => 'Satu atau lebih aset tidak valid.']);
            }
            foreach ($assets as $asset) {
                if ($asset->status !== 'Tersedia' || $this->hasOverlappingRequest($asset->id, $data['borrow_date'], $data['return_date'])) {
                    throw ValidationException::withMessages(['items' => 'Satu atau lebih aset sudah tidak tersedia pada rentang tanggal tersebut.']);
                }
            }

            if ($category === 'ruangan' && !empty($data['room_name']) && stripos((string) $data['room_name'], 'komputer') === false) {
                $roomConflict = DB::table('borrowing_items')
                    ->join('borrowings', 'borrowings.id', '=', 'borrowing_items.borrowing_id')
                    ->whereNull('borrowings.deleted_at')
                    ->whereIn('borrowings.status', self::ACTIVE_STATUSES)
                    ->where('borrowing_items.item_kind', 'ruangan')
                    ->whereRaw('LOWER(borrowing_items.room_name) = ?', [mb_strtolower(trim($data['room_name']))])
                    ->whereDate('borrowings.borrow_date', '<=', $data['return_date'])
                    ->whereDate('borrowings.return_date', '>=', $data['borrow_date'])
                    ->exists();
                if ($roomConflict) {
                    throw ValidationException::withMessages(['room_name' => "Ruangan {$data['room_name']} sudah terjadwal pada rentang tanggal tersebut."]);
                }
            }

            $user = $request->user();
            $ownerUnitId = ! empty($data['owner_unit_id'])
                ? (int) $data['owner_unit_id']
                : ($assets->first()?->unit_id ?? null);
            $ownerUnitName = $ownerUnitId ? \App\Models\Unit::whereKey($ownerUnitId)->value('name') : null;

            $isLabOwned = $ownerUnitName && stripos($ownerUnitName, 'Laboratorium') !== false;
            $initialStatus = $isLabOwned ? 'Menunggu Persetujuan Kalab/Aslab' : 'Menunggu Pemeriksaan Sarpras';

        $selectedPcs = [];
        $rombelCode = null;
        $sessionGender = null;
        if ($category === 'ruangan' && (stripos((string) ($data['usage_location'] ?? ''), 'komputer') !== false)) {
            $detected = $this->detectRombelAndGender($request->input('rombel_code', $request->user()?->rombel), $data['organization_name'] ?? '');
            $rombelCode = $detected['rombel'];
            $explicitG = $request->input('session_gender');
            $sessionGender = in_array($explicitG, ['L', 'P'], true) ? $explicitG : $detected['gender'];

            $rawPcs = $request->input('selected_pcs', []);
            if (is_string($rawPcs)) {
                $rawPcs = json_decode($rawPcs, true) ?: array_filter(array_map('intval', explode(',', $rawPcs)));
            }
            $selectedPcs = array_values(array_unique(array_filter(array_map('intval', (array) $rawPcs), fn ($n) => $n >= 1 && $n <= 20)));
            sort($selectedPcs);

            $participantCount = (int) ($data['participant_count'] ?? 1);
            if (count($selectedPcs) !== $participantCount) {
                throw ValidationException::withMessages([
                    'selected_pcs' => "Jumlah kursi PC yang dipilih (" . count($selectedPcs) . " PC) harus sama dengan Jumlah Peserta ({$participantCount} orang).",
                ]);
            }

            $eval = $this->evaluateLabKomputerSession(
                $data['borrow_date'],
                $data['start_time'] ?? '08:00',
                $data['end_time'] ?? '12:00',
                $sessionGender
            );

            if ($eval['gender_blocked']) {
                $lockedLabel = $eval['locked_gender'] === 'P' ? 'Perempuan' : 'Laki-laki';
                throw ValidationException::withMessages([
                    'selected_pcs' => "Join Session ditolak: Sesi pada rentang jam tersebut sedang terkunci khusus rombel {$lockedLabel}.",
                ]);
            }

            foreach ($selectedPcs as $pcNum) {
                if (isset($eval['occupied_pcs'][$pcNum])) {
                    throw ValidationException::withMessages([
                        'selected_pcs' => "PC {$pcNum} sudah dipesan oleh {$eval['occupied_pcs'][$pcNum]} pada jam tersebut. Silakan pilih PC lain.",
                    ]);
                }
                if (in_array($pcNum, $eval['maintenance_pcs'], true)) {
                    throw ValidationException::withMessages([
                        'selected_pcs' => "PC {$pcNum} sedang dalam kondisi rusak / maintenance dan tidak dapat dipilih.",
                    ]);
                }
            }
        }

            $borrowing = Borrowing::create([
                'borrower_name' => $data['borrower_name'], 'borrower_role' => $data['borrower_role'], 'borrower_user_id' => $user->id,
                'requester_unit_id' => $user->unit_id, 'requester_unit_snapshot' => $user->unit?->name,
                'owner_unit_id' => $ownerUnitId, 'owner_unit_snapshot' => $ownerUnitName,
                'borrowing_category' => $category,
                'service_request_id' => $data['service_request_id'] ?? null,
                'organization_name' => $data['organization_name'],
                'borrower_phone' => $data['borrower_phone'], 'usage_location' => $data['usage_location'],
                'borrower_identifier' => $data['borrower_identifier'] ?? null,
                'borrower_status_label' => $data['borrower_status_label'] ?? $data['borrower_role'],
                'borrower_email' => $data['borrower_email'] ?? $request->user()?->email,
                'activity_type' => $data['activity_type'] ?? null,
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'participant_count' => $data['participant_count'] ?? null,
                'required_devices' => $data['required_devices'] ?? null,
                'supervisor_lecturer' => $data['supervisor_lecturer'] ?? null,
                'selected_pcs' => !empty($selectedPcs) ? $selectedPcs : null,
                'rombel_code' => $rombelCode,
                'session_gender' => $sessionGender, 'borrow_date' => $data['borrow_date'],
                'return_date' => $data['return_date'], 'purpose' => $data['purpose'], 'status' => $initialStatus,
                'asset_id' => $ids->first() ?? Asset::value('id'),
            ]);

            if ($category === 'ruangan' && ! empty($data['room_name'])) {
                $borrowing->items()->create([
                    'item_kind' => 'ruangan',
                    'asset_id' => null,
                    'asset_code_snapshot' => 'RUANG-LAB',
                    'asset_name_snapshot' => 'Ruangan: ' . trim($data['room_name']),
                    'room_name' => trim($data['room_name']),
                    'owner_unit_id' => $ownerUnitId,
                    'owner_unit_snapshot' => $ownerUnitName,
                    'requested_quantity' => 1, 'approved_quantity' => 1,
                    'handed_over_quantity' => 0, 'returned_quantity' => 0,
                    'unit' => 'Ruangan',
                    'item_note' => 'Peminjaman ruangan laboratorium / fasilitas unit',
                ]);
            } elseif ($category === 'jasa' && $itemRows->isEmpty()) {
                $srvReq = ! empty($data['service_request_id']) ? \App\Models\AssetRequest::with('serviceItems')->find($data['service_request_id']) : null;
                $srvLabel = $srvReq ? ($srvReq->request_id . ' - ' . ($srvReq->serviceItems->first()?->item_name ?? 'Pelaksanaan Jasa')) : 'Slot Pemakaian Terkait Jasa';
                $borrowing->items()->create([
                    'item_kind' => 'jasa',
                    'asset_id' => null,
                    'asset_code_snapshot' => $srvReq?->request_id ?? 'SLOT-JASA',
                    'asset_name_snapshot' => $srvLabel,
                    'room_name' => $data['usage_location'],
                    'owner_unit_id' => $ownerUnitId,
                    'owner_unit_snapshot' => $ownerUnitName,
                    'requested_quantity' => 1, 'approved_quantity' => 1,
                    'handed_over_quantity' => 0, 'returned_quantity' => 0,
                    'unit' => 'Kegiatan',
                    'item_note' => 'Pemakaian fasilitas/aset terkait pengajuan jasa',
                ]);
            }

            foreach ($itemRows as $row) {
                $asset = $assets[(int) $row['asset_id']];
                $borrowing->items()->create([
                    'item_kind' => $category,
                    'asset_id' => $asset->id, 'asset_code_snapshot' => $asset->asset_id, 'asset_name_snapshot' => $asset->batch?->name ?? $asset->name,
                    'owner_unit_id' => $asset->unit_id ?? $ownerUnitId, 'owner_unit_snapshot' => $asset->unit?->name ?? $ownerUnitName, 'requested_quantity' => 1, 'approved_quantity' => 1,
                    'handed_over_quantity' => 0, 'returned_quantity' => 0, 'unit' => $row['unit'] ?? 'unit', 'item_note' => $row['note'] ?? null,
                ]);
            }

            $event = $this->event($borrowing, 'REQUESTED', null, $initialStatus);
            ActivityLog::record('BORROWING_REQUESTED', "Mengajukan peminjaman {$borrowing->borrowing_id} ({$category})", 'borrowings');

            return [$borrowing, $event];
        });
        $this->dispatchBorrowingEmail($event);

        return redirect()->route('borrowings.show', $borrowing)->with('success', "Pengajuan {$borrowing->borrowing_id} berhasil dikirim.");
    }

    private function hasOverlappingRequest(int $assetId, string $from, string $to, ?int $excludeBorrowingId = null): bool
    {
        $query = DB::table('borrowing_items')->join('borrowings', 'borrowings.id', '=', 'borrowing_items.borrowing_id')
            ->where('borrowing_items.asset_id', $assetId)->whereNull('borrowings.deleted_at')
            ->whereIn('borrowings.status', self::ACTIVE_STATUSES)->whereDate('borrowings.borrow_date', '<=', $to)
            ->whereDate('borrowings.return_date', '>=', $from);
        if ($excludeBorrowingId) {
            $query->where('borrowings.id', '<>', $excludeBorrowingId);
        }

        return $query->exists();
    }

    public function review(Request $request, Borrowing $borrowing)
    {
        Gate::authorize('review', $borrowing);
        $data = $request->validate(['decision' => 'required|in:revise,forward', 'notes' => 'required_if:decision,revise|nullable|string|max:3000']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if (! in_array($b->status, ['Menunggu Pemeriksaan Sarpras', 'Diajukan Kembali'], true)) {
                abort(409);
            }
            $from = $b->status;
            if ($data['decision'] === 'revise') {
                $b->status = 'Perlu Perbaikan';
                $b->sarpras_notes = $data['notes'];
                $event = 'RETURNED_FOR_REVISION';
                $to = 'Perlu Perbaikan';
            } else {
                // Null requester unit is treated as cross-unit and requires owner-unit clearance.
                $cross = $b->borrowing_category === 'ruangan' || $b->requester_unit_id === null || ($b->owner_unit_id && $b->owner_unit_id !== $b->requester_unit_id) || $b->items()->where(fn ($q) => $q->whereNull('owner_unit_id')->orWhere('owner_unit_id', '<>', $b->requester_unit_id))->exists();
                $to = $cross ? 'Menunggu Persetujuan Kalab/Aslab' : 'Menunggu Persetujuan Rektor';
                $b->status = $to;
                $b->sarpras_notes = $data['notes'] ?? null;
                $event = 'SARPRAS_FORWARDED';
            }
            $b->sarpras_reviewed_by = $request->user()->id;
            $b->sarpras_reviewed_at = now();
            $b->save();
            $transition = $this->event($b, $event, $from, $b->status, $data['notes'] ?? null);
            ActivityLog::record('BORROWING_REVIEWED', "Sarpras meninjau {$b->borrowing_id}: {$b->status}", 'borrowings');

            return $transition;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Pemeriksaan Sarpras tersimpan.');
    }

    public function updateRequest(Request $request, Borrowing $borrowing)
    {
        $this->authorize('revise', $borrowing);
        $data = $request->validate(['organization_name' => 'required|string|max:255', 'borrower_name' => 'required|string|max:255', 'borrower_phone' => 'required|string|max:40', 'usage_location' => 'required|string|max:255', 'purpose' => 'required|string|max:5000', 'borrow_date' => 'required|date', 'return_date' => 'required|date|after:borrow_date', 'items' => 'required|array|min:1', 'items.*.asset_id' => 'required|integer|distinct|exists:assets,id', 'items.*.quantity' => 'required|integer|in:1', 'items.*.unit' => 'required|string|max:50', 'items.*.note' => 'nullable|string|max:1000']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            $old = $b->status;
            $ids = collect($data['items'])->pluck('asset_id')->map(fn ($id) => (int) $id)->sort()->values();
            $assets = Asset::with(['batch', 'unit'])->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($assets as $asset) {
                if ($asset->status !== 'Tersedia' || $this->hasOverlappingRequest($asset->id, $data['borrow_date'], $data['return_date'], $b->id)) {
                    throw ValidationException::withMessages(['items' => 'Aset tidak tersedia.']);
                }
            }
            $b->fill(collect($data)->except('items')->all());
            $b->asset_id = $ids->first();
            $b->requester_unit_id = $request->user()->unit_id;
            $b->requester_unit_snapshot = $request->user()->unit?->name;
            $b->status = 'Diajukan Kembali';
            $b->save();
            $b->items()->delete();
            foreach ($data['items'] as $row) {
                $a = $assets[(int) $row['asset_id']];
                $b->items()->create(['asset_id' => $a->id, 'asset_code_snapshot' => $a->asset_id, 'asset_name_snapshot' => $a->batch?->name ?? $a->name, 'owner_unit_id' => $a->unit_id, 'owner_unit_snapshot' => $a->unit?->name, 'requested_quantity' => 1, 'approved_quantity' => 1, 'unit' => $row['unit'], 'item_note' => $row['note'] ?? null]);
            }
            $event = $this->event($b, 'RESUBMITTED', $old, $b->status);
            ActivityLog::record('BORROWING_RESUBMITTED', "Memperbaiki pengajuan {$b->borrowing_id}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Perbaikan pengajuan berhasil dikirim.');
    }

    public function approveCrossUnit(Request $request, Borrowing $borrowing)
    {
        $this->authorize('approveCrossUnit', $borrowing);
        $actor = $request->user();
        $event = DB::transaction(function () use ($actor, $borrowing) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if (! in_array($b->status, ['Menunggu Persetujuan Kalab/Aslab', 'Diverifikasi Aslab (Menunggu Kalab)', 'Disetujui Kalab (Menunggu Aslab)'], true)) {
                abort(409);
            }
            $old = $b->status;
            $ownerLabel = $b->owner_unit_snapshot ?? ($b->items()->whereNotNull('owner_unit_snapshot')->value('owner_unit_snapshot') ?? '');
            $isLabOwned = stripos($ownerLabel, 'Laboratorium') !== false;

            if ($actor->level === 'Aslab') {
                if ($b->aslab_approved_at) {
                    abort(409, 'Permohonan ini sudah diverifikasi oleh Aslab.');
                }
                $b->aslab_approved_by = $actor->id;
                $b->aslab_approved_at = now();
                $bothApproved = (bool) $b->kalab_approved_at;
                $b->status = $bothApproved
                    ? ($isLabOwned ? 'Disetujui' : 'Menunggu Persetujuan Rektor')
                    : 'Diverifikasi Aslab (Menunggu Kalab)';
                $b->save();

                $event = $this->event($b, $bothApproved ? 'LAB_APPROVED' : 'ASLAB_VERIFIED', $old, $b->status, 'Diverifikasi Asisten Laboratorium (' . $actor->name . ').');
                ActivityLog::record('BORROWING_ASLAB_VERIFIED', "Aslab ({$actor->name}) menyetujui {$b->borrowing_id}", 'borrowings');
                return $event;
            }

            if ($b->kalab_approved_at && $actor->level === 'Kalab') {
                abort(409, 'Permohonan ini sudah disahkan oleh Kepala Laboratorium.');
            }
            $b->kalab_approved_by = $actor->id;
            $b->kalab_approved_at = now();
            $bothApproved = (bool) $b->aslab_approved_at;
            $b->status = $bothApproved
                ? ($isLabOwned ? 'Disetujui' : 'Menunggu Persetujuan Rektor')
                : 'Disetujui Kalab (Menunggu Aslab)';

            $b->save();
            $event = $this->event($b, $bothApproved ? 'LAB_APPROVED' : 'KALAB_CLEARED', $old, $b->status, 'Disahkan Kepala Laboratorium (' . $actor->name . ').');
            ActivityLog::record('BORROWING_KALAB_CLEARED', "Kepala Lab ({$actor->name}) menyetujui {$b->borrowing_id}", 'borrowings');

            return $event;
        });

        if (method_exists($this, 'upsertDocument')) {
            try {
                $this->upsertDocument($borrowing->fresh(), 'form');
            } catch (\Throwable $e) {}
        }

        $this->dispatchBorrowingEmail($event);

        if ($event->to_status === 'Diverifikasi Aslab (Menunggu Kalab)') {
            return back()->with('success', 'Persetujuan Aslab tersimpan; menunggu pengesahan Kepala Laboratorium.');
        }
        if ($event->to_status === 'Disetujui Kalab (Menunggu Aslab)') {
            return back()->with('success', 'Persetujuan Kepala Laboratorium tersimpan; menunggu verifikasi Asisten Laboratorium.');
        }

        return back()->with('success', $event->to_status === 'Disetujui'
            ? 'Peminjaman resmi disetujui oleh Aslab dan Kepala Laboratorium.'
            : 'Persetujuan Kalab / Aslab tersimpan; pengajuan diteruskan kepada Rektor.');
    }

    public function rejectCrossUnit(Request $request, Borrowing $borrowing)
    {
        $this->authorize('rejectCrossUnit', $borrowing);
        $data = $request->validate(['kalab_rejection_notes' => 'required|string|max:2000']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            $from = $b->status;
            $b->status = 'Ditolak';
            $b->kalab_approved_by = $request->user()->id;
            $b->kalab_approved_at = now();
            $b->kalab_rejection_notes = $data['kalab_rejection_notes'];
            $b->save();
            $event = $this->event($b, 'KALAB_REJECTED', $from, $b->status, $data['kalab_rejection_notes']);
            ActivityLog::record('BORROWING_KALAB_REJECTED', "Kalab menolak {$b->borrowing_id}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Pengajuan lintas-unit ditolak.');
    }

    public function approve(Request $request, Borrowing $borrowing)
    {
        $this->authorize('approve', $borrowing);
        $data = $request->validate(['decision' => 'required|in:approve,reject', 'notes' => 'required_if:decision,reject|nullable|string|max:2000']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if ($b->status !== 'Menunggu Persetujuan Rektor') {
                abort(409);
            }$from = $b->status;
            $b->rektor_approved_by = $request->user()->id;
            $b->rektor_approved_at = now();
            $b->rektor_rejection_notes = $data['notes'] ?? null;
            $b->status = $data['decision'] === 'approve' ? 'Disetujui' : 'Ditolak';
            $b->save();
            $event = $this->event($b, $data['decision'] === 'approve' ? 'REKTOR_APPROVED' : 'REKTOR_REJECTED', $from, $b->status, $data['notes'] ?? null);
            ActivityLog::record($data['decision'] === 'approve' ? 'BORROWING_APPROVED' : 'BORROWING_REJECTED', "Rektor {$data['decision']} {$b->borrowing_id}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Keputusan Rektor tersimpan.');
    }

    public function handover(Request $request, Borrowing $borrowing)
    {
        $this->authorize('handover', $borrowing);
        $data = $request->validate(['items' => 'required|array|min:1', 'items.*.condition' => 'required|in:B,RR,RB', 'items.*.note' => 'nullable|string|max:1000', 'guarantee_description' => 'nullable|string|max:255']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::with('items')->whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if (! in_array($b->status, ['Disetujui', 'Menunggu Serah Terima'], true)) {
                abort(409);
            }$expected = $b->items->pluck('id')->map(fn ($id) => (string) $id)->sort()->values()->all();
            $submitted = collect(array_keys($data['items']))->map(fn ($id) => (string) $id)->sort()->values()->all();
            if ($expected !== $submitted) {
                throw ValidationException::withMessages(['items' => 'Daftar aset serah terima harus sama persis dengan pengajuan.']);
            }$assetIds = $b->items->pluck('asset_id')->sort()->values();
            $assets = Asset::whereIn('id', $assetIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($b->items as $item) {
                $a = $assets[$item->asset_id] ?? null;
                if (! $a || $a->status !== 'Tersedia' || $this->hasOverlappingRequest($a->id, $b->borrow_date->toDateString(), $b->return_date->toDateString(), $b->id)) {
                    throw ValidationException::withMessages(['items' => 'Aset tidak lagi tersedia untuk diserahterimakan.']);
                }$row = $data['items'][$item->id] ?? null;
                if (! $row) {
                    throw ValidationException::withMessages(['items' => 'Kondisi wajib diisi untuk setiap aset.']);
                }$item->update(['handed_over_quantity' => 1, 'handover_condition' => $row['condition'], 'handover_note' => $row['note'] ?? null]);
                $a->update(['status' => 'Dipinjam']);
            }
            $from = $b->status;
            $b->status = 'Dipinjam';
            $b->handed_over_by = $request->user()->id;
            $b->handed_over_at = now();
            $b->guarantee_description = $data['guarantee_description'] ?? null;
            $b->save();
            $event = $this->event($b, 'HANDED_OVER', $from, $b->status);
            ActivityLog::record('BORROWING_HANDED_OVER', "Serah terima aset {$b->borrowing_id}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Serah terima fisik tercatat.');
    }

    public function returnAsset(Request $request, Borrowing $borrowing)
    {
        $this->authorize('receiveReturn', $borrowing);
        $data = $request->validate(['items' => 'required|array|min:1', 'items.*.quantity' => 'required|integer|min:0|max:1', 'items.*.lost' => 'nullable|boolean', 'items.*.condition' => 'required|in:B,RR,RB', 'items.*.notes' => 'nullable|string|max:1000', 'overall_status' => 'required|in:Baik dan Lengkap,Terdapat Kerusakan,Terdapat Kehilangan', 'condition_notes' => 'required_if:overall_status,Terdapat Kerusakan|required_if:overall_status,Terdapat Kehilangan|nullable|string|max:3000', 'guarantee_returned' => 'nullable|boolean']);
        $event = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::with('items')->whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            $knownIds = $b->items->pluck('id')->map(fn ($id) => (string) $id)->all();
            $submittedIds = collect(array_keys($data['items']))->map(fn ($id) => (string) $id)->all();
            if (array_diff($submittedIds, $knownIds)) {
                throw ValidationException::withMessages(['items' => 'Item pengembalian tidak termasuk dalam peminjaman ini.']);
            }$assetIds = $b->items->pluck('asset_id')->sort()->values();
            $assets = Asset::whereIn('id', $assetIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $ret = $b->returns()->create(['received_by' => $request->user()->id, 'returned_at' => now(), 'overall_status' => $data['overall_status'], 'condition_notes' => $data['condition_notes'] ?? null, 'guarantee_returned' => $data['guarantee_returned'] ?? null]);
            foreach ($b->items as $item) {
                $row = $data['items'][$item->id] ?? null;
                if (! $row) {
                    continue;
                }$qty = (int) $row['quantity'];
                $lost = ! empty($row['lost']) ? 1 : 0;
                $remaining = max(0, $item->handed_over_quantity - $item->returned_quantity - $item->lost_quantity);
                if ($qty + $lost > $remaining) {
                    throw ValidationException::withMessages(["items.{$item->id}.quantity" => 'Jumlah kembali/hilang melebihi jumlah yang diserahkan.']);
                }if ($lost && $data['overall_status'] !== 'Terdapat Kehilangan') {
                    throw ValidationException::withMessages(['overall_status' => 'Pilih status kehilangan untuk aset yang tidak ditemukan.']);
                }if (! $qty && ! $lost) {
                    continue;
                }$ret->items()->create(['borrowing_item_id' => $item->id, 'quantity_returned' => $qty, 'quantity_lost' => $lost, 'condition' => $row['condition'], 'notes' => $row['notes'] ?? null]);
                $item->increment('returned_quantity', $qty);
                $item->increment('lost_quantity', $lost);
                $a = $assets[$item->asset_id];
                if ($item->fresh()->returned_quantity + $item->fresh()->lost_quantity >= $item->handed_over_quantity) {
                    $a->update(['status' => $lost ? 'Maintenance' : ($row['condition'] === 'B' ? 'Tersedia' : 'Maintenance'), 'condition' => match ($row['condition']) {
                        'B' => 'Baik','RR' => 'Rusak Ringan','RB' => 'Rusak Berat'
                    }]);
                }
            }
            $allAccounted = $b->items()->whereRaw('(returned_quantity + lost_quantity) < handed_over_quantity')->doesntExist();
            $hasReturnIssue = $b->returns()->whereIn('overall_status', ['Terdapat Kerusakan', 'Terdapat Kehilangan'])->exists();
            $old = $b->status;
            $b->actual_return_date = $allAccounted ? now()->toDateString() : null;
            $b->guarantee_returned = $data['guarantee_returned'] ?? $b->guarantee_returned;
            if ($hasReturnIssue && $b->borrower_role !== 'Mahasiswa') {
                $b->academic_sanction_required = false;
            }if (! $allAccounted) {
                $b->status = 'Proses Pengembalian';
            } elseif ($hasReturnIssue) {
                $b->status = 'Perlu Tindak Lanjut';
            } else {
                $b->status = 'Selesai';
            }$b->save();
            $event = $this->event($b, 'ASSETS_RETURNED', $old, $b->status, $data['condition_notes'] ?? null);
            ActivityLog::record('BORROWING_RETURNED', "Pengembalian aset {$b->borrowing_id}: {$b->status}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Pengembalian aset tercatat.');
    }

    public function recordCompensation(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate(['required' => 'required|boolean', 'amount' => 'nullable|numeric|min:0|max:999999999999.99', 'status' => 'required|in:Belum Dibayar,Dibayar,Tidak Dikenakan']);
        if ($data['required'] && $data['amount'] === null) {
            throw ValidationException::withMessages(['amount' => 'Nilai ganti rugi wajib diisi.']);
        }
        [$event, $closedEvent] = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('compensation', $b);
            $update = ['compensation_required' => $data['required'], 'compensation_amount' => $data['required'] ? $data['amount'] : 0, 'compensation_set_by' => $request->user()->id, 'compensation_set_at' => now(), 'compensation_status' => $data['required'] ? $data['status'] : 'Tidak Dikenakan'];
            if ($b->borrower_role !== 'Mahasiswa') {
                $update['academic_sanction_required'] = false;
            }$old = $b->status;
            $b->update($update);
            $event = $this->event($b, 'COMPENSATION_DECIDED', $old, $b->status);
            ActivityLog::record('BORROWING_COMPENSATION_DECIDED', "Keputusan ganti rugi {$b->borrowing_id}", 'borrowings');
            $closedEvent = $this->tryComplete($b);

            return [$event, $closedEvent];
        });
        $this->dispatchBorrowingEmail($closedEvent ?? $event);

        return back()->with('success', 'Keputusan ganti rugi dicatat.');
    }

    public function recordSanction(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate(['required' => 'required|boolean', 'notes' => 'nullable|string|max:3000', 'status' => 'required|in:Menunggu,Diproses,Selesai,Tidak Dikenakan']);
        [$event, $closedEvent] = DB::transaction(function () use ($request, $borrowing, $data) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('academicSanction', $b);
            $old = $b->status;
            $b->update(['academic_sanction_required' => $data['required'], 'academic_sanction_notes' => $data['notes'] ?? null, 'academic_sanction_recorded_by' => $request->user()->id, 'academic_sanction_recorded_at' => now(), 'academic_sanction_status' => $data['required'] ? $data['status'] : 'Tidak Dikenakan']);
            $event = $this->event($b, 'ACADEMIC_SANCTION_UPDATED', $old, $b->status);
            ActivityLog::record('BORROWING_SANCTION_UPDATED', "Pembaruan sanksi akademik {$b->borrowing_id}", 'borrowings');
            $closedEvent = $this->tryComplete($b);

            return [$event, $closedEvent];
        });
        $this->dispatchBorrowingEmail($closedEvent ?? $event);

        return back()->with('success', 'Catatan sanksi akademik disimpan.');
    }

    private function tryComplete(Borrowing $b): ?BorrowingEvent
    {
        $b->refresh();
        if ($b->status !== 'Perlu Tindak Lanjut') {
            return null;
        }
        $compDone = $b->compensation_required === false || $b->compensation_status === 'Dibayar' || $b->compensation_status === 'Tidak Dikenakan';
        $sanctionDone = $b->academic_sanction_required === false || $b->academic_sanction_status === 'Selesai' || $b->academic_sanction_status === 'Tidak Dikenakan';
        if ($compDone && $sanctionDone && $b->items()->whereRaw('(returned_quantity + lost_quantity) < handed_over_quantity')->doesntExist()) {
            $old = $b->status;
            $b->update(['status' => 'Selesai']);
            $event = $this->event($b, 'CLOSED', $old, 'Selesai');
            ActivityLog::record('BORROWING_CLOSED', "Menyelesaikan peminjaman {$b->borrowing_id}", 'borrowings');

            return $event;
        }

        return null;
    }

    public function cancel(Borrowing $borrowing)
    {
        $event = DB::transaction(function () use ($borrowing) {
            $b = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('cancel', $b);
            $old = $b->status;
            $b->update(['status' => 'Dibatalkan']);
            $event = $this->event($b, 'CANCELLED', $old, 'Dibatalkan');
            ActivityLog::record('BORROWING_CANCELLED', "Pemohon membatalkan {$b->borrowing_id}", 'borrowings');

            return $event;
        });
        $this->dispatchBorrowingEmail($event);

        return back()->with('success', 'Pengajuan dibatalkan.');
    }

    public function document(Borrowing $borrowing, string $type)
    {
        $this->authorize('view', $borrowing);
        abort_unless(in_array($type, ['form', 'handover', 'return'], true), 404);
        $borrowing->load(['items.asset.batch.assetType', 'items.asset.unit', 'requesterUnit', 'returns.items', 'rektorApprover', 'events']);
        $view = 'borrowings.pdf.'.$type;
        $kopPath = public_path('assets/kop-surat-stti-asli.jpg');
        abort_unless(is_file($kopPath), 500, 'Kop surat STTI tidak tersedia.');
        $kop = 'data:image/jpeg;base64,'.base64_encode(file_get_contents($kopPath));
        $contents = Pdf::loadView($view, ['borrowing' => $borrowing, 'kop' => $kop])->setPaper('a4', 'portrait')->output();
        $generatedAt = now();
        $safeBorrowingId = preg_replace('/[^A-Za-z0-9._-]/', '_', $borrowing->borrowing_id);
        $fileName = $safeBorrowingId.'-'.$type.'-'.$generatedAt->format('YmdHis').'-'.Str::random(6).'.pdf';
        $path = 'borrowings/'.$borrowing->id.'/'.$fileName;
        abort_unless(Storage::disk('local')->put($path, $contents), 500, 'PDF tidak dapat diarsipkan.');
        $borrowing->documents()->where('document_type', $type)->delete();
        $borrowing->documents()->create(['generated_by' => auth()->id(), 'document_type' => $type, 'storage_path' => $path, 'sha256' => hash('sha256', $contents), 'generated_at' => $generatedAt]);
        ActivityLog::record('BORROWING_DOCUMENT_GENERATED', "Membuat dokumen {$type} {$borrowing->borrowing_id}", 'borrowings');

        return response($contents, 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="'.$fileName.'"']);
    }

    public function downloadDocument(\App\Models\BorrowingDocument $borrowingDocument)
    {
        $borrowingDocument->loadMissing('borrowing');
        abort_unless($borrowingDocument->borrowing, 404);
        $this->authorize('view', $borrowingDocument->borrowing);
        if ($borrowingDocument->borrowing->borrowing_category === 'ruangan' && ! in_array(auth()->user()?->level, ['Admin', 'Sarpras', 'Kalab', 'Aslab'], true)) {
            abort(403, 'Dokumen permohonan peminjaman ruangan laboratorium hanya diterima dan dapat diunduh oleh Asisten Laboratorium dan Kepala Laboratorium.');
        }
        abort_unless(Str::startsWith($borrowingDocument->storage_path, 'borrowings/'.$borrowingDocument->borrowing_id.'/'), 404);
        abort_unless(Storage::disk('local')->exists($borrowingDocument->storage_path), 404);

        return Storage::disk('local')->download($borrowingDocument->storage_path, basename($borrowingDocument->storage_path), ['Content-Type' => 'application/pdf']);
    }

    public function show(Borrowing $borrowing)
    {
        $this->authorize('view', $borrowing);
        $borrowing->load(['asset.batch.assetType', 'asset.unit', 'items.asset.batch.assetType', 'items.asset.unit', 'approver', 'kalabApprover', 'rektorApprover', 'events.actor', 'returns.items.borrowingItem', 'requesterUnit', 'requester', 'documents']);
        $availableAssets = Asset::with(['batch', 'unit'])->where('status', 'Tersedia')->orderBy('asset_id')->get();

        return view('borrowings.show', compact('borrowing', 'availableAssets'));
    }

    public function destroy(Borrowing $borrowing)
    {
        $this->authorize('delete', $borrowing);
        abort_unless(in_array($borrowing->status, ['Dibatalkan', 'Ditolak'], true), 409);
        $borrowing->delete();
        ActivityLog::record('BORROWING_ARCHIVED', "Mengarsipkan pengajuan {$borrowing->borrowing_id}", 'borrowings');

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman diarsipkan.');
    }

    private function dispatchBorrowingEmail(BorrowingEvent $event): void
    {
        $event = BorrowingEvent::with(['borrowing.items', 'borrowing.requesterUnit', 'borrowing.requester'])->find($event->id);
        if ($event?->borrowing) {
            app(RoleEmailDispatcher::class)->borrowingTransition($event->borrowing, $event);
        }
    }

    private function event(Borrowing $b, string $event, ?string $from, ?string $to, ?string $notes = null): BorrowingEvent
    {
        return BorrowingEvent::create(['borrowing_id' => $b->id, 'actor_id' => auth()->id(), 'event' => $event, 'from_status' => $from, 'to_status' => $to, 'notes' => $notes, 'created_at' => now()]);
    }

    private function detectRombelAndGender(?string $rombelInput, ?string $orgText = null): array
    {
        $raw = strtoupper(trim((string) ($rombelInput ?: '')));
        if ($raw === '' && $orgText && preg_match('/\b([A-Z]{2,4}[\-\s]?\d{2,4}[AB])\b/i', $orgText, $m)) {
            $raw = strtoupper(str_replace([' ', '-'], '', $m[1]));
        } else {
            $raw = str_replace([' ', '-'], '', $raw);
        }

        $gender = null;
        if ($raw !== '') {
            if (str_ends_with($raw, 'A')) {
                $gender = 'L';
            } elseif (str_ends_with($raw, 'B')) {
                $gender = 'P';
            }
        }

        return ['rombel' => $raw ?: null, 'gender' => $gender];
    }

    private function evaluateLabKomputerSession(string $date, string $startTime, string $endTime, ?string $reqGender): array
    {
        $activeStatuses = ['Menunggu Persetujuan', 'Menunggu Persetujuan Kalab/Aslab', 'Disetujui', 'Menunggu Serah Terima', 'Dipinjam', 'Aktif'];

        $overlaps = Borrowing::query()
            ->where('borrowing_category', 'ruangan')
            ->whereDate('borrow_date', $date)
            ->whereIn('status', $activeStatuses)
            ->where(function ($q) {
                $q->where('usage_location', 'ILIKE', '%komputer%')
                  ->orWhere('usage_location', 'ILIKE', '%labkom%')
                  ->orWhereHas('ownerUnit', fn ($u) => $u->where('name', 'ILIKE', '%komputer%'))
                  ->orWhereHas('items', fn ($it) => $it->where('asset_name_snapshot', 'ILIKE', '%komputer%'));
            })
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereRaw("COALESCE(NULLIF(start_time, ''), '00:00') < ?", [$endTime])
                  ->whereRaw("COALESCE(NULLIF(end_time, ''), '23:59') > ?", [$startTime]);
            })
            ->orderBy('id')
            ->get();

        $maintenancePcs = [];
        $brokenAssets = Asset::with('batch')
            ->where('location', 'ILIKE', '%komputer%')
            ->whereIn('condition', ['Rusak Ringan', 'Rusak Berat', 'Perbaikan', 'Maintenance'])
            ->get();
        foreach ($brokenAssets as $assetRow) {
            $assetName = ($assetRow->batch?->name ?? '') . ' ' . ($assetRow->asset_code ?? '') . ' ' . ($assetRow->notes ?? '');
            if (preg_match('/\bPC[\s\-_#]*0*(\d{1,2})\b/i', (string) $assetName, $m)) {
                $num = (int) $m[1];
                if ($num >= 1 && $num <= 20) {
                    $maintenancePcs[] = $num;
                }
            }
        }
        $maintenancePcs = array_values(array_unique($maintenancePcs));

        $occupiedMap = [];
        $lockedGender = null;
        $activeSessions = [];

        foreach ($overlaps as $b) {
            if (! $lockedGender && in_array($b->session_gender, ['L', 'P'], true)) {
                $lockedGender = $b->session_gender;
            }
            $pcs = is_array($b->selected_pcs) ? array_map('intval', $b->selected_pcs) : [];
            $label = $b->rombel_code ?: $b->borrower_name;
            foreach ($pcs as $pcNum) {
                if ($pcNum >= 1 && $pcNum <= 20) {
                    $occupiedMap[$pcNum] = $label;
                }
            }
            $activeSessions[] = [
                'borrowing_id' => $b->borrowing_id,
                'rombel' => $label,
                'gender' => $b->session_gender,
                'time' => ($b->start_time ?: '08:00') . ' - ' . ($b->end_time ?: '12:00'),
                'pcs' => $pcs,
            ];
        }

        $genderBlocked = ($lockedGender !== null && $reqGender !== null && $lockedGender !== $reqGender);
        $usedCount = count($occupiedMap);
        $availableCount = max(0, 20 - count(array_unique(array_merge(array_keys($occupiedMap), $maintenancePcs))));

        return [
            'locked_gender' => $lockedGender,
            'gender_blocked' => $genderBlocked,
            'occupied_pcs' => $occupiedMap,
            'maintenance_pcs' => $maintenancePcs,
            'used_count' => $usedCount,
            'available_count' => $availableCount,
            'active_sessions' => $activeSessions,
        ];
    }

    public function labAvailability(Request $request)
    {
        $date = (string) $request->query('date', now('Asia/Jakarta')->toDateString());
        $startTime = (string) $request->query('start_time', '08:00');
        $endTime = (string) $request->query('end_time', '12:00');
        $rombelInput = (string) $request->query('rombel', $request->user()?->rombel ?? '');
        $explicitGender = $request->query('gender');

        $detected = $this->detectRombelAndGender($rombelInput, $request->user()?->unit?->name);
        $reqGender = in_array($explicitGender, ['L', 'P'], true) ? $explicitGender : $detected['gender'];

        $eval = $this->evaluateLabKomputerSession($date, $startTime, $endTime, $reqGender);

        return response()->json(array_merge($eval, [
            'detected_rombel' => $detected['rombel'],
            'detected_gender' => $reqGender,
        ]));
    }
}

