<?php

namespace App\Http\Controllers;

use App\Exports\AssetsExport;
use App\Exports\BorrowingsExport;
use App\Exports\FinancialExport;
use App\Exports\IntangibleAssetsExport;
use App\Exports\MaintenanceCostSummaryExport;
use App\Exports\MaintenancesExport;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\IntangibleAsset;
use App\Models\Maintenance;
use App\Models\Unit;
use App\Support\AssetSensitiveData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private const ASSET_PDF_PART_SIZE = 500;

    private const TYPES = ['assets', 'intangible', 'borrowing', 'maintenance', 'financial'];

    private const INTANGIBLE_CATEGORIES = ['Software', 'HAKI/Paten', 'Jurnal Ilmiah', 'Domain/Hosting', 'Kurikulum'];

    public function index()
    {
        $allowedTypes = collect(self::TYPES)
            ->filter(fn ($type) => Gate::allows('view-report', $type))
            ->values();
        $canFilterUnit = Gate::allows('filter-report-units');
        $units = $canFilterUnit ? Unit::orderBy('category')->orderBy('name')->get() : collect();

        return view('reports.index', compact('allowedTypes', 'canFilterUnit', 'units'));
    }

    public function generate(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        $assetReportMode = null;
        $assetTotalUnits = null;
        $assetPartCount = null;
        if ($type === 'assets') {
            $assetTotalUnits = (clone $this->physicalAssetsQuery($filters))->count();
            $assetReportMode = $assetTotalUnits > self::ASSET_PDF_PART_SIZE ? 'summary' : 'detail';
            $assetPartCount = max(1, (int) ceil($assetTotalUnits / self::ASSET_PDF_PART_SIZE));
            if ($assetReportMode === 'summary') {
                $data = $this->physicalAssetsSummary($filters, $assetTotalUnits);
                $title = 'RINGKASAN INVENTARIS (BUKAN RINCIAN UNIT INDIVIDUAL)';
            } else {
                $data = AssetSensitiveData::maskCollection(
                    $this->physicalAssetsQuery($filters)->get(), Auth::user()
                );
                $title = 'LAPORAN INVENTARIS ASET';
            }
        } else {
            [$data, $title] = $this->dataset($type, $filters);
        }
        $user = Auth::user();
        $unitLabel = $this->unitLabel($filters);
        $printedAt = now(config('app.timezone', 'Asia/Jakarta'));
        $reportStats = $this->reportStats($type, $data, $assetTotalUnits);

        return view('reports.preview', compact('type', 'data', 'title', 'user', 'filters', 'unitLabel', 'printedAt', 'assetReportMode', 'assetTotalUnits', 'assetPartCount', 'reportStats'));
    }

    public function exportPdf(Request $request)
    {
        DB::disableQueryLog();
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        $assetReportMode = null;
        $assetTotalUnits = null;
        $assetPart = null;
        $assetPartCount = null;
        if ($type === 'assets') {
            $query = $this->physicalAssetsQuery($filters);
            $assetTotalUnits = (clone $query)->count();
            $assetReportMode = $filters['mode'] ?? ($assetTotalUnits > self::ASSET_PDF_PART_SIZE ? 'summary' : 'detail');
            $assetPartCount = max(1, (int) ceil($assetTotalUnits / self::ASSET_PDF_PART_SIZE));
            if ($assetReportMode === 'summary') {
                $data = $this->physicalAssetsSummary($filters, $assetTotalUnits);
                $title = 'Ringkasan Inventaris (Bukan Rincian Unit Individual)';
            } else {
                $assetPart = (int) ($filters['part'] ?? 1);
                if ($assetPart > $assetPartCount) {
                    abort(404, 'Bagian PDF aset tidak tersedia.');
                }
                $data = AssetSensitiveData::maskCollection(
                    $query->orderBy('assets.id')->forPage($assetPart, self::ASSET_PDF_PART_SIZE)->get(), Auth::user()
                );
                $title = 'Rincian Unit Aset — Bagian '.$assetPart.' dari '.$assetPartCount;
            }
        } else {
            [$data, $title] = $this->dataset($type, $filters);
        }
        $user = Auth::user();
        $unitLabel = $this->unitLabel($filters);
        $printedAt = now(config('app.timezone', 'Asia/Jakarta'));
        $view = match (true) {
            $type === 'maintenance' && $user->level === 'Keuangan' => 'reports.pdf.maintenance-summary',
            $type === 'borrowing' => 'reports.pdf.borrowings',
            $type === 'assets' => 'reports.pdf.assets',
            default => 'reports.pdf.'.$type,
        };
        $filename = match ($type) {
            'assets' => $assetReportMode === 'summary'
                ? 'laporan-assets-ringkasan.pdf'
                : 'laporan-assets-rincian-bagian-'.$assetPart.'-dari-'.$assetPartCount.'.pdf',
            'intangible' => 'laporan-aset-non-fisik.pdf',
            'borrowing' => 'laporan-borrowing.pdf',
            'maintenance' => $user->level === 'Keuangan' ? 'laporan-biaya-pemeliharaan.pdf' : 'laporan-maintenance.pdf',
            default => 'laporan-keuangan.pdf',
        };

        $pdf = Pdf::loadView($view, compact('data', 'title', 'user', 'filters', 'unitLabel', 'printedAt', 'assetReportMode', 'assetTotalUnits', 'assetPart', 'assetPartCount'))
            ->setPaper(
                ($filters['paper_size'] ?? 'a4') === 'f4' ? [0, 0, 609.45, 935.43] : 'a4',
                in_array($type, ['assets', 'intangible', 'borrowing', 'maintenance'], true) ? 'landscape' : 'portrait'
            );
        $download = $pdf->download($filename);
        $this->recordExport($type, 'PDF', $filters, $unitLabel);

        return $download;
    }

    public function exportExcel(Request $request)
    {
        DB::disableQueryLog();
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        if ($type === 'assets') {
            $query = $this->physicalAssetsQuery($filters);
            $count = (clone $query)->count();
            $user = Auth::user();
            $unitLabel = $this->unitLabel($filters);
            $metadata = ['filters' => $filters, 'unitLabel' => $unitLabel, 'totalRows' => $count];
            $download = Excel::download(new AssetsExport($query, $metadata), 'laporan-aset.xlsx');
            $this->recordExport($type, 'Excel', $filters, $unitLabel);

            return $download;
        }
        if ($type === 'intangible') {
            $query = $this->intangibleAssetsQuery($filters);
            $metadata = ['filters' => $filters, 'unitLabel' => $this->unitLabel($filters), 'totalRows' => (clone $query)->count()];
            $download = Excel::download(new IntangibleAssetsExport($query, $metadata), 'laporan-aset-non-fisik.xlsx');
            $this->recordExport($type, 'Excel', $filters, $metadata['unitLabel']);
            return $download;
        }
        if ($type === 'borrowing') {
            $query = $this->borrowingsQuery($filters);
            $metadata = ['filters' => $filters, 'unitLabel' => $this->unitLabel($filters), 'totalRows' => (clone $query)->count()];
            $download = Excel::download(new BorrowingsExport($query, $metadata), 'laporan-peminjaman.xlsx');
            $this->recordExport($type, 'Excel', $filters, $metadata['unitLabel']);
            return $download;
        }
        if ($type === 'maintenance' && Auth::user()->level !== 'Keuangan') {
            $query = $this->maintenancesQuery($filters);
            $metadata = ['filters' => $filters, 'unitLabel' => $this->unitLabel($filters), 'totalRows' => (clone $query)->count()];
            $download = Excel::download(new MaintenancesExport($query, $metadata), 'laporan-pemeliharaan.xlsx');
            $this->recordExport($type, 'Excel', $filters, $metadata['unitLabel']);
            return $download;
        }
        [$data] = $this->dataset($type, $filters);
        $user = Auth::user();
        $unitLabel = $this->unitLabel($filters);
        $metadata = ['filters' => $filters, 'unitLabel' => $unitLabel];

        $download = match ($type) {
            'assets' => Excel::download(new AssetsExport($data, $metadata), 'laporan-aset.xlsx'),
            'intangible' => Excel::download(new IntangibleAssetsExport($data, $metadata), 'laporan-aset-non-fisik.xlsx'),
            'borrowing' => Excel::download(new BorrowingsExport($data, $metadata), 'laporan-peminjaman.xlsx'),
            'maintenance' => $user->level === 'Keuangan'
                ? Excel::download(new MaintenanceCostSummaryExport($data, $metadata), 'ringkasan-biaya-pemeliharaan.xlsx')
                : Excel::download(new MaintenancesExport($data, $metadata), 'laporan-pemeliharaan.xlsx'),
            default => Excel::download(new FinancialExport($data, $metadata), 'laporan-keuangan.xlsx'),
        };
        $this->recordExport($type, 'Excel', $filters, $unitLabel);

        return $download;
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'type' => 'required|in:'.implode(',', self::TYPES),
            'unit_id' => 'nullable|integer|exists:units,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'ids' => 'nullable|string|max:5000',
            'types' => 'nullable|string|max:5000',
            'category' => 'nullable|string|in:'.implode(',', self::INTANGIBLE_CATEGORIES),
            'mode' => 'nullable|string|in:summary,detail',
            'part' => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $canFilterUnits = Gate::allows('filter-report-units');
        if (! $canFilterUnits) {
            $ownUnitId = $user->unit_id ? (int) $user->unit_id : null;
            if (array_key_exists('unit_id', $filters) && (int) $filters['unit_id'] !== $ownUnitId) {
                abort(403);
            }
            $filters['scope_unit_id'] = $ownUnitId ?? -1;
            $filters['unit_id'] = $ownUnitId;
        } else {
            $filters['scope_unit_id'] = isset($filters['unit_id']) ? (int) $filters['unit_id'] : null;
        }

        $ids = trim($filters['ids'] ?? '');
        $parsedIds = $ids === '' ? [] : explode(',', $ids);
        if (count($parsedIds) > 500 || collect($parsedIds)->contains(fn ($id) => $id === '' || ! ctype_digit($id))) {
            abort(422, 'Daftar ID laporan tidak valid.');
        }
        $filters['id_values'] = array_values(array_map('intval', $parsedIds));
        if ($filters['id_values'] !== [] && min($filters['id_values']) < 1) {
            abort(422, 'ID laporan harus bernilai positif.');
        }

        $types = trim($filters['types'] ?? '');
        $parsedTypes = $types === '' ? [] : explode(',', $types);
        if ($types !== '' && $filters['type'] !== 'assets') {
            abort(422, 'Filter tipe ID hanya berlaku untuk laporan aset fisik.');
        }
        if ($parsedTypes !== [] && count($parsedTypes) !== count($parsedIds)) {
            abort(422, 'Setiap ID harus memiliki tipe yang sesuai.');
        }
        if ($filters['type'] === 'assets' && $parsedTypes !== [] && array_diff($parsedTypes, ['asset', 'batch']) !== []) {
            abort(422, 'Tipe ID aset tidak valid.');
        }
        if ($filters['type'] === 'financial' && $filters['id_values'] !== []) {
            abort(422, 'Filter ID tidak tersedia untuk ringkasan keuangan.');
        }
        $filters['id_types'] = $parsedTypes === [] ? array_fill(0, count($parsedIds), 'asset') : $parsedTypes;

        if ($filters['type'] !== 'intangible' && ! empty($filters['category'])) {
            abort(422, 'Filter kategori hanya berlaku untuk laporan aset non-fisik.');
        }
        if ($filters['type'] !== 'assets' && (! empty($filters['mode']) || ! empty($filters['part']))) {
            abort(422, 'Mode dan bagian PDF hanya berlaku untuk laporan aset fisik.');
        }
        if ($filters['type'] === 'assets' && ! empty($filters['part']) && empty($filters['mode'])) {
            $filters['mode'] = 'detail';
        }
        if (($filters['mode'] ?? null) === 'summary' && ! empty($filters['part'])) {
            abort(422, 'Bagian hanya dapat dipilih untuk PDF rincian.');
        }

        return $filters;
    }

    private function dataset(string $type, array $filters): array
    {
        return match ($type) {
            'assets' => $this->physicalAssets($filters),
            'intangible' => $this->intangibleAssets($filters),
            'borrowing' => $this->borrowings($filters),
            'maintenance' => $this->maintenances($filters),
            default => [$this->calculateFinancialStats($filters), 'LAPORAN KEUANGAN ASET'],
        };
    }

    private function physicalAssets(array $filters): array
    {
        return [AssetSensitiveData::maskCollection($this->physicalAssetsQuery($filters)->get(), Auth::user()), 'LAPORAN INVENTARIS ASET'];
    }

    private function physicalAssetsQuery(array $filters): Builder
    {
        $query = Asset::query()
            ->select(['assets.id', 'assets.asset_batch_id', 'assets.unit_id', 'assets.asset_id', 'assets.serial_number', 'assets.location', 'assets.condition', 'assets.status', 'assets.unit_data'])
            ->with([
                'batch:id,name,asset_type_id,brand,price,purchase_date,category_data',
                'batch.assetType:id,name,code',
                'unit:id,name',
            ])
            ->whereHas('batch');
        $this->applyUnit($query, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $query->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '>=', $filters['start_date']));
        }
        if (! empty($filters['end_date'])) {
            $query->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '<=', $filters['end_date']));
        }
        if ($filters['id_values'] !== []) {
            $assetIds = [];
            $batchIds = [];
            foreach ($filters['id_values'] as $index => $id) {
                if (($filters['id_types'][$index] ?? 'asset') === 'batch') {
                    $batchIds[] = $id;
                } else {
                    $assetIds[] = $id;
                }
            }
            $query->where(fn ($q) => $q
                ->when($assetIds !== [], fn ($q) => $q->whereIn('id', $assetIds))
                ->when($assetIds !== [] && $batchIds !== [], fn ($q) => $q->orWhereIn('asset_batch_id', $batchIds))
                ->when($assetIds === [] && $batchIds !== [], fn ($q) => $q->whereIn('asset_batch_id', $batchIds)));
        }

        return $query;
    }

    private function physicalAssetsSummary(array $filters, int $totalUnits): array
    {
        $base = DB::table('assets as a')
            ->join('asset_batches as b', 'b.id', '=', 'a.asset_batch_id')
            ->join('asset_types as t', 't.id', '=', 'b.asset_type_id')
            ->leftJoin('units as u', 'u.id', '=', 'a.unit_id')
            ->whereNull('a.deleted_at')
            ->whereNull('b.deleted_at');
        $this->applyUnit($base, $filters['scope_unit_id'], 'a.unit_id');
        if (! empty($filters['start_date'])) {
            $base->whereDate('b.purchase_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $base->whereDate('b.purchase_date', '<=', $filters['end_date']);
        }
        if ($filters['id_values'] !== []) {
            $assetIds = [];
            $batchIds = [];
            foreach ($filters['id_values'] as $index => $id) {
                if (($filters['id_types'][$index] ?? 'asset') === 'batch') {
                    $batchIds[] = $id;
                } else {
                    $assetIds[] = $id;
                }
            }
            $base->where(function ($query) use ($assetIds, $batchIds) {
                if ($assetIds !== []) $query->whereIn('a.id', $assetIds);
                if ($batchIds !== []) $query->when($assetIds !== [], fn ($q) => $q->orWhereIn('a.asset_batch_id', $batchIds), fn ($q) => $q->whereIn('a.asset_batch_id', $batchIds));
            });
        }

        $groups = (clone $base)->selectRaw('u.name as unit_name, t.name as type_name, a.condition, COUNT(a.id) as unit_count, COUNT(DISTINCT a.asset_batch_id) as batch_count')
            ->groupBy('u.name', 't.name', 'a.condition')->orderBy('u.name')->orderBy('t.name')->orderBy('a.condition')->get();
        $batches = (clone $base)->selectRaw('a.asset_batch_id, a.unit_id, u.name as unit_name, t.name as type_name, b.name as asset_name, b.brand, b.model, a.location, a.condition, COUNT(a.id) as unit_count, b.price as unit_price')
            ->groupBy('a.asset_batch_id', 'a.unit_id', 'u.name', 't.name', 'b.name', 'b.brand', 'b.model', 'a.location', 'a.condition', 'b.price')
            ->orderBy('u.name')->orderBy('t.name')->orderBy('b.name')->orderBy('a.location')->orderBy('a.condition')->get();

        $canSeeAllValues = in_array(Auth::user()->level, config('permissions.abilities.assets.manageAll', []), true);
        $hasMaskedValue = false;
        $visibleTotal = 0.0;
        foreach ($batches as $row) {
            $row->price_visible = $canSeeAllValues || (Auth::user()->unit_id !== null && (int) $row->unit_id === (int) Auth::user()->unit_id);
            if ($row->price_visible) {
                $row->total_value = (float) $row->unit_price * (int) $row->unit_count;
                $visibleTotal += $row->total_value;
            } else {
                $row->total_value = null;
                $hasMaskedValue = true;
            }
        }

        return [
            'total_units' => $totalUnits,
            'total_batches' => (clone $base)->distinct()->count('a.asset_batch_id'),
            'total_value' => $hasMaskedValue ? null : $visibleTotal,
            'has_masked_value' => $hasMaskedValue,
            'by_unit_type_condition' => $groups,
            'batches' => $batches,
        ];
    }

    private function reportStats(string $type, mixed $data, ?int $assetTotalUnits): array
    {
        if ($type === 'assets' && is_array($data)) {
            return [
                ['label' => 'Total unit fisik', 'value' => number_format($assetTotalUnits ?? 0, 0, ',', '.')],
                ['label' => 'Batch tercakup', 'value' => number_format($data['total_batches'], 0, ',', '.')],
                ['label' => 'Jenis aset', 'value' => number_format($data['by_unit_type_condition']->pluck('type_name')->unique()->count(), 0, ',', '.')],
                ['label' => 'Nilai perolehan', 'value' => $data['has_masked_value'] ? 'Sebagian dibatasi' : 'Rp '.number_format((float) $data['total_value'], 0, ',', '.')],
            ];
        }
        if ($type === 'assets') {
            $value = $data->sum(fn ($asset) => $asset->batch?->price ?? 0);
            $masked = $data->contains(fn ($asset) => $asset->batch?->price === null);
            return [
                ['label' => 'Total unit fisik', 'value' => number_format($assetTotalUnits ?? $data->count(), 0, ',', '.')],
                ['label' => 'Batch tercakup', 'value' => number_format($data->pluck('asset_batch_id')->unique()->count(), 0, ',', '.')],
                ['label' => 'Jenis aset', 'value' => number_format($data->pluck('batch.assetType.name')->filter()->unique()->count(), 0, ',', '.')],
                ['label' => 'Nilai perolehan', 'value' => $masked ? 'Sebagian dibatasi' : 'Rp '.number_format((float) $value, 0, ',', '.')],
            ];
        }
        if ($type === 'financial') {
            return [
                ['label' => 'Total unit fisik', 'value' => number_format($data['total_assets'], 0, ',', '.')],
                ['label' => 'Nilai perolehan', 'value' => 'Rp '.number_format($data['inventory_acquisition_value'], 0, ',', '.')],
                ['label' => 'Biaya pemeliharaan', 'value' => 'Rp '.number_format($data['maintenance_actual_cost'], 0, ',', '.')],
                ['label' => 'Kompensasi dibayar (status)', 'value' => 'Rp '.number_format($data['compensation_reported_paid'], 0, ',', '.')],
            ];
        }
        if ($type === 'maintenance' && is_array($data)) {
            return [
                ['label' => 'Jumlah tiket', 'value' => number_format($data['total_records'], 0, ',', '.')],
                ['label' => 'Biaya aktual', 'value' => 'Rp '.number_format($data['total_cost'], 0, ',', '.')],
                ['label' => 'Unit terlibat', 'value' => number_format($data['rows']->count(), 0, ',', '.')],
            ];
        }
        if ($type === 'maintenance') {
            return [
                ['label' => 'Jumlah record pemeliharaan', 'value' => number_format($data->count(), 0, ',', '.')],
                ['label' => 'Biaya aktual', 'value' => 'Rp '.number_format((float) $data->sum('cost'), 0, ',', '.')],
            ];
        }
        $count = $data instanceof \Illuminate\Support\Collection ? $data->count() : 0;
        $label = match ($type) { 'intangible' => 'Aset non-fisik', 'borrowing' => 'Transaksi peminjaman', default => 'Record' };

        return [['label' => $label, 'value' => number_format($count, 0, ',', '.')]];
    }

    private function intangibleAssets(array $filters): array
    {
        $query = $this->intangibleAssetsQuery($filters);
        $today = now(config('app.timezone', 'Asia/Jakarta'))->startOfDay();
        $data = $query->get()->map(function (IntangibleAsset $asset) use ($today) {
            $expiryIndicator = 'Tidak ditentukan';
            if ($asset->expiry_date) {
                $days = $today->diffInDays($asset->expiry_date->copy()->startOfDay(), false);
                $expiryIndicator = $days < 0 ? 'Kedaluwarsa' : (($asset->reminder_days !== null && $days <= $asset->reminder_days) ? 'Akan berakhir' : 'Masih berlaku');
            }

            return [
                'asset_code' => $asset->asset_code,
                'name' => $asset->name,
                'category' => $asset->category,
                'vendor' => $asset->vendor,
                'unit_name' => $asset->unit?->name,
                'pic_name' => $asset->pic?->name,
                'activation_date' => $asset->activation_date,
                'license_type' => $asset->license_type,
                'expiry_date' => $asset->expiry_date,
                'status' => $asset->status,
                'expiry_indicator' => $expiryIndicator,
            ];
        });

        return [$data, 'LAPORAN ASET NON-FISIK'];
    }

    private function intangibleAssetsQuery(array $filters): Builder
    {
        $query = IntangibleAsset::query()
            ->select(['id', 'asset_code', 'name', 'category', 'vendor', 'activation_date', 'license_type', 'expiry_date', 'reminder_days', 'status', 'unit_id', 'pic_id'])
            ->with(['unit:id,name', 'pic:id,name']);
        $this->applyUnit($query, $filters['scope_unit_id']);
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (! empty($filters['start_date'])) {
            $query->whereDate('activation_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $query->whereDate('activation_date', '<=', $filters['end_date']);
        }
        if ($filters['id_values'] !== []) {
            $query->whereIn('id', $filters['id_values']);
        }

        return $query->orderBy('id');
    }

    private function borrowings(array $filters): array
    {
        $query = $this->borrowingsQuery($filters);
        return [$query->get(), 'LAPORAN PEMINJAMAN ASET'];
    }

    private function borrowingsQuery(array $filters): Builder
    {
        $user = Auth::user();
        $restrictItems = ! Gate::allows('filter-report-units') && $user->level !== 'Kaprodi';
        $unitId = $filters['scope_unit_id'];
        $relations = [
            'asset.batch.assetType', 'asset.unit',
            'items.asset.batch.assetType', 'items.asset.unit',
            'returns.items.borrowingItem.asset.batch.assetType',
            'returns.items.borrowingItem.asset.unit', 'approver', 'requesterUnit',
        ];
        if ($restrictItems) {
            $relations['asset'] = fn ($asset) => $asset->where('unit_id', $unitId);
            $relations['items'] = fn ($items) => $items->where('owner_unit_id', $unitId);
            $relations['returns.items'] = fn ($returnItems) => $returnItems->whereHas('borrowingItem', fn ($item) => $item->where('owner_unit_id', $unitId));
        }
        $query = Borrowing::with($relations);
        $this->applyBorrowingUnit($query, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $query->whereDate('borrow_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $query->whereDate('borrow_date', '<=', $filters['end_date']);
        }
        if ($filters['id_values'] !== []) {
            $query->whereIn('id', $filters['id_values']);
        }

        return $query->orderBy('borrowings.id');
    }

    private function maintenances(array $filters): array
    {
        if (Auth::user()->level === 'Keuangan') {
            $summaryQuery = DB::table('maintenances')
                ->join('assets', 'assets.id', '=', 'maintenances.asset_id')
                ->leftJoin('units', 'units.id', '=', 'assets.unit_id')
                ->whereNull('maintenances.deleted_at')
                ->whereNull('assets.deleted_at');
            $this->applyUnit($summaryQuery, $filters['scope_unit_id'], 'assets.unit_id');
            $this->applyMaintenanceFilters($summaryQuery, $filters, 'maintenances');
            $rows = $summaryQuery->select('assets.unit_id', 'units.name as unit_name', DB::raw('COUNT(maintenances.id) as record_count'), DB::raw('SUM(maintenances.cost) as total_cost'))
                ->groupBy('assets.unit_id', 'units.name')->orderBy('units.name')->get();

            return [[
                'rows' => $rows,
                'total_records' => (int) $rows->sum('record_count'),
                'total_cost' => (float) $rows->sum('total_cost'),
            ], 'RINGKASAN BIAYA PEMELIHARAAN'];
        }

        $query = $this->maintenancesQuery($filters);

        return [$query->get(), 'LAPORAN PEMELIHARAAN ASET'];
    }

    private function maintenancesQuery(array $filters): Builder
    {
        $query = Maintenance::with(['asset.batch.assetType', 'asset.unit', 'recorder', 'incident.technician', 'incident.rector']);
        $this->applyMaintenanceUnit($query, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $query->whereDate('maintenance_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $query->whereDate('maintenance_date', '<=', $filters['end_date']);
        }
        if ($filters['id_values'] !== []) {
            $query->whereIn('id', $filters['id_values']);
        }

        return $query->orderBy('maintenances.id');
    }

    private function calculateFinancialStats(array $filters): array
    {
        $assets = Asset::with('batch')->whereHas('batch');
        $this->applyUnit($assets, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $assets->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '>=', $filters['start_date']));
        }
        if (! empty($filters['end_date'])) {
            $assets->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '<=', $filters['end_date']));
        }
        $assetRows = $assets->get(['id', 'asset_batch_id']);
        $inventoryValue = (float) $assetRows->sum(fn (Asset $asset) => (float) ($asset->batch?->price ?? 0));

        $procurement = AssetRequest::query()
            ->withSum(['items as estimated_total' => fn ($items) => $items->where('approval_status', 'approved')], DB::raw('COALESCE(estimated_price_per_unit, 0) * COALESCE(quantity, 0)'))
            ->whereIn('status', ['Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Diterima Sebagian', 'Selesai']);
        $this->applyUnit($procurement, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $procurement->whereDate('created_at', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $procurement->whereDate('created_at', '<=', $filters['end_date']);
        }
        $procurementTotal = (float) $procurement->get()->sum('estimated_total');

        $maintenance = Maintenance::query()->whereHas('asset');
        $this->applyMaintenanceUnit($maintenance, $filters['scope_unit_id']);
        $this->applyMaintenanceFilters($maintenance, $filters);
        $maintenanceTotal = (float) $maintenance->sum('cost');
        $maintenanceCount = (clone $maintenance)->count();

        $compensation = Borrowing::query()->where('compensation_required', true);
        $this->applyBorrowingUnit($compensation, $filters['scope_unit_id']);
        if (! empty($filters['start_date'])) {
            $compensation->whereDate('borrow_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $compensation->whereDate('borrow_date', '<=', $filters['end_date']);
        }
        $assessed = (float) $compensation->sum('compensation_amount');
        $reportedPaid = (float) (clone $compensation)->where('compensation_status', 'Dibayar')->sum('compensation_amount');

        return [
            'total_assets' => $assetRows->count(),
            'inventory_acquisition_value' => $inventoryValue,
            'approved_procurement_estimate' => $procurementTotal,
            'maintenance_actual_cost' => $maintenanceTotal,
            'maintenance_records' => $maintenanceCount,
            'compensation_assessed' => $assessed,
            'compensation_reported_paid' => $reportedPaid,
        ];
    }

    private function applyUnit(Builder|\Illuminate\Database\Query\Builder $query, ?int $unitId, string $column = 'unit_id'): void
    {
        if ($unitId === -1) {
            $query->whereRaw('1 = 0');
        } elseif ($unitId !== null) {
            $query->where($column, $unitId);
        }
    }

    private function applyBorrowingUnit(Builder $query, ?int $unitId): void
    {
        if ($unitId === -1) {
            $query->whereRaw('1 = 0');
        } elseif ($unitId !== null) {
            if (Auth::user()->level === 'Kaprodi') {
                $query->where('requester_unit_id', $unitId);
            } else {
                $query->where(fn ($q) => $q
                    ->where('requester_unit_id', $unitId)
                    ->orWhereHas('items', fn ($items) => $items->where('owner_unit_id', $unitId))
                    ->orWhereHas('asset', fn ($asset) => $asset->where('unit_id', $unitId)));
            }
        }
    }

    private function applyMaintenanceUnit(Builder $query, ?int $unitId): void
    {
        if ($unitId === -1) {
            $query->whereRaw('1 = 0');
        } elseif ($unitId !== null) {
            $query->whereHas('asset', fn ($asset) => $asset->where('unit_id', $unitId));
        }
    }

    private function applyMaintenanceFilters(Builder|\Illuminate\Database\Query\Builder $query, array $filters, string $prefix = ''): void
    {
        $column = $prefix === '' ? 'maintenance_date' : $prefix.'.maintenance_date';
        if (! empty($filters['start_date'])) {
            $query->whereDate($column, '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $query->whereDate($column, '<=', $filters['end_date']);
        }
        if ($filters['id_values'] !== []) {
            $query->whereIn($prefix === '' ? 'id' : $prefix.'.id', $filters['id_values']);
        }
    }

    private function unitLabel(array $filters): string
    {
        if ($filters['scope_unit_id'] === -1) {
            return 'Tidak ada unit';
        }
        if ($filters['scope_unit_id'] === null) {
            return 'Semua unit sesuai kewenangan';
        }

        return Unit::whereKey($filters['scope_unit_id'])->value('name') ?? 'Unit pengguna';
    }

    private function recordExport(string $type, string $format, array $filters, string $unitLabel): void
    {
        $period = ($filters['start_date'] ?? 'Awal data').' s.d. '.($filters['end_date'] ?? 'Saat ini');
        ActivityLog::record('EXPORT', "Laporan {$type}; format {$format}; periode {$period}; cakupan unit {$unitLabel}.", 'system');
    }
}
