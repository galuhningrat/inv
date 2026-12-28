<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\ActivityLog;
use App\Models\AssetReceipt;
use App\Models\AssetRequest;
use App\Models\AssetRequestDecisionEvent;
use App\Models\AssetRequestItem;
use App\Models\AssetType;
use App\Models\LightReceiptLog;
use App\Models\Location;
use App\Models\QrCode;
use App\Models\RolloverLog;
use App\Models\ServiceRolloverLog;
use App\Models\ServiceRequestItem;
use App\Services\RoleEmailDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssetRequestController extends Controller
{
        public function index(Request $request)
    {
        $this->authorize('viewAny', AssetRequest::class);
        $query = AssetRequest::with(['requester', 'items', 'serviceItems', 'verifier', 'approver']);

        $user = Auth::user();
        if (in_array($user->level, config('permissions.abilities.assetRequests.viewUnit', []), true)) {
            $query->where('unit_id', $user->unit_id ?? -1);
        }

        // Filter Tipe Pengajuan (aset / jasa)
        if ($request->filled('type') && in_array($request->type, ['aset', 'jasa'], true)) {
            $query->where('request_type', $request->type);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Hybrid Search (Exact/Prefix Code REQ-... + Multi-Token Substring & Trigram Relevance Ranking)
        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $tokens = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $query->where(function ($outer) use ($tokens) {
                foreach ($tokens as $token) {
                    $like = '%' . addcslashes($token, '%_\') . '%';
                    $outer->where(function ($sub) use ($like) {
                        $sub->where('request_id', 'ilike', $like)
                            ->orWhereHas('requester', fn ($rq) => $rq->where('name', 'ilike', $like))
                            ->orWhereHas('items', fn ($iq) => $iq->where('item_name', 'ilike', $like))
                            ->orWhereHas('serviceItems', fn ($sq) => $sq->where('item_name', 'ilike', $like));
                    });
                }
            });

            // Urutkan kecocokan ID Pengajuan (mis. REQ-010) di posisi paling atas sebelum urutan terbaru
            $exactUpper = strtoupper($search);
            $prefixLike = addcslashes($exactUpper, '%_\') . '%';
            $query->orderByRaw(
                'CASE WHEN UPPER(request_id) = ? THEN 0 WHEN UPPER(request_id) LIKE ? THEN 1 ELSE 2 END',
                [$exactUpper, $prefixLike]
            );
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        return view('requests.index', compact('requests'));
    }

    public function createService(Request $request, ?string $category = null)
    {
        $this->authorize('create', AssetRequest::class);

        if (! $category) {
            return redirect()->route('requests.index')
                ->with('info', 'Silakan pilih jenis jasa melalui tombol "+ Tambah Pengajuan Baru".');
        }

        $validCategories = array_keys(ServiceRequestItem::CATEGORIES);
        if (! in_array($category, $validCategories, true)) {
            abort(404, 'Kategori jasa tidak ditemukan.');
        }

        $user = Auth::user();
        $categoryLabel = ServiceRequestItem::CATEGORIES[$category];
        $schema = ServiceRequestItem::SERVICE_DATA_SCHEMA[$category] ?? [];

        $canChooseUnit = in_array($user->level, config('permissions.abilities.assetRequests.chooseUnit', []), true);
        $units = $canChooseUnit
            ? \App\Models\Unit::whereNotNull('category')->orderBy('category')->orderBy('name')->get()
            : collect();
        $currentUnitName = $user->unit_id ? \App\Models\Unit::find($user->unit_id)?->name : null;

        $priorities = ['Normal', 'Mendesak', 'Sangat Mendesak'];

        $assets = $category === 'pemeliharaan'
            ? Asset::with('batch')->whereHas('batch')->get()
            ->sortBy(fn($a) => $a->batch->name ?? '')->values()
            : collect();

        return view('requests.create-service', compact(
            'category',
            'categoryLabel',
            'schema',
            'canChooseUnit',
            'units',
            'currentUnitName',
            'priorities',
            'assets'
        ));
    }

    public function storeService(Request $request, string $category, RoleEmailDispatcher $emailDispatcher)
    {
        $this->authorize('create', AssetRequest::class);

        $validCategories = array_keys(ServiceRequestItem::CATEGORIES);
        if (! in_array($category, $validCategories, true)) {
            abort(404, 'Kategori jasa tidak ditemukan.');
        }

        $user = Auth::user();
        $canChooseUnit = in_array($user->level, config('permissions.abilities.assetRequests.chooseUnit', []), true);

        $rules = [
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.specification' => 'nullable|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
            'items.*.estimated_price_per_unit' => 'nullable|numeric|min:0',
            'items.*.unit_id' => 'required|exists:units,id',
            'items.*.priority' => 'required|in:Normal,Mendesak,Sangat Mendesak',
            'items.*.reason' => 'required|string',
        ];

        $schema = ServiceRequestItem::SERVICE_DATA_SCHEMA[$category] ?? [];
        foreach ($schema as $field => $fieldRules) {
            $type = $fieldRules['type'] ?? 'string';
            $required = ! empty($fieldRules['required']);
            $in = ! empty($fieldRules['in']) ? '|in:' . implode(',', $fieldRules['in']) : '';

            $rule = $required ? 'required' : 'nullable';
            $rule .= match ($type) {
                'integer' => '|integer',
                'numeric' => '|numeric',
                'date' => '|date_format:Y-m-d',
                'url' => '|url',
                default => '|string|max:1000',
            };
            if (isset($fieldRules['min'])) {
                $rule .= '|min:' . $fieldRules['min'];
            }
            $rule .= $in;

            $rules["items.*.service_data.$field"] = $rule;
        }

        $datePairs = [
            'pemeliharaan' => ['end_date' => 'start_date'],
            'pelatihan' => ['schedule_end' => 'schedule_start'],
            'sewa' => ['end_date' => 'start_date'],
        ];
        foreach ($datePairs[$category] ?? [] as $endDate => $startDate) {
            $rules["items.*.service_data.$endDate"] .= "|after_or_equal:items.*.service_data.$startDate";
        }

        if ($category === 'pemeliharaan') {
            $rules['items.*.service_data.asset_id'] = 'required|exists:assets,id';
        }

        $validationMessages = [
            'items.*.item_name.required' => 'Nama jasa wajib diisi.',
            'items.*.quantity.required' => 'Jumlah wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah harus berupa bilangan bulat.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
            'items.*.unit.required' => 'Satuan wajib diisi.',
            'items.*.estimated_price_per_unit.numeric' => 'Estimasi harga satuan harus berupa angka.',
            'items.*.estimated_price_per_unit.min' => 'Estimasi harga satuan tidak boleh negatif.',
            'items.*.unit_id.required' => 'Unit tujuan layanan wajib dipilih.',
            'items.*.unit_id.exists' => 'Unit tujuan layanan tidak ditemukan.',
            'items.*.priority.required' => 'Prioritas wajib dipilih.',
            'items.*.reason.required' => 'Alasan atau latar belakang pengajuan wajib diisi.',
        ];
        $serviceFieldLabels = [
            'pemeliharaan' => ['asset_id' => 'Aset', 'maintenance_type' => 'Jenis pemeliharaan', 'location' => 'Lokasi spesifik', 'start_date' => 'Tanggal mulai', 'end_date' => 'Tanggal selesai'],
            'instalasi' => ['location' => 'Lokasi instalasi', 'target_date' => 'Target tanggal selesai'],
            'pelatihan' => ['participant_count' => 'Jumlah peserta', 'certification_target' => 'Target sertifikasi', 'schedule_start' => 'Jadwal mulai', 'schedule_end' => 'Jadwal selesai'],
            'sewa' => ['start_date' => 'Tanggal mulai sewa', 'end_date' => 'Tanggal selesai sewa', 'duration' => 'Durasi sewa', 'duration_unit' => 'Satuan durasi'],
            'konsultasi' => ['topic' => 'Topik konsultasi', 'duration_days' => 'Durasi konsultasi'],
        ];
        foreach ($schema as $field => $fieldRules) {
            $label = $serviceFieldLabels[$category][$field] ?? ucfirst(str_replace('_', ' ', $field));
            $key = "items.*.service_data.$field";
            $validationMessages["$key.required"] = "$label wajib diisi.";
            $validationMessages["$key.integer"] = "$label harus berupa bilangan bulat.";
            if (isset($fieldRules['min'])) {
                $validationMessages["$key.min"] = "$label minimal {$fieldRules['min']}.";
            }
            $validationMessages["$key.in"] = "$label tidak sesuai pilihan yang tersedia.";
            $validationMessages["$key.date_format"] = "$label harus menggunakan tanggal yang valid.";
        }
        foreach ([['pemeliharaan', 'end_date'], ['pelatihan', 'schedule_end'], ['sewa', 'end_date']] as [$dateCategory, $endDate]) {
            if ($category === $dateCategory) {
                $validationMessages["items.*.service_data.$endDate.after_or_equal"] = 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
            }
        }

        $validated = $request->validate($rules, $validationMessages);

        if ($category === 'sewa') {
            foreach ($validated['items'] as $idx => $item) {
                $serviceData = $item['service_data'] ?? [];
                if (($serviceData['duration_unit'] ?? null) === 'Hari') {
                    $start = Carbon::parse($serviceData['start_date'])->startOfDay();
                    $end = Carbon::parse($serviceData['end_date'])->startOfDay();
                    $validated['items'][$idx]['service_data']['duration'] = (int) $start->diffInDays($end) + 1;
                }
            }
        }

        $requestUnitId = (int) $validated['items'][0]['unit_id'];

        foreach ($validated['items'] as $idx => $item) {
            if ((int) $item['unit_id'] !== $requestUnitId || (! $canChooseUnit && (int) $item['unit_id'] !== (int) $user->unit_id)) {
                return back()->withInput()->withErrors([
                    "items.$idx.unit_id" => 'Seluruh item pengajuan harus terkunci pada unit tujuan yang sama dan sesuai kewenangan Anda.',
                ]);
            }
        }

        $firstItem = $validated['items'][0];

        DB::beginTransaction();
        try {
            $assetRequest = AssetRequest::create([
                'requester_id' => Auth::id(),
                'unit_id' => $firstItem['unit_id'],
                'period_month' => now()->month,
                'period_year' => now()->year,
                'request_type' => 'jasa',
                'service_category' => $category,
                'alasan_pengajuan' => null,
                'related_asset_id' => null,
                'priority' => $firstItem['priority'],
                'reason' => $firstItem['reason'],
                'status' => 'Pending',
            ]);

            foreach ($validated['items'] as $item) {
                $serviceData = [];
                foreach ($schema as $field => $_) {
                    if (isset($item['service_data'][$field])) {
                        $serviceData[$field] = $item['service_data'][$field];
                    }
                }

                $assetRequest->serviceItems()->create([
                    'unit_id' => $item['unit_id'],
                    'priority' => $item['priority'],
                    'alasan_pengajuan' => null,
                    'reason' => $item['reason'],
                    'service_category' => $category,
                    'item_name' => $item['item_name'],
                    'specification' => $item['specification'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'estimated_price_per_unit' => $item['estimated_price_per_unit'] ?? null,
                    'service_data' => $serviceData,
                    'approval_status' => 'pending',
                ]);
            }

            DB::commit();

            ActivityLog::record('REQUEST_CREATED', "Membuat pengajuan jasa {$assetRequest->request_id}");
            $emailDispatcher->assetRequestPending($assetRequest);

            return redirect()->route('requests.index')
                ->with('success', 'Pengajuan jasa berhasil dikirim, menunggu verifikasi Tim Sarpras!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()
                ->with('error', 'Gagal mengirim pengajuan jasa: ' . $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $this->authorize('create', AssetRequest::class);
        $renewAsset = null;
        if ($request->filled('renew_intangible')) {
            $renewAsset = \App\Models\IntangibleAsset::find((int) $request->query('renew_intangible'));
        }
        $assetTypes = AssetType::all();
        $priorities = ['Normal', 'Mendesak', 'Sangat Mendesak'];
        $alasanOptions = ['Pengadaan Baru', 'Penggantian', 'Pengisian Kembali'];
        $assets = Asset::with('batch')
            ->whereHas('batch')
            ->get()
            ->sortBy(fn($a) => $a->batch->name ?? '')
            ->values();

        $canChooseUnit = in_array($user->level, config('permissions.abilities.assetRequests.chooseUnit', []), true);
        $units = $canChooseUnit
            ? \App\Models\Unit::whereNotNull('category')->orderBy('category')->orderBy('name')->get()
            : collect();
        $currentUnitName = $user->unit_id ? \App\Models\Unit::find($user->unit_id)?->name : null;

        $nonFisikCategories = \App\Models\IntangibleAsset::CATEGORIES;
        $habisPakaiCategories = AssetRequestItem::HABIS_PAKAI_CATEGORIES;
        $unitsFisik = AssetRequestItem::UNITS_FISIK;
        $unitsNonFisik = AssetRequestItem::UNITS_NON_FISIK;
        $sifatBarangFisik = AssetRequestItem::SIFAT_BARANG_FISIK;
        $sifatBarangNonFisik = AssetRequestItem::SIFAT_BARANG_NON_FISIK;

        return view('requests.create', compact('renewAsset', 
            'assetTypes',
            'priorities',
            'alasanOptions',
            'assets',
            'canChooseUnit',
            'units',
            'currentUnitName',
            'nonFisikCategories',
            'habisPakaiCategories',
            'unitsFisik',
            'unitsNonFisik',
            'sifatBarangFisik',
            'sifatBarangNonFisik'
        ));
    }

    public function store(Request $request, RoleEmailDispatcher $emailDispatcher)
    {
        $this->authorize('create', AssetRequest::class);

        $user = Auth::user();
        $canChooseUnit = in_array($user->level, config('permissions.abilities.assetRequests.chooseUnit', []), true);

        $validated = $request->validate([
            'jenis_barang' => 'sometimes|nullable|in:Habis Pakai,Tidak Habis Pakai,Jasa',
            'kategori_barang' => 'sometimes|nullable|in:ATK,Konsumsi,Alat,Furniture,Lainnya',

            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|in:Fisik,Non-Fisik',
            'items.*.sifat_barang' => 'required|in:Tidak Habis Pakai,Habis Pakai,Jasa',
            'items.*.asset_type_id' => 'nullable|exists:asset_types,id',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.specification' => 'nullable|string|max:255',
            'items.*.category' => 'nullable|string|max:100',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
            'items.*.estimated_price_per_unit' => 'nullable|numeric|min:0',

            'items.*.unit_id' => 'required|exists:units,id',
            'items.*.priority' => 'required|in:Normal,Mendesak,Sangat Mendesak',
            'items.*.alasan_pengajuan' => 'required|in:Pengadaan Baru,Penggantian,Pengisian Kembali',
            'items.*.reason' => 'required|string',
            'items.*.related_asset_id' => 'nullable|exists:assets,id',
        ]);

        $requestUnitId = (int) $validated['items'][0]['unit_id'];

        foreach ($validated['items'] as $idx => $item) {
            $comboValid = ($item['item_type'] === 'Fisik' && in_array($item['sifat_barang'], AssetRequestItem::SIFAT_BARANG_FISIK))
                || ($item['item_type'] === 'Non-Fisik' && in_array($item['sifat_barang'], AssetRequestItem::SIFAT_BARANG_NON_FISIK));

            if (! $comboValid) {
                return back()->withInput()->withErrors([
                    "items.$idx.sifat_barang" => 'Kombinasi Jenis Item dan Sifat Barang tidak valid.',
                ]);
            }

            if ($item['item_type'] === 'Fisik' && $item['sifat_barang'] !== 'Habis Pakai') {
                if (empty($item['asset_type_id'])) {
                    return back()->withInput()->withErrors(["items.$idx.asset_type_id" => 'Jenis Aset wajib dipilih.']);
                }
            } elseif ($item['item_type'] === 'Fisik' && $item['sifat_barang'] === 'Habis Pakai') {
                if (empty($item['category']) || ! array_key_exists($item['category'], AssetRequestItem::HABIS_PAKAI_CATEGORIES)) {
                    return back()->withInput()->withErrors(["items.$idx.category" => 'Kategori Habis Pakai wajib dipilih.']);
                }
            } elseif ($item['item_type'] === 'Non-Fisik' && $item['sifat_barang'] !== 'Jasa') {
                if (empty($item['category']) || ! array_key_exists($item['category'], \App\Models\IntangibleAsset::CATEGORIES)) {
                    return back()->withInput()->withErrors(["items.$idx.category" => 'Kategori Non-Fisik wajib dipilih.']);
                }
            }

            if ($item['alasan_pengajuan'] === 'Penggantian' && empty($item['related_asset_id'])) {
                return back()->withInput()->withErrors([
                    "items.$idx.related_asset_id" => 'Aset yang diganti wajib dipilih untuk alasan Penggantian.',
                ]);
            }

            if ((int) $item['unit_id'] !== $requestUnitId || (! $canChooseUnit && (int) $item['unit_id'] !== (int) $user->unit_id)) {
                return back()->withInput()->withErrors([
                    "items.$idx.unit_id" => 'Seluruh item pengajuan harus terkunci pada unit tujuan yang sama dan sesuai kewenangan Anda.',
                ]);
            }
        }

        $firstItem = $validated['items'][0];

        DB::beginTransaction();
        try {
            $assetRequest = AssetRequest::create([
                'requester_id' => Auth::id(),
                'unit_id' => $firstItem['unit_id'],
                'period_month' => now()->month,
                'period_year' => now()->year,
                'jenis_barang' => $validated['jenis_barang'] ?? null,
                'kategori_barang' => $validated['kategori_barang'] ?? null,
                'alasan_pengajuan' => $firstItem['alasan_pengajuan'],
                'related_asset_id' => $firstItem['related_asset_id'] ?? null,
                'priority' => $firstItem['priority'],
                'reason' => $firstItem['reason'],
                'status' => 'Pending',
            ]);

            foreach ($validated['items'] as $item) {
                $assetRequest->items()->create([
                    'item_type' => $item['item_type'],
                    'sifat_barang' => $item['sifat_barang'],
                    'asset_type_id' => $item['asset_type_id'] ?? null,
                    'item_name' => $item['item_name'],
                    'specification' => $item['specification'] ?? null,
                    'category' => $item['category'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'estimated_price_per_unit' => $item['estimated_price_per_unit'] ?? null,
                    'unit_id' => $item['unit_id'],
                    'priority' => $item['priority'],
                    'alasan_pengajuan' => $item['alasan_pengajuan'],
                    'reason' => $item['reason'],
                    'related_asset_id' => $item['related_asset_id'] ?? null,
                ]);
            }

            DB::commit();

            ActivityLog::record('REQUEST_CREATED', "Membuat pengajuan aset {$assetRequest->request_id}");
            $emailDispatcher->assetRequestPending($assetRequest);

            return redirect()->route('requests.index')
                ->with('success', 'Pengajuan berhasil dikirim, menunggu verifikasi Tim Sarpras!')
                ->with('draft_cleanup', true);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()
                ->with('error', 'Gagal mengirim pengajuan: ' . $e->getMessage());
        }
    }

    public function show(AssetRequest $assetRequest)
    {
        $this->authorize('view', $assetRequest);

        $assetRequest->load(
            'requester',
            'items.assetType',
            'items.unit',
            'items.rolledFrom.approver',
            'decisionEvents.actor',
            'decisionEvents.assetRequestItem',
            'decisionEvents.serviceRequestItem',
            'items.relatedAsset',
            'serviceItems.unit',
            'verifier',
            'approver',
            'relatedAsset'
        );

        $units = \App\Models\Unit::pluck('name', 'id');

        return view('requests.show', compact('assetRequest', 'units'));
    }

    public function verify(Request $request, AssetRequest $assetRequest, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate([
            'verification_notes' => 'nullable|string',
        ]);

        $event = DB::transaction(function () use ($assetRequest, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('verify', $lockedRequest);
            $before = $lockedRequest->status;
            $lockedRequest->update([
                'status' => 'Diverifikasi',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'verification_notes' => $validated['verification_notes'] ?? null,
            ]);
            return $this->recordDecisionEvent($lockedRequest, 'verified', $before, 'Diverifikasi', $validated['verification_notes'] ?? null);
        });
        $emailDispatcher->assetRequestVerified($assetRequest->refresh(), $event->id);

        ActivityLog::record('REQUEST_VERIFIED', "Memverifikasi pengajuan {$assetRequest->request_id}");

        return redirect()->route('requests.index')
            ->with('success', 'Pengajuan diverifikasi dan diteruskan ke Rektor untuk persetujuan final.');
    }

    public function approve(Request $request, AssetRequest $assetRequest, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate(['approval_notes' => 'nullable|string|max:5000']);

        $completionEvent = DB::transaction(function () use ($assetRequest, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('approve', $lockedRequest);
            $assetItems = $lockedRequest->items()->where('approval_status', 'pending')->lockForUpdate()->get();
            $serviceItems = $lockedRequest->serviceItems()->where('approval_status', 'pending')->lockForUpdate()->get();
            abort_if($assetItems->isEmpty() && $serviceItems->isEmpty(), 409, 'Tidak ada item pending untuk disetujui.');

            foreach ($assetItems as $item) {
                $this->decideItem($lockedRequest, $item, 'approved', $validated['approval_notes'] ?? null);
            }
            foreach ($serviceItems as $item) {
                $this->decideServiceItem($lockedRequest, $item, 'approved', $validated['approval_notes'] ?? null);
            }

            $this->recordDecisionEvent($lockedRequest, 'bulk_approve_applied', 'Diverifikasi', null, $validated['approval_notes'] ?? null, null, null, [
                'asset_item_count' => $assetItems->count(),
                'service_item_count' => $serviceItems->count(),
            ]);

            return $this->updateRequestStatus($lockedRequest);
        });
        if ($completionEvent && $assetRequest->refresh()->status === 'Disetujui') {
            $emailDispatcher->assetRequestApprovedForDisbursement($assetRequest, $completionEvent->id);
        }

        ActivityLog::record('REQUEST_APPROVED', "Menyetujui pengajuan {$assetRequest->request_id}");

        return redirect()->route('requests.index')
            ->with('success', 'Seluruh item yang masih menunggu telah disetujui.');
    }

    public function disburseFund(Request $request, AssetRequest $assetRequest, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate([
            'disbursement_notes' => 'nullable|string',
        ]);

        $event = DB::transaction(function () use ($assetRequest, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('disburse', $lockedRequest);
            $before = $lockedRequest->status;
            $lockedRequest->update([
                'status' => 'Dana Cair',
                'disbursed_by' => Auth::id(),
                'disbursed_at' => now(),
                'disbursement_notes' => $validated['disbursement_notes'] ?? null,
            ]);
            return $this->recordDecisionEvent($lockedRequest, 'disbursed', $before, 'Dana Cair', $validated['disbursement_notes'] ?? null);
        });
        $emailDispatcher->assetRequestDisbursed($assetRequest->refresh(), $event->id);

        ActivityLog::record('REQUEST_DISBURSED', "Mencairkan dana untuk pengajuan {$assetRequest->request_id}");

        return redirect()->route('requests.index')
            ->with('success', 'Dana dikonfirmasi cair, diteruskan ke PJ Pengadaan untuk proses pembelian!');
    }

    public function reject(Request $request, AssetRequest $assetRequest, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate(['approval_notes' => 'required|string|min:3|max:5000']);

        $event = DB::transaction(function () use ($assetRequest, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('reject', $lockedRequest);
            $assetItems = $lockedRequest->items()->where('approval_status', 'pending')->lockForUpdate()->get();
            $serviceItems = $lockedRequest->serviceItems()->where('approval_status', 'pending')->lockForUpdate()->get();
            abort_if($assetItems->isEmpty() && $serviceItems->isEmpty(), 409, 'Tidak ada item pending untuk ditolak.');

            foreach ($assetItems as $item) {
                $this->decideItem($lockedRequest, $item, 'rejected', $validated['approval_notes']);
            }
            foreach ($serviceItems as $item) {
                $this->decideServiceItem($lockedRequest, $item, 'rejected', $validated['approval_notes']);
            }

            $event = $this->recordDecisionEvent($lockedRequest, 'bulk_reject_applied', 'Diverifikasi', null, $validated['approval_notes'], null, null, [
                'asset_item_count' => $assetItems->count(),
                'service_item_count' => $serviceItems->count(),
            ]);

            $this->updateRequestStatus($lockedRequest);
            return $event;
        });
        $emailDispatcher->assetRequestRequesterDecision($assetRequest->refresh(), $event->id, 'rejected');

        ActivityLog::record('REQUEST_REJECTED', "Menolak pengajuan {$assetRequest->request_id}");

        return redirect()->route('requests.index')->with('success', 'Seluruh item yang masih menunggu telah ditolak.');
    }

    public function showReceiveForm(AssetRequest $assetRequest)
    {
        $this->authorize('receive', $assetRequest);

        $assetRequest->load([
            'items' => function ($query) {
                $query->receivable()->with('assetType');
            },
            'items.assets',
            'items.intangibleAssets',
            'items.lightReceiptLogs',
        ]);

        $usersByLevel = \App\Models\User::whereNull('deleted_at')->orderBy('name')->get()->groupBy('level');
        $hasPhysical = $assetRequest->items->contains(
            fn($item) => $item->item_type === 'Fisik' && $item->sifat_barang !== 'Habis Pakai'
        );
        $canDistributeAcrossUnits = Auth::user()->can('receive-across-units');
        $units = $hasPhysical || $canDistributeAcrossUnits
            ? \App\Models\Unit::with('locations')
                ->whereNotNull('category')
                ->when(! $canDistributeAcrossUnits, fn ($query) => $query->whereKey($assetRequest->unit_id))
                ->orderBy('category')->orderBy('name')->get()
            : collect();
        $categories = \App\Models\IntangibleAsset::CATEGORIES;
        $allIntangibleSchemas = collect(array_keys($categories))
            ->mapWithKeys(fn ($category) => [$category => \App\Models\IntangibleAsset::getSchema($category)])
            ->all();
        $habisPakaiCategories = AssetRequestItem::HABIS_PAKAI_CATEGORIES;
        $reminderOptions = ['' => 'Tidak ada pengingat', '30' => '30 hari sebelum', '14' => '14 hari sebelum', '7' => '7 hari sebelum'];
        $physicalSchemas = [];
        $intangibleSchemas = [];

        foreach ($assetRequest->items as $item) {
            if ($item->item_type === 'Fisik' && ! $item->isLightReceipt() && $item->assetType) {
                $physicalSchemas[$item->id] = AssetType::getSchema($item->assetType->code);
            } elseif ($item->item_type === 'Non-Fisik' && ! $item->isLightReceipt()) {
                $intangibleSchemas[$item->id] = \App\Models\IntangibleAsset::getSchema($item->category ?? 'Software');
            }

            $item->receipt_remaining = max(0, (int) $item->quantity - $this->receivedQuantity($item));
        }

        $unitsForJs = $units->map(function ($u) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'category' => $u->category,
                'locations' => $u->locations->map(function ($l) {
                    return ['id' => $l->id, 'name' => $l->name];
                })->values(),
            ];
        })->values();

        return view('requests.receive', compact('assetRequest', 'usersByLevel', 'units', 'hasPhysical', 'unitsForJs', 'categories', 'habisPakaiCategories', 'reminderOptions', 'canDistributeAcrossUnits', 'physicalSchemas', 'intangibleSchemas', 'allIntangibleSchemas'));
    }

    public function receive(Request $request, AssetRequest $assetRequest)
    {
        $this->authorize('receive', $assetRequest);
        $storedFiles = [];
        try {
            $result = DB::transaction(function () use ($request, $assetRequest, &$storedFiles) {
                $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
                $this->authorize('receive', $lockedRequest);

                $items = $lockedRequest->items()
                    ->where('approval_status', 'approved')
                    ->with('assetType')
                    ->lockForUpdate()
                    ->get();
                $this->reconcileLegacyReceiptLinks($lockedRequest, $items);

                $canDistribute = Auth::user()->can('receive-across-units');
                $remaining = [];
                foreach ($items as $item) {
                    $remaining[$item->id] = max(0, (int) $item->quantity - $this->receivedQuantity($item));
                }

                $rules = [
                    'purchase_date' => 'required|date',
            'receipt_global_notes' => 'nullable|string|max:2000',
                    'penanggung_jawab_id' => ['nullable', Rule::exists('users', 'id')->whereNull('deleted_at')],
                    'unit_id' => 'nullable|integer|exists:units,id',
                    'location_id' => 'nullable|integer|exists:locations,id',
                    'location_detail' => 'nullable|string|max:255',
                ];

                foreach ($items as $item) {
                    $id = $item->id;
                    if ($item->item_type === 'Fisik' && ! $item->isLightReceipt() && ! $item->assetType) {
                        throw ValidationException::withMessages([
                            "asset_type_id.{$id}" => 'Tipe aset wajib ditentukan pada item pengajuan sebelum penerimaan.',
                        ]);
                    }
                    $rules["received_quantities.{$id}"] = "nullable|integer|min:0|max:{$remaining[$id]}";
                    $rules["receipt_notes.{$id}"] = 'nullable|string|max:1000';
                    $rules["receipt_proof_files.{$id}"] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
                    $rawQty = $request->input("received_quantities.{$id}");
                    $receiveQty = $rawQty === null ? $remaining[$id] : (int) $rawQty;

                    if ($receiveQty === 0) {
                        continue;
                    }

                    if ($item->isLightReceipt()) {
                        $rules["light_placements.{$id}.unit_id"] = 'nullable|integer|exists:units,id';
                        $rules["light_placements.{$id}.location_id"] = 'nullable|integer|exists:locations,id';
                        $rules["light_placements.{$id}.location_detail"] = 'nullable|string|max:255';
                    } elseif ($item->item_type === 'Fisik') {
                        $rules["brand.{$id}"] = 'required|string|max:255';
                        $rules["model.{$id}"] = 'nullable|string|max:255';
                        $rules["prices.{$id}"] = 'required|numeric|min:0';
                        $rules["funding_sources.{$id}"] = ['nullable', Rule::in(\App\Models\IntangibleAsset::FUNDING_SOURCES)];
                        $rules["economic_life_years.{$id}"] = 'nullable|integer|min:1|max:100';
                        $rules["residual_values.{$id}"] = 'nullable|numeric|min:0';

                        for ($i = 0; $i < $receiveQty; $i++) {
                            $rules["images.{$id}.{$i}"] = 'required|image|mimes:jpg,jpeg,png,webp|max:2048';
                            $rules["serial_numbers.{$id}.{$i}"] = ['nullable', 'string', 'distinct', Rule::unique('assets', 'serial_number')->whereNull('deleted_at')];
                            $rules["conditions.{$id}.{$i}"] = 'required|in:Baik,Rusak Ringan,Rusak Berat';
                            $rules["expired_dates.{$id}.{$i}"] = 'nullable|date';
                            $rules["unit_names.{$id}.{$i}"] = 'nullable|string|max:255';
                            $rules["placements.{$id}.{$i}.unit_id"] = 'nullable|integer|exists:units,id';
                            $rules["placements.{$id}.{$i}.location_id"] = 'nullable|integer|exists:locations,id';
                            $rules["placements.{$id}.{$i}.location_detail"] = 'nullable|string|max:255';
                        }

                        foreach (AssetType::getSchema($item->assetType?->code ?? '') as $key => $field) {
                            if (! is_array($field) || ! isset($field['type']) || $field['type'] === 'hidden') {
                                continue;
                            }
                            if (! empty($field['in_batch'])) {
                                $rules["category_data.{$id}.{$key}"] = $this->receiptSchemaRule($field);
                            }
                            if (! empty($field['in_unit'])) {
                                for ($i = 0; $i < $receiveQty; $i++) {
                                    $rules["unit_data.{$id}.{$i}.{$key}"] = $this->receiptSchemaRule($field);
                                }
                            }
                        }
                    } else {
                        $schema = \App\Models\IntangibleAsset::getSchema($request->input("categories.{$id}", $item->category ?? 'Software'));
                        $rules["categories.{$id}"] = ['required', Rule::in(array_keys(\App\Models\IntangibleAsset::CATEGORIES))];
                        $rules["vendors.{$id}"] = ($schema['hide_vendor'] ?? false) ? 'nullable|string|max:255' : 'required|string|max:255';
                        $rules["prices.{$id}"] = 'required|numeric|min:0';
                        $rules["funding_sources.{$id}"] = ['nullable', Rule::in(\App\Models\IntangibleAsset::FUNDING_SOURCES)];
                        $rules["contract_numbers.{$id}"] = 'nullable|string|max:255';
                        $rules["license_types.{$id}"] = ['required', Rule::in(array_keys($schema['license_types'] ?? []))];
                        $rules["billing_models.{$id}"] = ['nullable', Rule::in(array_keys($schema['billing_models'] ?? []))];
                        $rules["expiry_dates.{$id}"] = [
                            'nullable', 'date', 'after_or_equal:purchase_date',
                            Rule::requiredIf(in_array($request->input("license_types.{$id}"), ['Subscription', 'Registered Right'], true)),
                        ];
                        $rules["reminder_days.{$id}"] = 'nullable|in:30,14,7';
                        $rules["access_urls.{$id}"] = 'nullable|url|max:255';
                        $rules["descriptions.{$id}"] = 'nullable|string|max:1000';
                        $rules["acquisition_methods.{$id}"] = 'nullable|string|max:100';
                        $rules["quotas.{$id}"] = 'nullable|string|max:100';
                        $rules["intangible_units.{$id}"] = 'nullable|integer|exists:units,id';
                        $rules["certificate_files.{$id}"] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
                        $rules["product_keys.{$id}"] = 'nullable|array';
                        $rules["product_keys.{$id}.*"] = 'nullable|string|max:255|distinct';
                        $rules["assigned_emails.{$id}"] = 'nullable|array';
                        $assignedEmailField = $schema['assigned_user_email'] ?? [];
                        $rules["assigned_emails.{$id}.*"] = (! empty($assignedEmailField['required']) ? 'required|' : 'nullable|') . 'email|max:255';

                        foreach ($schema as $key => $field) {
                            if (! is_array($field) || ! isset($field['type']) || $field['type'] === 'hidden' || in_array($key, ['product_key', 'assigned_user_email'], true)) {
                                continue;
                            }
                            if (! empty($field['in_batch'])) {
                                $rules["category_data.{$id}.{$key}"] = $this->receiptSchemaRule($field);
                            }
                        }
                    }
                }

                $validated = $request->validate($rules);
                $requestedTotal = collect($items)->sum(fn ($item) => (int) ($validated['received_quantities'][$item->id] ?? $remaining[$item->id]));
                if ($requestedTotal < 1) {
                    throw ValidationException::withMessages(['received_quantities' => 'Isi jumlah minimal satu unit yang diterima.']);
                }

                $this->validateReceiptPlacements($request, $assetRequest, $items, $remaining, $canDistribute);

                $createdAssets = [];
                foreach ($items as $item) {
                    $id = $item->id;
                    $quantity = (int) ($validated['received_quantities'][$id] ?? $remaining[$id]);
                    if ($quantity < 1) {
                        continue;
                    }

                    $notes = $validated['receipt_notes'][$id] ?? null;
                    $proofPath = null;
                    if ($request->hasFile("receipt_proof_files.{$id}")) {
                        $proofPath = $request->file("receipt_proof_files.{$id}")->store('receipt-proofs', 'local');
                        $storedFiles[] = ['local', $proofPath];
                        $item->receipt_proof_file = $proofPath;
                    }

                    if ($item->isLightReceipt()) {
                        $placement = $request->input("light_placements.{$id}", []);
                        $unitId = $canDistribute ? (int) ($placement['unit_id'] ?? $validated['unit_id'] ?? $assetRequest->unit_id) : $assetRequest->unit_id;
                        $locationId = $placement['location_id'] ?? $validated['location_id'] ?? null;
                        $locationDetail = $placement['location_detail'] ?? $validated['location_detail'] ?? null;
                        $cumulative = $this->receivedQuantity($item) + $quantity;
                        $item->received_quantity = $cumulative;
                        $item->receipt_notes = $notes ?? $item->receipt_notes;
                        $item->save();

                        LightReceiptLog::create([
                            'asset_request_item_id' => $item->id,
                            'received_quantity' => $quantity,
                            'notes' => $notes,
                            'proof_file' => $proofPath,
                            'received_by' => Auth::id(),
                            'unit_id' => $unitId,
                            'location_id' => $locationId ?: null,
                            'location_detail' => $locationDetail,
                        ]);
                        continue;
                    }

                    if ($item->item_type === 'Fisik') {
                        $schema = AssetType::getSchema($item->assetType?->code ?? '');
                        $batchData = $this->receiptCategoryData($request, $id, $schema, 'in_batch', $storedFiles);
                        $batch = AssetBatch::create([
                            'asset_type_id' => $item->asset_type_id,
                            'name' => $item->item_name,
                            'brand' => $validated['brand'][$id],
                            'model' => $validated['model'][$id] ?? $item->specification,
                            'price' => $validated['prices'][$id],
                            'purchase_date' => $validated['purchase_date'],
                            'funding_source' => $validated['funding_sources'][$id] ?? null,
                            'economic_life_years' => $validated['economic_life_years'][$id] ?? null,
                            'residual_value' => $validated['residual_values'][$id] ?? null,
                            'category_data' => $batchData,
                        ]);

                        for ($i = 0; $i < $quantity; $i++) {
                            $imagePath = $request->file("images.{$id}.{$i}")->store('assets', 'public');
                            $storedFiles[] = ['public', $imagePath];
                            $unitData = $this->receiptUnitData($request, $id, $i, $schema, $storedFiles);
                            $unitName = $request->input("unit_names.{$id}.{$i}");
                            if ($unitName !== null && $unitName !== '') {
                                $unitData['nama_unit'] = $unitName;
                            }

                            $placement = $request->input("placements.{$id}.{$i}", []);
                            $unitId = $canDistribute ? (int) ($placement['unit_id'] ?? $validated['unit_id'] ?? $assetRequest->unit_id) : $assetRequest->unit_id;
                            $locationId = $placement['location_id'] ?? $validated['location_id'] ?? null;
                            $locationDetail = $placement['location_detail'] ?? $validated['location_detail'] ?? null;
                            $locationName = $locationId ? Location::whereKey($locationId)->value('name') : null;
                            $asset = new Asset;
                            $asset->asset_batch_id = $batch->id;
                            $asset->asset_request_id = $assetRequest->id;
                            $asset->asset_request_item_id = $item->id;
                            $asset->serial_number = $validated['serial_numbers'][$id][$i] ?? null;
                            $asset->location = trim(collect([$locationName, $locationDetail])->filter()->implode(' - '));
                            $asset->unit_id = $unitId;
                            $asset->location_id = $locationId ?: null;
                            $asset->location_detail = $locationDetail;
                            $asset->condition = $validated['conditions'][$id][$i];
                            $asset->expired_at = $validated['expired_dates'][$id][$i] ?? null;
                            $asset->status = 'Tersedia';
                            $asset->image = $imagePath;
                            $asset->unit_data = $unitData;
                            $asset->penanggung_jawab_id = $validated['penanggung_jawab_id'] ?? $assetRequest->requester_id;
                            $asset->qr_code = QrCode::generateCodeContent($item->assetType->code);
                            $asset->save();
                            $createdAssets[] = $asset;
                            QrCode::create(['asset_id' => $asset->id, 'code_content' => $asset->qr_code, 'status' => 'Aktif']);
                        }
                    } else {
                        $category = $validated['categories'][$id];
                        $schema = \App\Models\IntangibleAsset::getSchema($category);
                        $categoryData = $this->receiptCategoryData($request, $id, $schema, 'in_batch', $storedFiles, ['product_key', 'assigned_user_email']);
                        $certificatePath = null;
                        if ($request->hasFile("certificate_files.{$id}")) {
                            $certificatePath = $request->file("certificate_files.{$id}")->store('intangible-certificates', 'local');
                            $storedFiles[] = ['local', $certificatePath];
                        }

                        for ($i = 0; $i < $quantity; $i++) {
                            $intangible = \App\Models\IntangibleAsset::create([
                                'name' => $item->item_name,
                                'description' => $validated['descriptions'][$id] ?? null,
                                'category' => $category,
                                'category_data' => $categoryData,
                                'vendor' => ($schema['hide_vendor'] ?? false) ? '-' : $validated['vendors'][$id],
                                'price' => $validated['prices'][$id],
                                'acquisition_method' => $validated['acquisition_methods'][$id] ?? null,
                                'billing_model' => $validated['billing_models'][$id] ?? null,
                                'quota' => $validated['quotas'][$id] ?? null,
                                'activation_date' => $validated['purchase_date'],
                                'funding_source' => $validated['funding_sources'][$id] ?? null,
                                'contract_number' => $validated['contract_numbers'][$id] ?? null,
                                'license_type' => $validated['license_types'][$id],
                                'expiry_date' => $validated['expiry_dates'][$id] ?? null,
                                'reminder_days' => $validated['reminder_days'][$id] ?? null,
                                'unit_id' => $canDistribute ? ($validated['intangible_units'][$id] ?? $assetRequest->unit_id) : $assetRequest->unit_id,
                                'pic_id' => $validated['penanggung_jawab_id'] ?? null,
                                'access_url' => $validated['access_urls'][$id] ?? null,
                                'certificate_file' => $certificatePath,
                                'product_key' => $validated['product_keys'][$id][$i] ?? null,
                                'assigned_user_email' => $validated['assigned_emails'][$id][$i] ?? ($i === 0 ? ($validated['category_data'][$id]['assigned_user_email'] ?? null) : null),
                                'status' => 'Aktif',
                                'created_by' => Auth::id(),
                                'asset_request_id' => $assetRequest->id,
                                'asset_request_item_id' => $item->id,
                            ]);
                            $createdAssets[] = $intangible;
                        }
                    }

                    $item->received_quantity = (int) $item->quantity - $remaining[$id] + $quantity;
                    $item->receipt_notes = $notes ?? $item->receipt_notes;
                    $item->save();
                }

                if ($assetRequest->alasan_pengajuan === 'Penggantian' && $assetRequest->related_asset_id) {
                    $oldAsset = Asset::find($assetRequest->related_asset_id);
                    $newAsset = collect($createdAssets)->first(fn ($created) => $created instanceof Asset);
                    if ($oldAsset && $newAsset) {
                        $oldAsset->update(['status' => 'Diganti', 'replaces_asset_id' => $newAsset->id]);
                        session()->flash('replacement_notification', [
                            'old_asset_id' => $oldAsset->asset_id,
                            'old_asset_name' => $oldAsset->batch->name ?? 'Aset',
                            'new_asset_id' => $newAsset->asset_id,
                            'new_asset_name' => $newAsset->batch->name ?? 'Aset',
                        ]);
                    }
                }

                $allItemsFull = $items->every(fn ($item) => $this->receivedQuantity($item) >= (int) $item->quantity);
                $previousStatus = $lockedRequest->status;
                $nextStatus = $allItemsFull ? 'Diterima' : 'Diterima Sebagian';
                $lockedRequest->update(['status' => $nextStatus]);
                $this->recordDecisionEvent($lockedRequest, 'assets_received', $previousStatus, $nextStatus);

                $snapshotItems = [];
                $recipientUnits = [];
                foreach ($items as $item) {
                    $qtyReceived = (int) ($validated['quantities'][$item->id] ?? 0);
                    if ($qtyReceived <= 0) {
                        continue;
                    }
                    $snapshotItems[] = [
                        'name'          => $item->item_name,
                        'specification' => $item->specification ?? '-',
                        'quantity'      => $qtyReceived,
                        'unit'          => $item->unit ?? 'Unit',
                    ];
                    if ($item->item_type === 'Non-Fisik' && ! $item->isLightReceipt()) {
                        $uId = $canDistribute ? ($validated['intangible_units'][$item->id] ?? $assetRequest->unit_id) : $assetRequest->unit_id;
                        $uName = Unit::find($uId)?->name;
                        if ($uName) {
                            $recipientUnits[] = $uName;
                        }
                    } elseif ($item->isLightReceipt()) {
                        $uId = $canDistribute ? ($validated['light_units'][$item->id] ?? $assetRequest->unit_id) : $assetRequest->unit_id;
                        $uName = Unit::find($uId)?->name;
                        if ($uName) {
                            $recipientUnits[] = $uName;
                        }
                    } else {
                        foreach (($validated['placements'][$item->id] ?? []) as $pl) {
                            $uId = $canDistribute ? ($pl['unit_id'] ?? $assetRequest->unit_id) : $assetRequest->unit_id;
                            $uName = Unit::find($uId)?->name;
                            if ($uName) {
                                $recipientUnits[] = $uName;
                            }
                        }
                    }
                }
                $recipientUnits = array_values(array_unique($recipientUnits));
                $deptLabel = count($recipientUnits) > 0
                    ? implode(', ', $recipientUnits)
                    : ($assetRequest->unit->name ?? 'Unit Penerima');
                $procurementHead = \App\Models\User::where('level', 'Pengadaan')->value('name')
                    ?? 'Khaerul Rizal';

                AssetReceipt::create([
                    'receipt_number'        => AssetReceipt::generateNumber($validated['purchase_date']),
                    'asset_request_id'      => $lockedRequest->id,
                    'received_date'         => $validated['purchase_date'],
                    'received_by'           => Auth::id(),
                    'receiver_name'         => Auth::user()->name ?? 'Staf Sarpras',
                    'procurement_head_name' => $procurementHead,
                    'recipient_department'  => $deptLabel,
                    'notes'                 => $validated['receipt_global_notes'] ?? null,
                    'items_snapshot'        => $snapshotItems,
                ]);

                return $nextStatus;
            }, 3);

            ActivityLog::record('REQUEST_RECEIVED', "Menerima barang untuk pengajuan {$assetRequest->request_id} (Status: {$result})");

            return redirect()->route('requests.index')
                ->with('success', $result === 'Diterima' ? 'Penerimaan selesai dan aset berhasil diregistrasi.' : 'Penerimaan tersimpan. Sisa kuantitas dapat diterima pada tahap berikutnya.')
                ->with('draft_cleanup', true);
        } catch (ValidationException $exception) {
            $this->deleteReceiptFiles($storedFiles);
            throw $exception;
        } catch (\Throwable $exception) {
            $this->deleteReceiptFiles($storedFiles);
            report($exception);

            return redirect()->back()->withInput()->with('error', 'Gagal memproses penerimaan. Perubahan transaksi telah dibatalkan.');
        }
    }

    public function downloadReceiptProof(AssetRequestItem $item)
    {
        $item->loadMissing('assetRequest');
        $this->authorize('downloadReceiptProof', [$item->assetRequest, $item]);
        $path = $item->receipt_proof_file
            ?: $item->lightReceiptLogs()->whereNotNull('proof_file')->latest('created_at')->value('proof_file');

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    private function receivedQuantity(AssetRequestItem $item): int
    {
        if ($item->received_quantity !== null) {
            return (int) $item->received_quantity;
        }

        return $item->assets()->count() + $item->intangibleAssets()->count();
    }

    private function reconcileLegacyReceiptLinks(AssetRequest $assetRequest, $items): void
    {
        $unlinkedAssets = Asset::where('asset_request_id', $assetRequest->id)->whereNull('asset_request_item_id')->get();
        if ($unlinkedAssets->isNotEmpty()) {
            $physicalItems = $items->filter(fn ($item) => $item->item_type === 'Fisik' && ! $item->isLightReceipt());
            if ($physicalItems->count() !== 1) {
                throw ValidationException::withMessages(['received_quantities' => 'Penerimaan lama belum terhubung ke item tertentu. Minta Admin merekonsiliasi data sebelum melanjutkan.']);
            }
            $item = $physicalItems->first();
            Asset::whereIn('id', $unlinkedAssets->pluck('id'))->update(['asset_request_item_id' => $item->id]);
            $item->received_quantity = $item->assets()->count();
            $item->save();
        }

        $unlinkedIntangibles = \App\Models\IntangibleAsset::where('asset_request_id', $assetRequest->id)
            ->whereNull('asset_request_item_id')->get();
        if ($unlinkedIntangibles->isNotEmpty()) {
            $intangibleItems = $items->filter(fn ($item) => $item->item_type === 'Non-Fisik' && ! $item->isLightReceipt());
            if ($intangibleItems->count() !== 1) {
                throw ValidationException::withMessages(['received_quantities' => 'Penerimaan non-fisik lama belum terhubung ke item tertentu. Minta Admin merekonsiliasi data sebelum melanjutkan.']);
            }
            $item = $intangibleItems->first();
            \App\Models\IntangibleAsset::whereIn('id', $unlinkedIntangibles->pluck('id'))->update(['asset_request_item_id' => $item->id]);
            $item->received_quantity = $item->intangibleAssets()->count();
            $item->save();
        }
    }

    private function receiptSchemaRule(array $field): array|string
    {
        $rule = ($field['required'] ?? false) ? 'required' : 'nullable';
        return match ($field['type']) {
            'number' => $rule . '|numeric',
            'email' => $rule . '|email',
            'date' => $rule . '|date',
            'url' => $rule . '|url',
            'select' => $rule . '|in:' . implode(',', array_keys($field['options'] ?? [])),
            'file' => $rule . '|file|mimes:pdf,jpg,jpeg,png|max:5120',
            default => $rule . '|string|max:255',
        };
    }

    private function validateReceiptPlacements(Request $request, AssetRequest $assetRequest, $items, array $remaining, bool $canDistribute): void
    {
        foreach ($items as $item) {
            $id = $item->id;
            $qty = (int) ($request->input("received_quantities.{$id}") ?? $remaining[$id]);
            if ($qty < 1) {
                continue;
            }
            $placements = $item->isLightReceipt()
                ? [$request->input("light_placements.{$id}", [])]
                : ($item->item_type === 'Fisik'
                    ? array_values($request->input("placements.{$id}", []))
                    : [$request->only("intangible_units.{$id}")]);

            if ($item->item_type === 'Fisik' && ! $item->isLightReceipt() && count($placements) < $qty) {
                $placements = array_pad($placements, $qty, []);
            }

            foreach ($placements as $index => $placement) {
                if (! is_array($placement)) $placement = [];
                $selectedUnit = $item->item_type === 'Non-Fisik' && ! $item->isLightReceipt()
                    ? $request->input("intangible_units.{$id}")
                    : ($placement['unit_id'] ?? $request->input('unit_id'));
                $unitId = $canDistribute ? (int) ($selectedUnit ?: $assetRequest->unit_id) : (int) $assetRequest->unit_id;

                if (! $canDistribute && $selectedUnit && (int) $selectedUnit !== (int) $assetRequest->unit_id) {
                    throw ValidationException::withMessages(["placements.{$id}.{$index}.unit_id" => 'Role Anda hanya dapat menempatkan penerimaan pada unit pengajuan.']);
                }

                if (! \App\Models\Unit::whereKey($unitId)->exists()) {
                    throw ValidationException::withMessages(["placements.{$id}.{$index}.unit_id" => 'Unit penempatan tidak valid.']);
                }

                $locationId = ($item->item_type === 'Non-Fisik' && ! $item->isLightReceipt()) ? null : ($placement['location_id'] ?? $request->input('location_id'));
                if ($locationId && ! Location::whereKey($locationId)->where('unit_id', $unitId)->exists()) {
                    throw ValidationException::withMessages(["placements.{$id}.{$index}.location_id" => 'Lokasi harus berasal dari unit penempatan yang dipilih.']);
                }
            }
        }
    }

    private function receiptCategoryData(Request $request, int $itemId, array $schema, string $scope, array &$storedFiles, array $excluded = []): array
    {
        $data = $request->input("category_data.{$itemId}", []);
        if (! is_array($data)) $data = [];
        $allowedKeys = [];
        foreach ($schema as $key => $field) {
            if (! is_array($field) || empty($field[$scope]) || in_array($key, $excluded, true)) continue;
            $allowedKeys[] = $key;
            if ($field['type'] === 'file' && $request->hasFile("category_data.{$itemId}.{$key}")) {
                $file = $request->file("category_data.{$itemId}.{$key}");
                if (is_array($file)) {
                    $paths = [];
                    foreach ($file as $entry) {
                        if ($entry->isValid()) {
                            $path = $entry->store('receipt-category-files', 'local');
                            $storedFiles[] = ['local', $path];
                            $paths[] = $path;
                        }
                    }
                    $data[$key] = $paths;
                } elseif ($file->isValid()) {
                    $path = $file->store('receipt-category-files', 'local');
                    $storedFiles[] = ['local', $path];
                    $data[$key] = $path;
                }
            }
        }
        foreach ($excluded as $key) unset($data[$key]);
        return collect($data)->only($allowedKeys)->all();
    }

    private function receiptUnitData(Request $request, int $itemId, int $unitIndex, array $schema, array &$storedFiles): array
    {
        $data = $request->input("unit_data.{$itemId}.{$unitIndex}", []);
        if (! is_array($data)) $data = [];
        foreach ($schema as $key => $field) {
            if (! is_array($field) || empty($field['in_unit'])) continue;
            if ($field['type'] === 'file' && $request->hasFile("unit_data.{$itemId}.{$unitIndex}.{$key}")) {
                $file = $request->file("unit_data.{$itemId}.{$unitIndex}.{$key}");
                if ($file->isValid()) {
                    $path = $file->store('receipt-category-files', 'local');
                    $storedFiles[] = ['local', $path];
                    $data[$key] = $path;
                }
            }
        }
        return collect($data)->only(array_keys(array_filter($schema, fn ($field) => is_array($field) && ! empty($field['in_unit']))))->all();
    }

    private function deleteReceiptFiles(array $files): void
    {
        foreach ($files as [$disk, $path]) {
            if (Storage::disk($disk)->exists($path)) Storage::disk($disk)->delete($path);
        }
    }

    public function showCompleteServiceForm(AssetRequest $assetRequest)
    {
        $this->authorize('completeService', $assetRequest);
        if (! $assetRequest->isServiceRequest()) {
            return redirect()->route('requests.index')->with('error', 'Dokumen ini bukan pengajuan jasa.');
        }
        if ($assetRequest->status !== 'Dana Cair') {
            return redirect()->route('requests.index')->with('error', 'Dana untuk pengajuan ini belum dicairkan.');
        }

        $assetRequest->load([
            'serviceItems' => fn ($query) => $query->where('approval_status', 'approved'),
            'serviceItems.unit',
            'requester',
        ]);

        return view('requests.complete-service', compact('assetRequest'));
    }

    public function completeService(Request $request, AssetRequest $assetRequest)
    {
        $this->authorize('completeService', $assetRequest);
        if (! $assetRequest->isServiceRequest()) {
            return redirect()->route('requests.index')->with('error', 'Dokumen ini bukan pengajuan jasa.');
        }
        if ($assetRequest->status !== 'Dana Cair') {
            return redirect()->route('requests.index')->with('error', 'Dana untuk pengajuan ini belum dicairkan.');
        }

        $assetRequest->load(['serviceItems' => fn ($query) => $query->where('approval_status', 'approved')]);
        abort_if($assetRequest->serviceItems->isEmpty(), 409, 'Tidak ada item jasa yang disetujui untuk diselesaikan.');

        $rules = [
            'completion_date' => 'required|date',
            'items' => 'required|array',
        ];
        foreach ($assetRequest->serviceItems as $item) {
            $rules["items.{$item->id}.executor"] = 'required|string|max:255';
            $rules["items.{$item->id}.actual_cost"] = 'nullable|numeric|min:0';
            $rules["items.{$item->id}.completion_notes"] = 'nullable|string|max:1000';
            $rules["items.{$item->id}.bast_file"] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
        }

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            foreach ($assetRequest->serviceItems as $item) {
                $bastPath = $item->bast_file;
                if ($request->hasFile("items.{$item->id}.bast_file")) {
                    if ($item->bast_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->bast_file)) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($item->bast_file);
                    }
                    $bastPath = $request->file("items.{$item->id}.bast_file")->store('bast-files', 'public');
                }

                $item->update([
                    'completed_at' => $validated['completion_date'],
                    'completion_notes' => $validated["items"][$item->id]['completion_notes'] ?? null,
                    'executor' => $validated["items"][$item->id]['executor'],
                    'actual_cost' => $validated["items"][$item->id]['actual_cost'] ?? null,
                    'bast_file' => $bastPath,
                ]);
            }

            $previousStatus = $assetRequest->status;
            $assetRequest->update(['status' => 'Selesai']);
            $this->recordDecisionEvent($assetRequest, 'service_completed', $previousStatus, 'Selesai');

            DB::commit();

            ActivityLog::record('SERVICE_COMPLETED', "Menyelesaikan pengajuan jasa {$assetRequest->request_id}");

            return redirect()->route('requests.index')
                ->with('success', 'Jasa berhasil ditandai selesai! BAST telah tersimpan.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyelesaikan jasa: ' . $e->getMessage());
        }
    }

    public function destroy(AssetRequest $assetRequest)
    {
        $this->authorize('delete', $assetRequest);
        $assetRequest->delete();
        return redirect()->route('requests.index')->with('success', 'Pengajuan berhasil dihapus!');
    }

    public function confirmPhysical(Request $request, AssetRequest $assetRequest)
    {
        $validated = $request->validate([
            'confirmation_notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($assetRequest, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('confirmPhysical', $lockedRequest);
            $before = $lockedRequest->status;
            $lockedRequest->update([
                'status' => 'Dikonfirmasi',
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
                'confirmation_notes' => $validated['confirmation_notes'] ?? null,
            ]);
            $this->recordDecisionEvent($lockedRequest, 'physically_confirmed', $before, 'Dikonfirmasi', $validated['confirmation_notes'] ?? null);
        });

        ActivityLog::record('REQUEST_CONFIRMED', "Mengonfirmasi fisik barang untuk pengajuan {$assetRequest->request_id}");

        return redirect()->route('requests.index')
            ->with('success', 'Penerimaan fisik dikonfirmasi, diteruskan ke Sarpras untuk registrasi!');
    }

    public function approval(AssetRequest $assetRequest)
    {
        $this->authorize('approve', $assetRequest);

        $assetRequest->load(
            'items.assetType',
            'items.unit',
            'items.rolledFrom',
            'serviceItems.unit',
            'requester',
            'unit'
        );

        $units = \App\Models\Unit::pluck('name', 'id');

        return view('requests.approval', compact('assetRequest', 'units'));
    }

    public function approveItem(Request $request, AssetRequest $assetRequest, AssetRequestItem $item, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate([
            'action' => 'required|in:approved,rejected,deferred',
            'approval_notes' => 'required_if:action,rejected,deferred|nullable|string|min:3|max:5000',
        ]);

        [$itemEvent, $completionEvent] = DB::transaction(function () use ($assetRequest, $item, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $lockedItem = AssetRequestItem::whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('approveItem', [$lockedRequest, $lockedItem]);
            $itemEvent = $this->decideItem($lockedRequest, $lockedItem, $validated['action'], $validated['approval_notes'] ?? null);
            return [$itemEvent, $this->updateRequestStatus($lockedRequest)];
        });
        if (in_array($validated['action'], ['rejected', 'deferred'], true)) {
            $emailDispatcher->assetRequestRequesterDecision($assetRequest, $itemEvent->id, $validated['action'], $item->item_name);
        }
        if ($completionEvent && $assetRequest->refresh()->status === 'Disetujui') {
            $emailDispatcher->assetRequestApprovedForDisbursement($assetRequest, $completionEvent->id);
        }

        $message = match ($validated['action']) {
            'approved' => 'Item disetujui.',
            'rejected' => 'Item ditolak.',
            'deferred' => 'Item ditangguhkan dan akan di-rollover ke bulan depan.',
        };

        $assetRequest->refresh();

        ActivityLog::record('ITEM_DECIDED', "Memutus item '{$item->item_name}' pada {$assetRequest->request_id}: {$message}");

        return ($assetRequest->status === 'Diverifikasi'
            ? redirect()->back()
            : redirect()->route('requests.show', $assetRequest))
            ->with('success', $message);
    }

    public function approveServiceItem(Request $request, AssetRequest $assetRequest, ServiceRequestItem $item, RoleEmailDispatcher $emailDispatcher)
    {
        $validated = $request->validate([
            'action' => 'required|in:approved,rejected,deferred',
            'approval_notes' => 'required_if:action,rejected,deferred|nullable|string|min:3|max:5000',
        ]);

        [$itemEvent, $completionEvent] = DB::transaction(function () use ($assetRequest, $item, $validated) {
            $lockedRequest = AssetRequest::whereKey($assetRequest->getKey())->lockForUpdate()->firstOrFail();
            $lockedItem = ServiceRequestItem::whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $this->authorize('approveServiceItem', [$lockedRequest, $lockedItem]);
            $itemEvent = $this->decideServiceItem($lockedRequest, $lockedItem, $validated['action'], $validated['approval_notes'] ?? null);
            return [$itemEvent, $this->updateRequestStatus($lockedRequest)];
        });
        if (in_array($validated['action'], ['rejected', 'deferred'], true)) {
            $emailDispatcher->assetRequestRequesterDecision($assetRequest, $itemEvent->id, $validated['action'], $item->item_name);
        }
        if ($completionEvent && $assetRequest->refresh()->status === 'Disetujui') {
            $emailDispatcher->assetRequestApprovedForDisbursement($assetRequest, $completionEvent->id);
        }

        $message = match ($validated['action']) {
            'approved' => 'Item jasa disetujui.',
            'rejected' => 'Item jasa ditolak.',
            'deferred' => 'Item jasa ditangguhkan dan akan di-rollover ke bulan depan.',
        };

        $assetRequest->refresh();

        ActivityLog::record('ITEM_DECIDED', "Memutus item jasa '{$item->item_name}' pada {$assetRequest->request_id}: {$message}");

        return ($assetRequest->status === 'Diverifikasi'
            ? redirect()->back()
            : redirect()->route('requests.show', $assetRequest))
            ->with('success', $message);
    }
    
    private function decideItem(AssetRequest $assetRequest, AssetRequestItem $item, string $action, ?string $notes): AssetRequestDecisionEvent
    {
        abort_unless((int) $item->asset_request_id === (int) $assetRequest->id, 404);
        abort_unless((int) ($item->unit_id ?? $assetRequest->unit_id) === (int) $assetRequest->unit_id, 409, 'Unit item tidak sesuai dengan unit pengajuan.');
        $fromStatus = $item->approval_status;
        $item->update([
            'approval_status' => $action,
            'approval_notes' => $notes,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        return $this->recordDecisionEvent($assetRequest, 'item_' . $action, $fromStatus, $action, $notes, $item->id);
    }

    private function decideServiceItem(AssetRequest $assetRequest, ServiceRequestItem $item, string $action, ?string $notes): AssetRequestDecisionEvent
    {
        abort_unless((int) $item->asset_request_id === (int) $assetRequest->id, 404);
        abort_unless((int) ($item->unit_id ?? $assetRequest->unit_id) === (int) $assetRequest->unit_id, 409, 'Unit item jasa tidak sesuai dengan unit pengajuan.');
        $fromStatus = $item->approval_status;
        $item->update([
            'approval_status' => $action,
            'approval_notes' => $notes,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        return $this->recordDecisionEvent($assetRequest, 'service_item_' . $action, $fromStatus, $action, $notes, null, $item->id);
    }

    private function updateRequestStatus(AssetRequest $assetRequest): ?AssetRequestDecisionEvent
    {
        $assetRequest->unsetRelation('items')->unsetRelation('serviceItems');
        $assetRequest->load('items', 'serviceItems');
        $allItems = $assetRequest->items->concat($assetRequest->serviceItems);

        if ($allItems->isEmpty()) {
            abort(409, 'Pengajuan tidak memiliki item untuk diputuskan.');
        }

        if ($allItems->contains(fn ($item) => strtolower(trim((string) ($item->approval_status ?? 'pending'))) === 'pending')) {
            return null;
        }

        $approved = $allItems->where('approval_status', 'approved')->count();
        $rejected = $allItems->where('approval_status', 'rejected')->count();
        $deferred = $allItems->where('approval_status', 'deferred')->count();
        $nextStatus = $approved > 0 ? 'Disetujui' : ($deferred > 0 && $rejected === 0 ? 'Ditangguhkan' : 'Ditolak');
        $previousStatus = $assetRequest->status;

        $assetRequest->update([
            'status' => $nextStatus,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'approval_notes' => $nextStatus === 'Ditolak' && $rejected === $allItems->count()
                ? 'Semua item ditolak.'
                : $assetRequest->approval_notes,
        ]);
        $completionEvent = $this->recordDecisionEvent($assetRequest, 'request_decisions_completed', $previousStatus, $nextStatus);

        $deferredAssetItems = $assetRequest->items->where('approval_status', 'deferred');
        if ($deferredAssetItems->count() > 0) {
            $this->rolloverDeferredItems($assetRequest, $deferredAssetItems);
        }

        $deferredServiceItems = $assetRequest->serviceItems->where('approval_status', 'deferred');
        if ($deferredServiceItems->count() > 0) {
            $this->rolloverDeferredServiceItems($assetRequest, $deferredServiceItems);
        }
        return $completionEvent;
    }

    private function recordDecisionEvent(
        AssetRequest $assetRequest,
        string $action,
        ?string $fromStatus,
        ?string $toStatus,
        ?string $notes = null,
        ?int $assetItemId = null,
        ?int $serviceItemId = null,
        array $metadata = []
    ): AssetRequestDecisionEvent {
        return AssetRequestDecisionEvent::create([
            'asset_request_id' => $assetRequest->id,
            'asset_request_item_id' => $assetItemId,
            'service_request_item_id' => $serviceItemId,
            'actor_id' => Auth::id(),
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }

    private function nextRequestPeriod(AssetRequest $assetRequest): Carbon
    {
        $source = Carbon::create(
            (int) ($assetRequest->period_year ?? $assetRequest->created_at->year),
            (int) ($assetRequest->period_month ?? $assetRequest->created_at->month),
            1
        );

        return $source->addMonth();
    }

    private function rolloverDeferredItems(AssetRequest $assetRequest, $deferredItems): void
    {
        $nextMonth = $this->nextRequestPeriod($assetRequest);
        $targetMonth = $nextMonth->month;
        $targetYear = $nextMonth->year;

        $existingDraft = AssetRequest::where('unit_id', $assetRequest->unit_id)
            ->where('period_month', $targetMonth)
            ->where('period_year', $targetYear)
            ->where('request_type', AssetRequest::TYPE_ASET)
            ->where('jenis_barang', $assetRequest->jenis_barang)
            ->where('kategori_barang', $assetRequest->kategori_barang)
            ->where('status', 'Pending')
            ->lockForUpdate()
            ->first();

        if (! $existingDraft) {
            $existingDraft = AssetRequest::create([
                'requester_id' => $assetRequest->requester_id,
                'unit_id' => $assetRequest->unit_id,
                'request_type' => AssetRequest::TYPE_ASET,
                'period_month' => $targetMonth,
                'period_year' => $targetYear,
                'jenis_barang' => $assetRequest->jenis_barang,
                'kategori_barang' => $assetRequest->kategori_barang,
                'alasan_pengajuan' => $assetRequest->alasan_pengajuan,
                'priority' => $assetRequest->priority,
                'reason' => $assetRequest->reason . ' (Rollover dari bulan ' . $assetRequest->period_month . '/' . $assetRequest->period_year . ')',
                'status' => 'Pending',
            ]);
        }

        foreach ($deferredItems as $item) {
            $newItem = $existingDraft->items()->create([
                'item_type' => $item->item_type,
                'sifat_barang' => $item->sifat_barang,
                'asset_type_id' => $item->asset_type_id,
                'item_name' => $item->item_name,
                'specification' => $item->specification,
                'category' => $item->category,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'estimated_price_per_unit' => $item->estimated_price_per_unit,
                'approval_status' => 'pending',
                'rolled_from_item_id' => $item->id,
                'unit_id' => $item->unit_id,
                'priority' => $item->priority,
                'alasan_pengajuan' => $item->alasan_pengajuan,
                'reason' => $item->reason,
                'related_asset_id' => $item->related_asset_id,
            ]);

            RolloverLog::create([
                'original_item_id' => $item->id,
                'new_item_id' => $newItem->id,
                'actor_id' => Auth::id(),
                'source_month' => $assetRequest->period_month,
                'source_year' => $assetRequest->period_year,
                'target_month' => $targetMonth,
                'target_year' => $targetYear,
                'reason' => $item->approval_notes ?? 'Ditangguhkan oleh Rektor',
            ]);
            $this->recordDecisionEvent($assetRequest, 'item_rolled_over', 'deferred', 'pending', $item->approval_notes, $item->id, null, [
                'new_item_id' => $newItem->id,
                'target_request_id' => $existingDraft->id,
                'target_month' => $targetMonth,
                'target_year' => $targetYear,
            ]);
        }

        session()->flash('rollover_notification', [
            'count' => $deferredItems->count(),
            'month' => $targetMonth,
            'year' => $targetYear,
        ]);
    }

    private function rolloverDeferredServiceItems(AssetRequest $assetRequest, $deferredItems): void
    {
        $nextMonth = $this->nextRequestPeriod($assetRequest);
        $targetMonth = $nextMonth->month;
        $targetYear = $nextMonth->year;

        $existingDraft = AssetRequest::where('unit_id', $assetRequest->unit_id)
            ->where('period_month', $targetMonth)
            ->where('period_year', $targetYear)
            ->where('request_type', 'jasa')
            ->where('service_category', $assetRequest->service_category)
            ->where('status', 'Pending')
            ->lockForUpdate()
            ->first();

        if (! $existingDraft) {
            $existingDraft = AssetRequest::create([
                'requester_id' => $assetRequest->requester_id,
                'unit_id' => $assetRequest->unit_id,
                'period_month' => $targetMonth,
                'period_year' => $targetYear,
                'request_type' => 'jasa',
                'service_category' => $assetRequest->service_category,
                'alasan_pengajuan' => null,
                'priority' => $assetRequest->priority,
                'reason' => $assetRequest->reason . ' (Rollover dari bulan ' . $assetRequest->period_month . '/' . $assetRequest->period_year . ')',
                'status' => 'Pending',
            ]);
        }

        foreach ($deferredItems as $item) {
            $newItem = $existingDraft->serviceItems()->create([
                'unit_id' => $item->unit_id,
                'priority' => $item->priority,
                'alasan_pengajuan' => null,
                'reason' => $item->reason,
                'service_category' => $item->service_category,
                'item_name' => $item->item_name,
                'specification' => $item->specification,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'estimated_price_per_unit' => $item->estimated_price_per_unit,
                'service_data' => $item->service_data,
                'attachment_file' => $item->attachment_file,
                'approval_status' => 'pending',
                'rolled_from_item_id' => $item->id,
            ]);

            ServiceRolloverLog::create([
                'original_item_id' => $item->id,
                'new_item_id' => $newItem->id,
                'actor_id' => Auth::id(),
                'source_month' => $assetRequest->period_month,
                'source_year' => $assetRequest->period_year,
                'target_month' => $targetMonth,
                'target_year' => $targetYear,
                'reason' => $item->approval_notes ?? 'Ditangguhkan oleh Rektor',
            ]);
            $this->recordDecisionEvent($assetRequest, 'service_item_rolled_over', 'deferred', 'pending', $item->approval_notes, null, $item->id, [
                'new_item_id' => $newItem->id,
                'target_request_id' => $existingDraft->id,
                'target_month' => $targetMonth,
                'target_year' => $targetYear,
            ]);
        }

        session()->flash('rollover_notification', [
            'count' => $deferredItems->count(),
            'month' => $targetMonth,
            'year' => $targetYear,
        ]);
    }
}
