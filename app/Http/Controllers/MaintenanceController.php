<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\MaintenanceAttachment;
use App\Models\MaintenanceCostItem;
use App\Models\MaintenanceIncident;
use App\Models\MaintenanceLog;
use App\Models\User;
use App\Notifications\MaintenanceEmergencyActivated;
use App\Services\RoleEmailDispatcher;
use App\Support\AssetSensitiveData;
use App\Support\NotificationDeduplicator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = $this->scopeTicketsToUser(Maintenance::with(['asset.batch.assetType', 'recorder', 'verifier']), $user);
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $maintenances = $query->latest()->paginate(10);
        $statsQuery = $this->scopeTicketsToUser(Maintenance::query(), $user);
        $stats = [
            'menunggu_verifikasi' => (clone $statsQuery)->whereIn('status', ['Menunggu Verifikasi', 'Menunggu Konfirmasi Unit'])->count(),
            'dalam_proses' => (clone $statsQuery)->whereIn('status', ['Diterima', 'Terkonfirmasi', 'Respons Diaktifkan', 'Dalam Proses', 'Dalam Penanganan', 'Menunggu Komponen'])->count(),
            'selesai' => (clone $statsQuery)->where('status', 'Selesai')->count(),
        ];
        $emergencyNotifications = $user->level === 'Tim Pemeliharaan'
            ? $user->unreadNotifications()->where('type', MaintenanceEmergencyActivated::class)->latest()->limit(5)->get()
            : collect();

        return view('maintenances.index', compact('maintenances', 'stats', 'emergencyNotifications'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $assetsQuery = Asset::with(['batch.assetType', 'unit'])->whereHas('batch');
        if (! in_array($user->level, ['Admin', 'Sarpras'], true)) {
            abort_unless($user->unit_id, 403);
            $assetsQuery->where('unit_id', $user->unit_id);
        }
        $assets = $assetsQuery->get()->groupBy(fn ($asset) => $asset->batch->assetType->name ?? 'Tanpa Kategori');
        $maintenanceTypes = ['Preventif', 'Kuratif', 'Emergensi'];
        $preselectedAssetId = $request->query('asset_id');

        return view('maintenances.create', compact('assets', 'maintenanceTypes', 'preselectedAssetId'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Maintenance::class);
        $data = $request->validate([
            'asset_id' => 'required|integer|exists:assets,id',
            'type' => 'required|in:Preventif,Kuratif,Emergensi',
            'maintenance_date' => 'required|date',
            'description' => 'required|string|max:10000',
            'technician' => 'nullable|string|max:255',
            'incident.detected_at' => 'required_if:type,Emergensi|nullable|date|before_or_equal:now',
            'incident.location' => 'nullable|string|max:255',
            'incident.chronology' => 'required_if:type,Emergensi|nullable|string|max:10000',
            'incident.condition' => 'nullable|string|max:255',
            'incident.operational_impact' => 'nullable|string|max:5000',
            'incident.urgency' => 'required_if:type,Emergensi|nullable|in:Rendah,Sedang,Tinggi,Kritis',
        ]);

        [$maintenance, $transitionId] = DB::transaction(function () use ($request, $data) {
            $asset = Asset::whereKey($data['asset_id'])->lockForUpdate()->firstOrFail();
            $this->authorizeAssetReport($request->user(), $asset);
            $isEmergency = $data['type'] === 'Emergensi';
            $maintenance = Maintenance::create([
                'asset_id' => $asset->id,
                'type' => $data['type'],
                'maintenance_date' => $data['maintenance_date'],
                'description' => $data['description'],
                'technician' => $data['technician'] ?? $request->user()->name,
                'recorded_by' => $request->user()->id,
                'status' => $isEmergency ? 'Menunggu Konfirmasi Unit' : 'Menunggu Verifikasi',
                'cost' => 0,
            ]);
            if ($isEmergency) {
                $maintenance->incident()->create([
                    'detected_at' => $data['incident']['detected_at'],
                    'location' => $data['incident']['location'] ?? $asset->location,
                    'chronology' => $data['incident']['chronology'],
                    'incident_condition' => $data['incident']['condition'] ?? null,
                    'operational_impact' => $data['incident']['operational_impact'] ?? null,
                    'urgency' => $data['incident']['urgency'],
                ]);
            }

            $transitionId = MaintenanceLog::query()->where('maintenance_id', $maintenance->id)->latest('id')->value('id');

            return [$maintenance, $transitionId];
        });
        app(RoleEmailDispatcher::class)->maintenanceTransition($maintenance, 'created', (string) $transitionId);
        ActivityLog::record('MAINTENANCE_CREATED', "Membuat tiket {$maintenance->maintenance_id} ({$maintenance->type})", 'maintenance');

        return redirect()->route('maintenances.show', $maintenance)->with('success', 'Laporan pemeliharaan berhasil dibuat.');
    }

    public function verify(Request $request, Maintenance $maintenance)
    {
        $this->authorize('verify', $maintenance);
        $data = $request->validate([
            'decision' => 'sometimes|in:Diterima,Ditolak',
            'verification_notes' => 'nullable|string|max:1000',
        ]);
        $data['decision'] = $data['decision'] ?? 'Diterima';
        $transitionId = DB::transaction(function () use ($request, $maintenance, $data) {
            $ticket = Maintenance::whereKey($maintenance->id)->lockForUpdate()->firstOrFail();
            $this->authorize('verify', $ticket);
            $asset = Asset::whereKey($ticket->asset_id)->lockForUpdate()->firstOrFail();
            if ($data['decision'] === 'Diterima' && $asset->status === 'Dipinjam') {
                throw ValidationException::withMessages(['status' => 'Aset sedang dipinjam dan belum dapat masuk pemeliharaan.']);
            }
            if ($data['decision'] === 'Diterima' && Maintenance::where('asset_id', $asset->id)
                ->whereKeyNot($ticket->id)->whereIn('status', ['Diterima', 'Dalam Proses', 'Menunggu Komponen', 'Terkonfirmasi', 'Respons Diaktifkan', 'Dalam Penanganan', 'Laporan Menunggu Review Ketua STTI'])->exists()) {
                throw ValidationException::withMessages(['status' => 'Aset masih memiliki tiket pemeliharaan aktif.']);
            }
            $ticket->update([
                'status' => $data['decision'], 'verified_by' => $request->user()->id,
                'verified_at' => now(), 'verification_notes' => $data['verification_notes'] ?? null,
            ]);
            if ($data['decision'] === 'Diterima' && $asset->status === 'Tersedia') {
                $asset->update(['status' => 'Maintenance']);
            }
            return MaintenanceLog::query()->where('maintenance_id', $ticket->id)->latest('id')->value('id');
        });
        $maintenance->refresh();
        app(RoleEmailDispatcher::class)->maintenanceTransition($maintenance, 'verified', (string) $transitionId);
        ActivityLog::record('MAINTENANCE_VERIFIED', "{$maintenance->maintenance_id}: {$data['decision']}", 'maintenance');

        return redirect()->route('maintenances.show', $maintenance)->with('success', 'Keputusan verifikasi tersimpan.');
    }

    public function confirmEmergency(Request $request, Maintenance $maintenance)
    {
        $this->authorize('confirmEmergency', $maintenance);
        $data = $request->validate(['notes' => 'nullable|string|max:2000', 'secure_area' => 'required|boolean']);
        $transitionId = DB::transaction(function () use ($request, $maintenance, $data) {
            $ticket = Maintenance::whereKey($maintenance->id)->lockForUpdate()->firstOrFail();
            $this->authorize('confirmEmergency', $ticket);
            $ticket->incident()->updateOrCreate([], [
                'unit_confirmed_by' => $request->user()->id,
                'unit_confirmed_at' => now(),
                'area_secured' => (bool) $data['secure_area'],
                'unit_confirmation_notes' => trim(($data['secure_area'] ? 'Area diamankan. ' : 'Area belum diamankan. ').($data['notes'] ?? '')),
            ]);
            $ticket->update(['status' => 'Terkonfirmasi']);
            return MaintenanceLog::query()->where('maintenance_id', $ticket->id)->latest('id')->value('id');
        });
        $maintenance->refresh();
        app(RoleEmailDispatcher::class)->maintenanceTransition($maintenance, 'emergency_confirmed', (string) $transitionId);
        ActivityLog::record('MAINTENANCE_EMERGENCY_CONFIRMED', "Konfirmasi unit untuk {$maintenance->maintenance_id}", 'maintenance');

        return back()->with('success', 'Insiden terkonfirmasi dan diteruskan ke Sarpras.');
    }

    public function activateEmergency(Request $request, Maintenance $maintenance)
    {
        $this->authorize('activateEmergency', $maintenance);
        $data = $request->validate([
            'priority' => 'required|in:Rendah,Sedang,Tinggi,Kritis',
            'vendor_name' => 'nullable|string|max:255', 'vendor_contact' => 'nullable|string|max:255',
        ]);
        [$ticketId, $transitionId] = DB::transaction(function () use ($request, $maintenance, $data) {
            $ticket = Maintenance::whereKey($maintenance->id)->lockForUpdate()->firstOrFail();
            $this->authorize('activateEmergency', $ticket);
            $asset = Asset::whereKey($ticket->asset_id)->lockForUpdate()->firstOrFail();
            $ticket->incident()->updateOrCreate([], $data + [
                'emergency_activated_by' => $request->user()->id,
                'emergency_activated_at' => now(),
            ]);
            $ticket->update(['status' => 'Respons Diaktifkan']);
            if ($asset->status === 'Tersedia') {
                $asset->update(['status' => 'Maintenance']);
            }
            $transitionId = MaintenanceLog::query()->where('maintenance_id', $ticket->id)->latest('id')->value('id');
            return [$ticket->id, $transitionId];
        });
        $ticket = Maintenance::with(['asset.unit', 'incident'])->findOrFail($ticketId);
        $dispatcher = app(RoleEmailDispatcher::class);
        $dispatcher->maintenanceTransition($ticket, 'emergency_activated', (string) $transitionId);
        $deduplicator = app(NotificationDeduplicator::class);
        $eligibleTeam = User::query()->where('level', 'Tim Pemeliharaan')->where('status', 'Aktif')->get()
            ->filter(fn (User $user): bool => in_array('maintenance', config('permissions.roles.'.$user->level, []), true)
                && Gate::forUser($user)->allows('access-module', 'maintenance')
                && Gate::forUser($user)->allows('view', $ticket))
            ->unique('id');
        foreach ($eligibleTeam as $recipient) {
            $dedupeKey = sprintf('maintenance-emergency-activated:%d:%s:%d', $ticket->id, $transitionId, $recipient->id);
            $deduplicator->send($recipient, new MaintenanceEmergencyActivated($ticket, $dedupeKey), $dedupeKey);
        }
        ActivityLog::record('MAINTENANCE_EMERGENCY_ACTIVATED', "Sarpras mengaktifkan respons {$maintenance->maintenance_id}", 'maintenance');

        return back()->with('success', 'Respons darurat diaktifkan. Indikator waktu hanya untuk audit operasional.');
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $this->authorize('update', $maintenance);
        $isEmergency = $maintenance->type === 'Emergensi';
        $data = $request->validate([
            'status' => $isEmergency
                ? 'required|in:Dalam Penanganan,Menunggu Komponen,Laporan Menunggu Review Ketua STTI'
                : 'required|in:Diterima,Dalam Proses,Menunggu Komponen,Selesai',
            'description' => 'nullable|string|max:10000',
            'completion_condition' => 'required_if:status,Selesai|required_if:status,Laporan Menunggu Review Ketua STTI|nullable|in:Baik,Rusak Ringan,Rusak Berat,Tidak Layak Pakai',
            'completion_notes' => 'nullable|string|max:5000',
            'technician' => 'nullable|string|max:255',
            'cost_items' => 'sometimes|array',
            'cost_items.*.category' => 'required_with:cost_items.*.description|nullable|in:Jasa,Komponen,Lainnya',
            'cost_items.*.description' => 'nullable|string|max:255',
            'cost_items.*.quantity' => 'required_with:cost_items.*.description|nullable|numeric|min:0.01|max:999999',
            'cost_items.*.unit_price' => 'required_with:cost_items.*.description|nullable|numeric|min:0|max:999999999999.99',
            'incident.technician_type' => 'required_if:status,Laporan Menunggu Review Ketua STTI|nullable|in:Internal,Eksternal',
            'incident.technician_user_id' => 'nullable|integer|exists:users,id',
            'incident.technician_name' => 'nullable|string|max:255',
            'incident.technician_contact' => 'nullable|string|max:255',
            'incident.vendor_name' => 'required_if:incident.technician_type,Eksternal|nullable|string|max:255',
            'incident.vendor_contact' => 'nullable|string|max:255',
            'incident.emergency_actions' => 'nullable|string|max:10000',
            'incident.recommendation' => 'required_if:status,Laporan Menunggu Review Ketua STTI|nullable|in:Kembali Beroperasi,Perlu Penggantian Aset Baru,Rekomendasi Penghapusan Aset',
        ]);
        if ($isEmergency && ($data['incident']['technician_type'] ?? null) === 'Eksternal' && empty($data['incident']['vendor_name'])) {
            throw ValidationException::withMessages(['incident.vendor_name' => 'Nama vendor wajib untuk pelaksana eksternal.']);
        }

        [, $transitionId] = DB::transaction(function () use ($request, $maintenance, $data, $isEmergency) {
            $ticket = Maintenance::whereKey($maintenance->id)->lockForUpdate()->firstOrFail();
            $this->authorize('update', $ticket);
            $asset = Asset::whereKey($ticket->asset_id)->lockForUpdate()->firstOrFail();
            $oldStatus = $ticket->status;
            $this->assertTransition($ticket, $data['status'], $isEmergency);
            $cost = $this->replaceCostItems($ticket, $data['cost_items'] ?? null);
            $ticket->update([
                'status' => $data['status'],
                'description' => $data['description'] ?? $ticket->description,
                'technician' => $data['technician'] ?? $ticket->technician,
                'completion_condition' => $data['completion_condition'] ?? $ticket->completion_condition,
                'completion_notes' => $data['completion_notes'] ?? $ticket->completion_notes,
                'cost' => $cost,
            ]);
            if ($isEmergency) {
                $incidentData = $data['incident'] ?? [];
                if ($data['status'] === 'Dalam Penanganan') {
                    $incidentData['response_started_at'] = $ticket->incident?->response_started_at ?? now();
                }
                if ($data['status'] === 'Laporan Menunggu Review Ketua STTI') {
                    $incidentData['report_submitted_at'] = now();
                }
                $ticket->incident()->updateOrCreate([], $incidentData);
            }
            if (! $isEmergency && $data['status'] === 'Selesai') {
                $this->syncAssetCompletion($asset, $ticket->completion_condition, $ticket->id);
            }
            $transitionId = $oldStatus !== $ticket->status
                ? MaintenanceLog::query()->where('maintenance_id', $ticket->id)->latest('id')->value('id')
                : null;
            return [$oldStatus, $transitionId];
        });
        if ($transitionId !== null) {
            $maintenance->refresh();
            $event = $isEmergency && $maintenance->status === 'Laporan Menunggu Review Ketua STTI'
                ? 'emergency_review'
                : 'status_changed';
            app(RoleEmailDispatcher::class)->maintenanceTransition($maintenance, $event, (string) $transitionId);
        }
        ActivityLog::record('MAINTENANCE_UPDATED', "Memperbarui tiket {$maintenance->maintenance_id} ke {$data['status']}", 'maintenance');

        return redirect()->route('maintenances.show', $maintenance)->with('success', 'Pembaruan pemeliharaan tersimpan.');
    }

    public function decideEmergency(Request $request, Maintenance $maintenance)
    {
        $this->authorize('decideEmergency', $maintenance);
        $data = $request->validate(['decision' => 'required|in:Disetujui,Perlu Tindak Lanjut', 'notes' => 'required|string|max:5000']);
        $transitionId = DB::transaction(function () use ($request, $maintenance, $data) {
            $ticket = Maintenance::whereKey($maintenance->id)->lockForUpdate()->firstOrFail();
            $this->authorize('decideEmergency', $ticket);
            $asset = Asset::whereKey($ticket->asset_id)->lockForUpdate()->firstOrFail();
            $ticket->incident()->updateOrCreate([], [
                'rector_decision' => $data['decision'], 'rector_decided_by' => $request->user()->id,
                'rector_decided_at' => now(), 'rector_notes' => $data['notes'],
            ]);
            $ticket->update(['status' => 'Selesai']);
            $this->syncAssetCompletion($asset, $ticket->completion_condition, $ticket->id);
            return MaintenanceLog::query()->where('maintenance_id', $ticket->id)->latest('id')->value('id');
        });
        $maintenance->refresh();
        app(RoleEmailDispatcher::class)->maintenanceTransition($maintenance, 'emergency_decided', (string) $transitionId);
        ActivityLog::record('MAINTENANCE_EMERGENCY_DECIDED', "Rektor memberi keputusan atas {$maintenance->maintenance_id}: {$data['decision']}", 'maintenance');

        return back()->with('success', 'Keputusan Ketua STTI tercatat. Rekomendasi aset tetap bukan keputusan penghapusan final.');
    }

    public function uploadAttachment(Request $request, Maintenance $maintenance)
    {
        $this->authorize('attach', $maintenance);
        $data = $request->validate([
            'category' => 'required|in:Foto Insiden,Foto Perbaikan,Invoice,Bukti Transaksi,Dokumen Lain',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);
        $file = $data['file'];
        $name = Str::uuid().'.'.$file->extension();
        $path = $file->storeAs('maintenance/'.$maintenance->id, $name, 'local');
        if (! $path) {
            throw ValidationException::withMessages(['file' => 'File gagal disimpan pada penyimpanan privat.']);
        }
        try {
            $maintenance->attachments()->create([
                'uploaded_by' => $request->user()->id, 'category' => $data['category'],
                'storage_path' => $path, 'original_name' => basename($file->getClientOriginalName()),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream', 'size' => $file->getSize(),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
        ActivityLog::record('MAINTENANCE_ATTACHMENT_ADDED', "Menambahkan lampiran {$data['category']} pada {$maintenance->maintenance_id}", 'maintenance');

        return back()->with('success', 'Lampiran tersimpan privat.');
    }

    public function downloadAttachment(Maintenance $maintenance, MaintenanceAttachment $attachment)
    {
        $this->authorize('downloadAttachment', $maintenance);
        abort_unless($attachment->maintenance_id === $maintenance->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->storage_path), 404);

        return Storage::disk('local')->download($attachment->storage_path, $attachment->original_name);
    }

    public function downloadPdf(Maintenance $maintenance, string $document)
    {
        $this->authorize('downloadPdf', $maintenance);
        abort_unless(in_array($document, ['record', 'emergency'], true), 404);
        abort_if($document === 'emergency' && $maintenance->type !== 'Emergensi', 404);
        abort_if($document === 'record' && $maintenance->status !== 'Selesai', 409);
        abort_if($document === 'emergency' && ! $maintenance->incident?->rector_decided_at, 409);

        $maintenance->load(['asset.batch.assetType', 'asset.unit', 'recorder', 'verifier', 'incident.technician', 'incident.rector', 'incident.emergencyActivator', 'costItems', 'attachments']);
        $letterhead = 'data:image/jpeg;base64,'.base64_encode(file_get_contents(public_path('assets/kop-surat-stti-asli.jpg')));
        $view = $document === 'emergency' ? 'maintenances.pdf.emergency' : 'maintenances.pdf.record';
        ActivityLog::record('MAINTENANCE_PDF_GENERATED', "Membuat PDF {$document} untuk {$maintenance->maintenance_id}", 'maintenance');

        return Pdf::loadView($view, compact('maintenance', 'letterhead'))->setPaper('a4', 'portrait')
            ->download("{$document}-pemeliharaan-{$maintenance->maintenance_id}.pdf");
    }

    public function show(Maintenance $maintenance)
    {
        $this->authorize('view', $maintenance);
        $maintenance->load(['asset.batch.assetType', 'asset.unit', 'recorder', 'verifier', 'incident.technician', 'incident.rector', 'incident.emergencyActivator', 'costItems', 'attachments', 'logs.user']);
        $technicians = User::where('level', 'Tim Pemeliharaan')->orderBy('name')->get(['id', 'name']);
        $maintenance->setRelation('asset', AssetSensitiveData::mask($maintenance->asset, auth()->user()));

        return view('maintenances.show', compact('maintenance', 'technicians'));
    }

    public function destroy(Maintenance $maintenance)
    {
        $this->authorize('delete', $maintenance);
        $maintenance->delete();
        ActivityLog::record('MAINTENANCE_DELETED', "Mengarsipkan tiket {$maintenance->maintenance_id}", 'maintenance');

        return redirect()->route('maintenances.index')->with('success', 'Tiket diarsipkan.');
    }

    public function showAssetDetail($id)
    {
        $asset = Asset::with('batch.assetType', 'qrCodes', 'unit')->findOrFail($id);
        $this->authorize('viewAsset', $asset);
        $asset = AssetSensitiveData::mask($asset, auth()->user());

        return view('maintenances.asset-detail', compact('asset'));
    }

    private function authorizeAssetReport(User $user, Asset $asset): void
    {
        if (in_array($user->level, ['Admin', 'Sarpras'], true)) {
            return;
        }
        abort_unless($user->unit_id !== null && $asset->unit_id === $user->unit_id, 403);
    }

    private function assertTransition(Maintenance $ticket, string $next, bool $emergency): void
    {
        $allowed = $emergency ? [
            'Respons Diaktifkan' => ['Dalam Penanganan'],
            'Dalam Penanganan' => ['Dalam Penanganan', 'Menunggu Komponen', 'Laporan Menunggu Review Ketua STTI'],
            'Menunggu Komponen' => ['Dalam Penanganan', 'Menunggu Komponen'],
        ] : [
            'Diterima' => ['Diterima', 'Dalam Proses'],
            'Dalam Proses' => ['Dalam Proses', 'Menunggu Komponen', 'Selesai'],
            'Menunggu Komponen' => ['Dalam Proses', 'Menunggu Komponen', 'Selesai'],
        ];
        if (! in_array($next, $allowed[$ticket->status] ?? [], true)) {
            throw ValidationException::withMessages(['status' => 'Transisi status tidak diizinkan.']);
        }
    }

    private function replaceCostItems(Maintenance $ticket, ?array $items): string
    {
        if ($items === null) {
            return (string) $ticket->cost;
        }
        $items = array_values(array_filter($items, fn ($item) => filled($item['description'] ?? null)));
        if ($items === []) {
            return (string) $ticket->cost;
        }
        $ticket->costItems()->delete();
        $totalCents = 0;
        foreach ($items as $item) {
            if (blank($item['description'] ?? null)) {
                continue;
            }
            $subtotal = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
            if ($subtotal > 999999999999.99) {
                throw ValidationException::withMessages(['cost_items' => 'Subtotal rincian biaya melebihi batas nominal.']);
            }
            $totalCents += (int) round($subtotal * 100);
            if ($totalCents > 999999999999) {
                throw ValidationException::withMessages(['cost_items' => 'Total biaya melebihi batas nominal tiket.']);
            }
            $ticket->costItems()->create($item + ['subtotal' => $subtotal]);
        }

        return number_format($totalCents / 100, 2, '.', '');
    }

    private function syncAssetCompletion(Asset $asset, ?string $condition, int $ticketId): void
    {
        $mapped = $condition === 'Tidak Layak Pakai' ? 'Rusak Berat' : $condition;
        if (! in_array($mapped, ['Baik', 'Rusak Ringan', 'Rusak Berat'], true)) {
            return;
        }
        $hasOtherActiveTicket = Maintenance::where('asset_id', $asset->id)
            ->whereKeyNot($ticketId)->whereIn('status', ['Diterima', 'Dalam Proses', 'Menunggu Komponen', 'Terkonfirmasi', 'Respons Diaktifkan', 'Dalam Penanganan', 'Laporan Menunggu Review Ketua STTI'])->exists();
        $status = $mapped === 'Baik' && ! $hasOtherActiveTicket ? 'Tersedia' : 'Maintenance';
        if ($asset->status === 'Dipinjam') {
            $asset->update(['condition' => $mapped]);
            return;
        }
        $asset->update(['condition' => $mapped, 'status' => $status]);
    }

    private function scopeTicketsToUser(Builder $query, User $user): Builder
    {
        if ($user->level === 'Rektor') {
            return $query->where('type', 'Emergensi');
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.viewAll', []), true)) {
            return $query;
        }
        if (in_array($user->level, config('permissions.abilities.maintenances.viewUnit', []), true)) {
            return $user->unit_id ? $query->whereHas('asset', fn ($q) => $q->where('unit_id', $user->unit_id)) : $query->whereRaw('1 = 0');
        }

        return $query->where('recorded_by', $user->id);
    }
}
