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
        [$data, $title] = $this->dataset($type, $filters);
        $user = Auth::user();
        $unitLabel = $this->unitLabel($filters);
        $printedAt = now(config('app.timezone', 'Asia/Jakarta'));

        return view('reports.preview', compact('type', 'data', 'title', 'user', 'filters', 'unitLabel', 'printedAt'));
    }

    public function exportPdf(Request $request)
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '2048M');
        DB::disableQueryLog();
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        [$data, $title] = $this->dataset($type, $filters);
        $user = Auth::user();
        $unitLabel = $this->unitLabel($filters);
        $printedAt = now(config('app.timezone', 'Asia/Jakarta'));
        $view = match (true) {
            $type === 'maintenance' && $user->level === 'Keuangan' => 'reports.pdf.maintenance-summary',
            $type === 'borrowing' => 'reports.pdf.borrowings',
            default => 'reports.pdf.'.$type,
        };
        $filename = match ($type) {
            'assets' => 'laporan-assets.pdf',
            'intangible' => 'laporan-aset-non-fisik.pdf',
            'borrowing' => 'laporan-borrowing.pdf',
            'maintenance' => $user->level === 'Keuangan' ? 'laporan-biaya-pemeliharaan.pdf' : 'laporan-maintenance.pdf',
            default => 'laporan-keuangan.pdf',
        };

        $pdf = Pdf::loadView($view, compact('data', 'title', 'user', 'filters', 'unitLabel', 'printedAt'))
            ->setPaper('a4', in_array($type, ['borrowing', 'maintenance'], true) ? 'landscape' : 'portrait');
        $download = $pdf->download($filename);
        $this->recordExport($type, 'PDF', $filters, $unitLabel);

        return $download;
    }

    public function exportExcel(Request $request)
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '2048M');
        DB::disableQueryLog();
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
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
        $query = Asset::with(['batch.assetType', 'unit'])->whereHas('batch');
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

        return [AssetSensitiveData::maskCollection($query->get(), Auth::user()), 'LAPORAN INVENTARIS ASET'];
    }

    private function intangibleAssets(array $filters): array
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

    private function borrowings(array $filters): array
    {
        $query = Borrowing::with([
            'asset.batch.assetType', 'asset.unit',
            'items.asset.batch.assetType', 'items.asset.unit',
            'returns.items', 'approver', 'requesterUnit',
        ]);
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

        return [$query->get(), 'LAPORAN PEMINJAMAN ASET'];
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

        return [$query->get(), 'LAPORAN PEMELIHARAAN ASET'];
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
            ->withSum('items as estimated_total', DB::raw('COALESCE(estimated_price_per_unit, 0) * COALESCE(quantity, 0)'))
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
