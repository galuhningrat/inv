<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetType;
use App\Models\IntangibleAsset;
use App\Models\Location;
use App\Models\QrCode;
use App\Models\Unit;
use App\Support\AssetSensitiveData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Asset::class);

                $view = $request->input('view', 'semua');
        $user = $request->user();
        $isGlobalRole = $user && in_array($user->level, ['Admin', 'Sarpras', 'Rektor'], true);
        $hasUnit = $user && ! empty($user->unit_id);
        $requestedUnitId = $request->filled('unit_id') ? (int) $request->input('unit_id') : null;

        if (! $isGlobalRole && $hasUnit) {
            $activeUnitId = $requestedUnitId ?: (int) $user->unit_id;
            $isForeignUnit = $activeUnitId !== (int) $user->unit_id;
        } else {
            $activeUnitId = $requestedUnitId;
            $isForeignUnit = false;
        }

        \Illuminate\Support\Facades\View::share('activeUnitId', $activeUnitId);
        \Illuminate\Support\Facades\View::share('isForeignUnit', $isForeignUnit);
        \Illuminate\Support\Facades\View::share('isGlobalRole', $isGlobalRole);

        $assetTypes = AssetType::getOrdered();
        $units = Unit::whereNotNull('category')->orderBy('type')->orderBy('name')->get();

        if ($view === 'non-fisik') {
            return $this->indexNonFisik($request, $assetTypes, $units, $view, $activeUnitId, $isForeignUnit);
        }

        if ($view === 'semua') {
            return $this->indexSemua($request, $assetTypes, $units, $view, $activeUnitId, $isForeignUnit);
        }

        $query = AssetBatch::with(['assetType', 'assets.unit'])
            ->withCount([
                'assets',
                'assets as tersedia_count' => fn ($q) => $q->where('status', 'Tersedia'),
                'assets as dipinjam_count' => fn ($q) => $q->where('status', 'Dipinjam'),
                'assets as maintenance_count' => fn ($q) => $q->where('status', 'Maintenance'),
                'assets as diganti_count' => fn ($q) => $q->where('status', 'Diganti'),
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('brand', 'ILIKE', "%{$search}%")
                    ->orWhere('model', 'ILIKE', "%{$search}%");
            });
        }
        if ($request->filled('type')) {
            $query->whereHas('assetType', fn ($q) => $q->where('code', $request->type));
        }
        $effectiveUnitId = $activeUnitId ?: ($request->filled('unit_id') ? (int) $request->unit_id : null);
        if ($effectiveUnitId) {
            $query->whereHas('assets', fn ($q) => $q->where('unit_id', $effectiveUnitId));
        }
        if ($request->filled('status')) {
            $query->whereHas('assets', fn ($q) => $q->where('status', $request->status));
        }

        $batches = $query->orderBy('created_at', 'desc')->get();
        $batches->each(fn (AssetBatch $batch) => AssetSensitiveData::maskBatch($batch, auth()->user()));

        if ($request->filled('status')) {
            $assetQuery = Asset::with(['batch.assetType', 'unit'])
                ->where('status', $request->status);

            if ($request->filled('search')) {
                $search = $request->search;
                $assetQuery->where(function ($q) use ($search) {
                    $q->where('asset_id', 'ILIKE', "%{$search}%")
                        ->orWhere('legacy_code', 'ILIKE', "%{$search}%")
                        ->orWhere('serial_number', 'ILIKE', "%{$search}%")
                        ->orWhereHas('batch', fn ($b) => $b->where('name', 'ILIKE', "%{$search}%")->orWhere('brand', 'ILIKE', "%{$search}%"));
                });
            }
            if ($request->filled('type')) {
                $assetQuery->whereHas('batch.assetType', fn ($q) => $q->where('code', $request->type));
            }
            if ($effectiveUnitId) {
                $assetQuery->where('unit_id', $effectiveUnitId);
            }

            $assets = $assetQuery->get();
            $assets = AssetSensitiveData::maskCollection($assets, auth()->user());

            return view('assets-inv.index', [
                'assets' => $assets,
                'assetTypes' => $assetTypes,
                'units' => $units,
                'isGrouped' => false,
                'view' => $view,
            ]);
        }

        return view('assets-inv.index', [
            'grouped' => $batches,
            'assetTypes' => $assetTypes,
            'units' => $units,
            'isGrouped' => true,
            'view' => $view,
        ]);
    }

    private function indexNonFisik(Request $request, $assetTypes, $units, $view, ?int $activeUnitId = null)
    {
        $this->authorize('viewAny', IntangibleAsset::class);

        $search = $request->input('search');
        $unitId = $request->input('unit_id');
        $status = $request->input('status');

        $query = IntangibleAsset::with('unit');
        if ($activeUnitId) {
            $query->where('unit_id', $activeUnitId);
        } elseif ($unitId) {
            $query->where('unit_id', $unitId);
        }

        if ($request->filled('type')) {
            $query->whereRaw('1 = 0');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('vendor', 'ILIKE', "%{$search}%")
                    ->orWhere('asset_code', 'ILIKE', "%{$search}%");
            });
        }
        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        if ($status) {
            if ($status === 'Tersedia') {
                $query->where('status', 'Aktif');
            } elseif ($status === 'Kadaluarsa') {
                $query->where('status', 'Kadaluarsa');
            } elseif (in_array($status, ['Belum Aktif', 'Ditangguhkan', 'Dihentikan'])) {
                $query->where('status', $status);
            }
        }

        $nonFisikItems = $query->orderBy('created_at', 'desc')->get();
        $groupedNonFisik = $nonFisikItems
            ->groupBy(fn ($i) => $i->name.'|'.$i->category.'|'.$i->vendor)
            ->map(function ($group) {
                $first = $group->first();

                return (object) [
                    'asset_code' => $first->asset_code,
                    'name' => $first->name,
                    'category' => $first->category,
                    'vendor' => $first->vendor,
                    'unit' => $first->unit,
                    'price' => $first->price,
                    'license_type' => $first->license_type,
                    'expiry_date' => $first->expiry_date,
                    'expiry_status_badge' => $first->expiry_status_badge,
                    'status' => $first->status,
                    'model' => $first,
                    'total_quantity' => $group->count(),
                    'kadaluarsa_count' => $group->where('status', 'Kadaluarsa')->count(),
                    'sample_id' => $first->id,
                ];
            })->values();

        return view('assets-inv.index', [
            'groupedNonFisik' => $groupedNonFisik,
            'nonFisikItems' => $nonFisikItems,
            'assetTypes' => $assetTypes,
            'units' => $units,
            'view' => $view,
            'isGrouped' => false,
            'lockedUnitId' => $activeUnitId,
            'isCrossUnitDirectory' => $isForeignUnit,
        ]);
    }

    private function indexSemua(Request $request, $assetTypes, $units, $view, ?int $activeUnitId = null)
    {
        $search = $request->input('search');
        $unitId = $request->input('unit_id');
        $status = $request->input('status');

        $physicalQuery = AssetBatch::with(['assetType', 'assets.unit'])
            ->withCount('assets as quantity')
            ->whereHas('assets');

        if ($search) {
            $physicalQuery->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('brand', 'ILIKE', "%{$search}%")
                    ->orWhere('model', 'ILIKE', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $physicalQuery->whereHas('assetType', fn ($q) => $q->where('code', $request->type));
        }

        $effectiveUnitId = $activeUnitId ?: ($unitId ? (int) $unitId : null);
        if ($effectiveUnitId) {
            $physicalQuery->whereHas('assets', fn ($q) => $q->where('unit_id', $effectiveUnitId));
        }
        if ($status && in_array($status, ['Tersedia', 'Dipinjam', 'Maintenance', 'Diganti'])) {
            $physicalQuery->whereHas('assets', fn ($q) => $q->where('status', $status));
        }

        $physicalGroups = $physicalQuery->get()->map(function ($batch) {
            $tersedia = $batch->assets->where('status', 'Tersedia')->count();
            $firstAsset = $batch->assets->first();
            $unitName = $firstAsset && $firstAsset->unit ? $firstAsset->unit->name : '-';

            return (object) [
                'type' => 'Fisik',
                'name' => $batch->name,
                'category_label' => $batch->assetType->name ?? '-',
                'unit_label' => $unitName,
                'quantity' => $batch->quantity,
                'status_label' => $tersedia.' Tersedia',
                'detail_route' => route('assets-inv.group-detail', ['batch_id' => $batch->id]),
            ];
        });

        $intangibleQuery = IntangibleAsset::with('unit');
        if (! Gate::allows('viewAny', IntangibleAsset::class)) {
            $intangibleQuery->whereRaw('1 = 0');
        } elseif ($effectiveUnitId) {
            $intangibleQuery->where('unit_id', $effectiveUnitId);
        }

        if ($request->filled('type')) {
            $intangibleQuery->whereRaw('1 = 0');
        }

        if ($search) {
            $intangibleQuery->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('vendor', 'ILIKE', "%{$search}%")
                    ->orWhere('asset_code', 'ILIKE', "%{$search}%");
            });
        }
        if ($unitId) {
            $intangibleQuery->where('unit_id', $unitId);
        }

        if ($status) {
            if ($status === 'Tersedia') {
                $intangibleQuery->where('status', 'Aktif');
            } elseif ($status === 'Kadaluarsa') {
                $intangibleQuery->where('status', 'Kadaluarsa');
            } elseif (in_array($status, ['Belum Aktif', 'Ditangguhkan', 'Dihentikan'])) {
                $intangibleQuery->where('status', $status);
            }
        }

        $intangibleGroups = $intangibleQuery->get()
            ->groupBy(fn ($i) => $i->name.'|'.$i->category.'|'.$i->vendor)
            ->map(function ($group) {
                $first = $group->first();
                $kadaluarsa = $group->where('status', 'Kadaluarsa')->count();

                if ($kadaluarsa > 0) {
                    $statusLabel = "{$kadaluarsa} Kadaluarsa";
                } elseif ($group->where('status', 'Dihentikan')->count() > 0) {
                    $statusLabel = 'Dihentikan';
                } elseif ($group->where('status', 'Ditangguhkan')->count() > 0) {
                    $statusLabel = 'Ditangguhkan';
                } elseif ($group->where('status', 'Belum Aktif')->count() > 0) {
                    $statusLabel = 'Belum Aktif';
                } else {
                    $statusLabel = 'Aktif';
                }

                return (object) [
                    'type' => 'Non-Fisik',
                    'name' => $first->name,
                    'category_label' => $first->category,
                    'unit_label' => $first->unit->name ?? '-',
                    'quantity' => $group->count(),
                    'status_label' => $statusLabel,
                    'detail_route' => route('intangible-assets.show', $first->sample_id ?? $first->id),
                ];
            });

        $combined = $physicalGroups->concat($intangibleGroups)->sortBy('name')->values();

        return view('assets-inv.index', [
            'combined' => $combined,
            'assetTypes' => $assetTypes,
            'units' => $units,
            'view' => $view,
            'isGrouped' => false,
        ]);
    }

    public function groupDetail(Request $request)
    {
        $this->authorize('viewAny', Asset::class);

        $batch = AssetBatch::with(['assetType', 'assets' => function ($q) {
            $q->orderBy('serial_number');
        }, 'assets.location_ref', 'assets.unit'])
            ->findOrFail($request->query('batch_id'));

        abort_if($batch->assets->isEmpty(), 404);
        $batch = AssetSensitiveData::maskBatch($batch, auth()->user());

        return view('assets-inv.group-detail', compact('batch'));
    }

    // ðŸ”¥ C.7 â€” hapus $orderedCodes, pakai getOrdered()
    public function editBatch(AssetBatch $batch)
    {
        Gate::authorize('manage-asset-batches');

        $assetTypes = AssetType::getOrdered();
        $fundingSources = ['Dana Yayasan', 'Hibah/Bantuan Pemerintah (LLDIKTI)', 'Dana Mandiri/UKT Mahasiswa', 'Kerja Sama Industri'];

        return view('assets-inv.edit-batch', compact('batch', 'assetTypes', 'fundingSources'));
    }

    public function updateBatch(Request $request, AssetBatch $batch)
    {
        Gate::authorize('manage-asset-batches');

        if ($request->has('price')) {
            $request->merge(['price' => preg_replace('/[^0-9]/', '', $request->input('price'))]);
        }
        if ($request->has('residual_value') && $request->input('residual_value') != '') {
            $request->merge(['residual_value' => preg_replace('/[^0-9]/', '', $request->input('residual_value'))]);
        }

        $schema = AssetType::getSchema($batch->assetType->code);

        // ðŸ”¥ dekomposisi hide_general
        $hideGeneral = $schema['hide_general'] ?? false;
        $hideBrand = $schema['hide_brand'] ?? $hideGeneral;
        $brandRequired = $schema['brand_required'] ?? ! $hideBrand;
        $isStaticAsset = $schema['is_static_asset'] ?? false;

        $rules = [
            'name' => 'required|string|max:255',
            'asset_type_id' => 'required|exists:asset_types,id',
            'brand' => $hideBrand
                ? 'nullable'
                : ($brandRequired ? 'required|string|max:255' : 'nullable|string|max:255'),
            'model' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'funding_source' => $isStaticAsset ? 'nullable' : 'nullable|string|max:100',
            'economic_life_years' => $isStaticAsset ? 'nullable' : 'nullable|integer|min:1|max:100',
            'residual_value' => $isStaticAsset ? 'nullable' : 'nullable|numeric|min:0',
        ];

        foreach ($schema as $key => $field) {
            if (isset($field['in_batch']) && $field['in_batch'] === true) {
                $rule = $field['required'] ? 'required' : 'nullable';
                if ($field['type'] === 'number') {
                    $rule .= '|numeric';
                } elseif ($field['type'] === 'select' && isset($field['options'])) {
                    $rule .= '|in:'.implode(',', array_keys($field['options']));
                } elseif ($field['type'] === 'file') {
                    $rule .= '|file|mimes:pdf,jpg,jpeg,png|max:5120';
                }
                $rules["category_data.{$key}"] = $rule;
            }
        }

        $validated = $request->validate($rules);

        if ($isStaticAsset) {
            $validated['funding_source'] = null;
            $validated['economic_life_years'] = null;
            $validated['residual_value'] = null;
        }

        $categoryData = $batch->category_data ?? [];
        $inputCategoryData = $request->input('category_data', []);

        foreach ($schema as $key => $field) {
            if (isset($field['in_batch'])) {
                if (($field['type'] ?? '') === 'file') {
                    if (! empty($field['multiple'])) {
                        if ($request->hasFile("category_data.{$key}")) {
                            $existingPaths = $categoryData[$key] ?? [];
                            if (! is_array($existingPaths)) {
                                $existingPaths = $existingPaths ? [$existingPaths] : [];
                            }

                            foreach ($request->file("category_data.{$key}") as $file) {
                                if ($file->isValid()) {
                                    $existingPaths[] = $file->store('legal-documents/batch', 'local');
                                }
                            }
                            $categoryData[$key] = $existingPaths;
                        }
                    } else {
                        if ($request->hasFile("category_data.{$key}")) {
                            $file = $request->file("category_data.{$key}");
                            if ($file->isValid()) {
                                $this->deleteStoredDocument($categoryData[$key] ?? null);
                                $categoryData[$key] = $file->store('legal-documents/batch', 'local');
                            }
                        }
                    }
                } else {
                    if (isset($inputCategoryData[$key])) {
                        $categoryData[$key] = $inputCategoryData[$key];
                    }
                }
            }
        }

        $batch->update([
            'asset_type_id' => $validated['asset_type_id'],
            'name' => $validated['name'],
            'brand' => $validated['brand'] ?? null,
            'model' => $validated['model'] ?? null,
            'price' => $validated['price'],
            'purchase_date' => $validated['purchase_date'],
            'funding_source' => $validated['funding_source'] ?? null,
            'economic_life_years' => $validated['economic_life_years'] ?? null,
            'residual_value' => $validated['residual_value'] ?? null,
            'category_data' => $categoryData,
        ]);

        ActivityLog::record('UPDATE', "Mengupdate data induk aset: {$batch->name}");

        return redirect()->route('assets-inv.group-detail', ['batch_id' => $batch->id])
            ->with('success', 'Data Induk (Batch) berhasil diupdate!');
    }

    public function create()
    {
        $categories = \App\Models\AssetCategory::with(['types' => function ($q) {
            $q->orderBy('name');
        }])->orderBy('name')->get();

        $units = Unit::with('locations')->whereNotNull('category')->orderBy('category')->orderBy('name')->get();
        $usersByLevel = \App\Models\User::orderBy('name')->get()->groupBy('level');
        $fundingSources = ['Dana Yayasan', 'Hibah/Bantuan Pemerintah (LLDIKTI)', 'Dana Mandiri/UKT Mahasiswa', 'Kerja Sama Industri'];

        $schemas = [];
        foreach (\App\Models\AssetType::all() as $type) {
            $schemas[$type->id] = \App\Models\AssetType::getSchema($type->code);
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

        return view('assets-inv.create', compact('categories', 'units', 'usersByLevel', 'unitsForJs', 'fundingSources', 'schemas'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Asset::class);

        $request->validate([
            'asset_type_id' => 'required|exists:asset_types,id',
        ]);

        if ($request->has('price')) {
            $request->merge(['price' => preg_replace('/[^0-9]/', '', $request->input('price'))]);
        }
        if ($request->has('residual_value') && $request->input('residual_value') != '') {
            $request->merge(['residual_value' => preg_replace('/[^0-9]/', '', $request->input('residual_value'))]);
        }

        $assetType = AssetType::find($request->input('asset_type_id'));

        if (! $assetType) {
            return back()->withInput()->with('error', 'Data Jenis Aset tidak ditemukan di database. Silakan muat ulang (refresh) halaman ini dan coba lagi.');
        }

        $schema = AssetType::getSchema($assetType->code);

        // ðŸ”¥ dekomposisi hide_general
        $hideGeneral = $schema['hide_general'] ?? false;
        $hideBrand = $schema['hide_brand'] ?? $hideGeneral;
        $hideSerial = $schema['hide_serial_number'] ?? $hideGeneral;
        $brandRequired = $schema['brand_required'] ?? ! $hideBrand;
        $serialRequired = $schema['serial_number_required'] ?? ! $hideSerial;
        $isStaticAsset = $schema['is_static_asset'] ?? false;

        $unit = Unit::find($request->input('unit_id'));
        $hasLocations = $unit && $unit->locations()->exists();

        $rules = [
            'name' => 'required|string|max:255',
            'asset_type_id' => 'required|exists:asset_types,id',
            'price' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'brand' => $hideBrand
                ? 'nullable'
                : ($brandRequired ? 'required|string|max:255' : 'nullable|string|max:255'),
            'model' => 'nullable|string|max:255',
            'unit_id' => $isStaticAsset ? 'nullable' : 'required|exists:units,id',
            'location_id' => ($isStaticAsset || ! $hasLocations) ? 'nullable|exists:locations,id' : 'required|exists:locations,id',
            'location_detail' => $isStaticAsset ? 'nullable|string|max:255' : ($hasLocations ? 'nullable|string|max:255' : 'required|string|max:255'),
            'funding_source' => $isStaticAsset ? 'nullable' : 'nullable|string|max:100',
            'economic_life_years' => $isStaticAsset ? 'nullable' : 'nullable|integer|min:1|max:100',
            'residual_value' => $isStaticAsset ? 'nullable' : 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:1|max:100',
            'conditions' => 'required|array',
            'conditions.*' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'penanggung_jawab_id' => 'nullable|exists:users,id',
        ];

        // ðŸ”¥ serial rule decomposition
        if (! $hideSerial) {
            $rules['serial_numbers'] = 'nullable|array';
            $rules['serial_numbers.*'] = ['nullable', 'string', 'distinct', Rule::unique('assets', 'serial_number')->whereNull('deleted_at')];
        }

        $customMessages = [
            'serial_numbers.*.unique' => 'Nomor Seri Pabrik (S/N) ini sudah terdaftar di sistem. Silakan gunakan nomor seri yang lain.',
            'serial_numbers.*.required' => 'Nomor Seri Pabrik (S/N) wajib diisi.',
            'serial_numbers.*.distinct' => 'Terdapat Nomor Seri (S/N) yang sama di dalam form ini. Pastikan setiap unit memiliki nomor seri yang berbeda.',
        ];

        foreach ($schema as $key => $field) {
            if (isset($field['type']) && $field['type'] !== 'hidden') {
                $rule = $field['required'] ? 'required' : 'nullable';
                if ($field['type'] === 'number') {
                    $rule .= '|numeric';
                } elseif ($field['type'] === 'select' && isset($field['options'])) {
                    $rule .= '|in:'.implode(',', array_keys($field['options']));
                } elseif ($field['type'] === 'file') {
                    if (! empty($field['multiple'])) {
                        $rules["category_data.{$key}"] = $rule.'|array';
                        $rules["category_data.{$key}.*"] = 'file|mimes:pdf,jpg,jpeg,png|max:5120';

                        continue;
                    } else {
                        $rule .= '|file|mimes:pdf,jpg,jpeg,png|max:5120';
                    }
                }

                if (isset($field['rules'])) {
                    if (is_array($field['rules'])) {
                        $rule .= '|'.implode('|', $field['rules']);
                    } else {
                        $rule .= '|'.$field['rules'];
                    }
                }

                if (isset($field['messages'])) {
                    foreach ($field['messages'] as $ruleName => $msg) {
                        if (isset($field['in_unit'])) {
                            $customMessages["unit_data.*.{$key}.{$ruleName}"] = $msg;
                        }
                        if (isset($field['in_batch'])) {
                            $customMessages["category_data.{$key}.{$ruleName}"] = $msg;
                        }
                    }
                }

                if (isset($field['in_batch'])) {
                    $rules["category_data.{$key}"] = $rule;
                }
                if (isset($field['in_unit'])) {
                    $rules["unit_data.*.{$key}"] = $rule;
                }
            }
        }

        $validated = $request->validate($rules, $customMessages);

        if ($isStaticAsset) {
            $validated['funding_source'] = null;
            $validated['economic_life_years'] = null;
            $validated['residual_value'] = null;
            $validated['unit_id'] = null;
            $validated['location_id'] = null;
            $validated['location_detail'] = null;
        }

        $locationName = ! empty($validated['location_id']) ? Location::find($validated['location_id'])->name : null;
        $locationString = trim(collect([$locationName, $validated['location_detail'] ?? null])->filter()->implode(' - '));

        DB::beginTransaction();
        try {
            $categoryData = $request->input('category_data', []);
            if ($request->hasFile('category_data')) {
                foreach ($request->file('category_data') as $key => $fileOrFiles) {
                    if (is_array($fileOrFiles)) {
                        $paths = [];
                        foreach ($fileOrFiles as $file) {
                            if ($file->isValid()) {
                                $paths[] = $file->store('legal-documents/batch', 'local');
                            }
                        }
                        $categoryData[$key] = $paths;
                    } elseif ($fileOrFiles->isValid()) {
                        $categoryData[$key] = $fileOrFiles->store('legal-documents/batch', 'local');
                    }
                }
            }

            $batch = AssetBatch::create([
                'asset_type_id' => $validated['asset_type_id'],
                'name' => $validated['name'],
                'brand' => $validated['brand'] ?? null,
                'model' => $validated['model'] ?? null,
                'price' => $validated['price'],
                'purchase_date' => $validated['purchase_date'],
                'funding_source' => $validated['funding_source'] ?? null,
                'economic_life_years' => $validated['economic_life_years'] ?? null,
                'residual_value' => $validated['residual_value'] ?? null,
                'category_data' => $categoryData,
            ]);

            $created = 0;

            for ($i = 0; $i < $validated['quantity']; $i++) {
                $imagePath = $request->hasFile("images.$i")
                    ? $request->file("images.$i")->store('assets', 'public')
                    : null;

                $unitData = $request->input("unit_data.{$i}", []);
                if ($request->hasFile("unit_data.{$i}")) {
                    foreach ($request->file("unit_data.{$i}") as $key => $file) {
                        if (is_object($file) && $file->isValid()) {
                            $unitData[$key] = $file->store('legal-documents/unit', 'local');
                        }
                    }
                }

                $newAssetId = Asset::generateAssetId($assetType->id, $validated['unit_id'] ?? null);

                $asset = Asset::create([
                    'asset_id' => $newAssetId,
                    'asset_batch_id' => $batch->id,
                    'serial_number' => $validated['serial_numbers'][$i] ?? null,
                    'location' => $locationString,
                    'location_id' => $validated['location_id'] ?? null,
                    'location_detail' => $validated['location_detail'] ?? null,
                    'unit_id' => $validated['unit_id'] ?? null,
                    'condition' => $validated['conditions'][$i],
                    'status' => 'Tersedia',
                    'image' => $imagePath,
                    'qr_code' => QrCode::generateCodeContent($assetType->code),
                    'penanggung_jawab_id' => $validated['penanggung_jawab_id'] ?? null,
                    'unit_data' => $unitData,
                ]);

                QrCode::create([
                    'qr_code_id' => 'QCD-'.str_pad($asset->id, 3, '0', STR_PAD_LEFT),
                    'asset_id' => $asset->id,
                    'code_content' => $asset->qr_code,
                    'status' => 'Aktif',
                ]);

                $created++;
            }

            DB::commit();

            ActivityLog::record('CREATE', "Menambahkan batch aset baru: {$batch->name} ({$created} unit)");

            return redirect()->route('assets-inv.index')
                ->with('success', "Batch aset & {$created} unit berhasil ditambahkan!")
                ->with('draft_cleanup', true);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan aset: '.$e->getMessage());
        }
    }

    public function show(Asset $asset)
    {
        $this->authorize('view', $asset);

        $asset->load([
            'batch.assetType',
            'qrCodes',
            'borrowings' => function ($query) {
                $query->with('items')->latest('borrowings.created_at')->limit(10);
            },
            'borrowingItems.borrowing',
            'maintenances' => function ($query) {
                $query->latest()->limit(10);
            },
            'unit',
            'location_ref',
            'replacement',
            'replaces',
        ]);
        $asset = AssetSensitiveData::mask($asset, auth()->user());

        return view('assets-inv.show', compact('asset'));
    }

    // ðŸ”¥ C.7 â€” hapus $orderedCodes
    public function edit(Asset $asset)
    {
        $this->authorize('update', $asset);

        $assetTypes = AssetType::getOrdered();

        $units = Unit::with('locations')->whereNotNull('category')->orderBy('category')->orderBy('name')->get();
        $usersByLevel = \App\Models\User::orderBy('name')->get()->groupBy('level');
        $fundingSources = ['Dana Yayasan', 'Hibah/Bantuan Pemerintah (LLDIKTI)', 'Dana Mandiri/UKT Mahasiswa', 'Kerja Sama Industri'];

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

        $schemas = [];
        foreach (AssetType::all() as $type) {
            $schemas[$type->id] = AssetType::getSchema($type->code);
        }

        return view('assets-inv.edit', compact('asset', 'assetTypes', 'units', 'usersByLevel', 'unitsForJs', 'fundingSources', 'schemas'));
    }

    public function update(Request $request, Asset $asset)
    {
        $this->authorize('update', $asset);

        $assetType = $asset->batch->assetType;
        $schema = AssetType::getSchema($assetType->code);

        // ðŸ”¥ dekomposisi hide_general
        $hideGeneral = $schema['hide_general'] ?? false;
        $hideSerial = $schema['hide_serial_number'] ?? $hideGeneral;
        $serialRequired = $schema['serial_number_required'] ?? ! $hideSerial;
        $isStaticAsset = $schema['is_static_asset'] ?? false;

        $rules = [
            'unit_id' => $isStaticAsset ? 'nullable' : 'required|exists:units,id',
            'location_id' => $isStaticAsset ? 'nullable|exists:locations,id' : 'nullable|exists:locations,id',
            'location_detail' => $isStaticAsset ? 'nullable|string|max:255' : 'nullable|string|max:255',
            'legacy_code' => 'nullable|string|max:150',
            'serial_number' => $hideSerial
                ? 'nullable'
                : ['nullable', 'string', Rule::unique('assets', 'serial_number')->ignore($asset->id)->whereNull('deleted_at')],
            'condition' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'penanggung_jawab_id' => 'nullable|exists:users,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $unitDataRules = [];
        $customMessages = [];

        foreach ($schema as $key => $field) {
            if (isset($field['in_unit']) && $field['in_unit'] === true) {
                $rule = $field['required'] ? 'required' : 'nullable';
                if ($field['type'] === 'number') {
                    $rule .= '|numeric';
                } elseif ($field['type'] === 'select' && isset($field['options'])) {
                    $rule .= '|in:'.implode(',', array_keys($field['options']));
                } elseif ($field['type'] === 'file') {
                    $rule .= '|file|mimes:pdf,jpg,jpeg,png|max:5120';
                }

                if (isset($field['rules'])) {
                    if (is_array($field['rules'])) {
                        $rule .= '|'.implode('|', $field['rules']);
                    } else {
                        $rule .= '|'.$field['rules'];
                    }
                }

                if (isset($field['messages'])) {
                    foreach ($field['messages'] as $ruleName => $msg) {
                        $customMessages["unit_data.{$key}.{$ruleName}"] = $msg;
                    }
                }

                $unitDataRules["unit_data.{$key}"] = $rule;
            }
        }

        $validated = $request->validate($rules);
        $request->validate($unitDataRules, $customMessages);

        if (! $isStaticAsset) {
            $unit = Unit::find($validated['unit_id']);
            $hasLocations = $unit && $unit->locations()->exists();

            if ($hasLocations && empty($validated['location_id'])) {
                return back()->withErrors(['location_id' => 'Lokasi Spesifik wajib diisi untuk unit ini.'])->withInput();
            }

            if (! $hasLocations && empty($validated['location_detail'])) {
                return back()->withErrors(['location_detail' => 'Detail Penempatan wajib diisi karena unit ini belum memiliki daftar lokasi spesifik.'])->withInput();
            }
        }

        $locationName = ! empty($validated['location_id']) ? Location::find($validated['location_id'])->name : null;
        $locationString = trim(collect([$locationName, $validated['location_detail'] ?? null])->filter()->implode(' - '));

        if (empty($locationString)) {
            $locationString = $asset->location;
        }

        $unitData = $asset->unit_data ?? [];
        $inputUnitData = $request->input('unit_data', []);

        foreach ($schema as $key => $field) {
            if (isset($field['in_unit'])) {
                if (($field['type'] ?? '') === 'file') {
                    if ($request->hasFile("unit_data.{$key}")) {
                        $file = $request->file("unit_data.{$key}");
                        if ($file->isValid()) {
                            $this->deleteStoredDocument($unitData[$key] ?? null);
                            $unitData[$key] = $file->store('legal-documents/unit', 'local');
                        }
                    }
                } else {
                    if (isset($inputUnitData[$key])) {
                        $unitData[$key] = $inputUnitData[$key];
                    }
                }
            }
        }

        $asset->unit_id = $validated['unit_id'] ?? null;
        $asset->location_id = $validated['location_id'] ?? null;
        $asset->location_detail = $validated['location_detail'] ?? null;
        $asset->location = $locationString;
        $asset->legacy_code = $validated['legacy_code'] ?? null;
        $asset->serial_number = $validated['serial_number'] ?? null;
        $asset->condition = $validated['condition'];
        $asset->penanggung_jawab_id = $validated['penanggung_jawab_id'] ?? null;
        $asset->unit_data = $unitData;

        if ($request->hasFile('image')) {
            if ($asset->image && Storage::disk('public')->exists($asset->image)) {
                Storage::disk('public')->delete($asset->image);
            }
            $asset->image = $request->file('image')->store('assets', 'public');
        }

        $asset->save();

        ActivityLog::record('UPDATE', "Mengupdate unit aset: {$asset->asset_id}");

        return redirect()->route('assets-inv.group-detail', ['batch_id' => $asset->asset_batch_id])
            ->with('success', 'Data unit aset berhasil diupdate!');
    }

    public function destroy(Asset $asset)
    {
        $this->authorize('delete', $asset);

        $batchId = $asset->asset_batch_id;

        try {
            $assetId = $asset->asset_id;
            $batchName = $asset->batch->name ?? '-';

            if ($asset->image && Storage::disk('public')->exists($asset->image)) {
                Storage::disk('public')->delete($asset->image);
            }

            $asset->qrCodes()->update([
                'status' => 'Nonaktif',
                'scan_token_hash' => null,
                'scan_token_ciphertext' => null,
                'token_rotated_at' => now(),
            ]);
            $asset->qrCodes()->delete();
            $asset->delete();

            ActivityLog::record('DELETE', "Menghapus unit aset: {$assetId} dari batch {$batchName}");

            $sisaUnit = Asset::where('asset_batch_id', $batchId)->count();

            if ($sisaUnit == 0) {
                AssetBatch::find($batchId)?->delete();

                return redirect()->route('assets-inv.index')->with('success', 'Unit aset terakhir dihapus, beserta data batchnya.');
            }

            return redirect()->route('assets-inv.group-detail', ['batch_id' => $batchId])
                ->with('success', '1 unit aset berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('assets-inv.index')
                ->with('error', 'Gagal menghapus aset: '.$e->getMessage());
        }
    }

    public function generateQrCode(Request $request)
    {
        Gate::authorize('manage-qr-codes');
        $assetTypeId = $request->asset_type_id;
        $qrCode = $this->generateUniqueQrCode($assetTypeId);

        return response()->json(['qr_code' => $qrCode]);
    }

    private function generateUniqueQrCode($assetTypeId)
    {
        $type = AssetType::find($assetTypeId);
        $prefix = $type ? $type->code : 'AST';
        $attempts = 0;
        do {
            $timestamp = base_convert(time() + $attempts, 10, 36);
            $random = strtoupper(Str::random(6));
            $qrCode = "{$prefix}-{$timestamp}-{$random}";
            $exists = Asset::where('qr_code', $qrCode)->exists();
            $attempts++;
        } while ($exists && $attempts < 10);

        return $qrCode;
    }

    public function bulkDelete(Request $request)
    {
        $this->authorize('delete', Asset::class);
        try {
            $ids = $request->ids;
            $types = $request->types;
            $deleted = 0;
            DB::beginTransaction();

            foreach ($ids as $index => $id) {
                $type = $types[$index] ?? 'asset';

                if ($type === 'batch') {
                    $batch = AssetBatch::find($id);
                    if ($batch) {
                        foreach ($batch->assets as $asset) {
                            if ($asset->image && Storage::disk('public')->exists($asset->image)) {
                                Storage::disk('public')->delete($asset->image);
                            }
                            $asset->qrCodes()->update([
                                'status' => 'Nonaktif',
                                'scan_token_hash' => null,
                                'scan_token_ciphertext' => null,
                                'token_rotated_at' => now(),
                            ]);
                            $asset->qrCodes()->delete();
                            $asset->delete();
                            $deleted++;
                        }
                        $batch->delete();
                    }
                } else {
                    $asset = Asset::find($id);
                    if ($asset) {
                        if ($asset->image && Storage::disk('public')->exists($asset->image)) {
                            Storage::disk('public')->delete($asset->image);
                        }
                        $asset->qrCodes()->update([
                            'status' => 'Nonaktif',
                            'scan_token_hash' => null,
                            'scan_token_ciphertext' => null,
                            'token_rotated_at' => now(),
                        ]);
                        $asset->qrCodes()->delete();
                        $asset->delete();
                        $deleted++;
                    }
                }
            }

            ActivityLog::record('BULK_DELETE', "Menghapus {$deleted} aset secara massal");

            DB::commit();

            return response()->json(['success' => true, 'message' => "{$deleted} aset berhasil dihapus."]);
        } catch (\Exception $e) {
            DB::rollback();

            ActivityLog::record('ERROR', 'Gagal menghapus aset secara massal: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Gagal menghapus aset: '.$e->getMessage()], 500);
        }
    }

    public function showModal(Asset $asset)
    {
        $user = auth()->user();
        $canViewViaMaintenance = $user && $user->can('viewAny', \App\Models\Maintenance::class)
            && $asset->maintenances()->exists();
        $canViewViaBorrowing = $user && $user->can('viewAny', \App\Models\Borrowing::class)
            && ($asset->borrowings()->exists() || $asset->borrowingItems()->exists());

        if (! $canViewViaMaintenance && ! $canViewViaBorrowing) {
            $this->authorize('view', $asset);
        }

        $asset->load(['batch.assetType', 'qrCodes', 'borrowings.items', 'borrowingItems.borrowing', 'maintenances']);
        $asset = AssetSensitiveData::mask($asset, $user);

        return response()->json(['html' => view('assets-inv.modal-detail', compact('asset'))->render()]);
    }

    public function downloadDocument(Request $request, Asset $asset, string $scope, string $key, ?int $index = null)
    {
        $this->authorize('viewSensitive', $asset);

        $asset->loadMissing('batch.assetType');
        $schema = AssetType::getSchema($asset->batch?->assetType?->code ?? '');
        abort_unless(isset($schema[$key]) && ($schema[$key]['type'] ?? null) === 'file', 404);
        abort_unless(($scope === 'batch' && ! empty($schema[$key]['in_batch'])) || ($scope === 'unit' && ! empty($schema[$key]['in_unit'])), 404);

        $values = $scope === 'batch'
            ? (array) ($asset->batch?->category_data ?? [])
            : (array) ($asset->unit_data ?? []);
        $path = $values[$key] ?? null;
        if (is_array($path)) {
            abort_if($index === null || ! array_key_exists($index, $path), 404);
            $path = $path[$index];
        } else {
            abort_if($index !== null, 404);
        }

        abort_unless(is_string($path) && str_starts_with($path, 'legal-documents/'.$scope.'/'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->download($path);
            }
        }

        abort(404);
    }

    private function deleteStoredDocument(?string $path): void
    {
        if (! $path) {
            return;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
    }

    public function guide()
    {
        return view('assets-inv.guide');
    }
}
