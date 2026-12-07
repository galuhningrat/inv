<?php

namespace App\Http\Controllers;

use App\Exports\AssetsExport;
use App\Exports\BorrowingsExport;
use App\Exports\FinancialExport;
use App\Exports\MaintenanceCostSummaryExport;
use App\Exports\MaintenancesExport;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\Unit;
use App\Support\AssetSensitiveData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        $allowedTypes = collect(['assets', 'borrowing', 'maintenance', 'financial'])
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

        return view('reports.preview', compact('type', 'data', 'title', 'user', 'filters'));
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        [$data, $title] = $this->dataset($type, $filters);
        $user = Auth::user();

        ActivityLog::record('EXPORT', "Mengekspor laporan {$type} ke PDF");

        if ($type === 'maintenance' && $user->level === 'Keuangan') {
            return Pdf::loadView('reports.pdf.maintenance-summary', compact('data', 'title', 'user'))
                ->setPaper('a4', 'portrait')
                ->download('laporan-biaya-pemeliharaan.pdf');
        }

        $viewMap = [
            'assets' => 'reports.pdf.assets',
            'borrowing' => 'reports.pdf.borrowings',
            'maintenance' => 'reports.pdf.maintenance',
            'financial' => 'reports.pdf.financial',
        ];

        return Pdf::loadView($viewMap[$type], compact('data', 'title', 'user'))
            ->setPaper('a4', 'portrait')
            ->download("laporan-{$type}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        Gate::authorize('view-report', $type);
        [$data] = $this->dataset($type, $filters);
        $user = Auth::user();

        ActivityLog::record('EXPORT', "Mengekspor laporan {$type} ke Excel");

        return match ($type) {
            'assets' => Excel::download(new AssetsExport($data), 'laporan-aset.xlsx'),
            'borrowing' => Excel::download(new BorrowingsExport($data), 'laporan-peminjaman.xlsx'),
            'maintenance' => $user->level === 'Keuangan'
                ? Excel::download(new MaintenanceCostSummaryExport($data), 'ringkasan-biaya-pemeliharaan.xlsx')
                : Excel::download(new MaintenancesExport($data), 'laporan-pemeliharaan.xlsx'),
            'financial' => Excel::download(new FinancialExport($data), 'laporan-keuangan.xlsx'),
        };
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:assets,borrowing,maintenance,financial',
            'unit_id' => 'nullable|integer|exists:units,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'ids' => 'nullable|string|max:5000',
            'types' => 'nullable|string|max:5000',
        ]);
    }

    private function dataset(string $type, array $filters): array
    {
        $user = Auth::user();
        $unitId = $this->effectiveUnitId($user, $filters);
        $ids = collect(explode(',', $filters['ids'] ?? ''))
            ->filter(fn ($id) => ctype_digit((string) $id))
            ->map(fn ($id) => (int) $id)->unique()->values();
        $types = explode(',', $filters['types'] ?? '');

        if ($type === 'assets') {
            $query = Asset::with(['batch.assetType', 'unit']);
            if ($unitId !== null) {
                $query->where('unit_id', $unitId);
            }
            if (! empty($filters['start_date'])) {
                $query->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '>=', $filters['start_date']));
            }
            if (! empty($filters['end_date'])) {
                $query->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '<=', $filters['end_date']));
            }
            if ($ids->isNotEmpty()) {
                $batchIds = collect();
                $assetIds = collect();
                foreach ($ids as $index => $id) {
                    (($types[$index] ?? 'asset') === 'batch' ? $batchIds : $assetIds)->push($id);
                }
                $query->where(fn ($q) => $q->whereIn('id', $assetIds)->orWhereIn('asset_batch_id', $batchIds));
            }

            return [AssetSensitiveData::maskCollection($query->get(), $user), 'LAPORAN INVENTARIS ASET'];
        }

        if ($type === 'borrowing') {
            $query = Borrowing::with(['asset.batch.assetType', 'asset.unit', 'items.asset.batch.assetType', 'items.asset.unit', 'approver']);
            if ($unitId !== null) {
                if ($user->level === 'Kaprodi') {
                    $query->where('requester_unit_id', $unitId);
                } else {
                    $query->where(fn ($q) => $q->whereHas('items', fn ($items) => $items->where('owner_unit_id', $unitId))
                        ->orWhereHas('asset', fn ($asset) => $asset->where('unit_id', $unitId)));
                }
            }
            if (! empty($filters['start_date'])) {
                $query->whereDate('borrow_date', '>=', $filters['start_date']);
            }
            if (! empty($filters['end_date'])) {
                $query->whereDate('borrow_date', '<=', $filters['end_date']);
            }
            if ($ids->isNotEmpty()) {
                $query->whereIn('id', $ids);
            }

            return [$query->get(), 'LAPORAN PEMINJAMAN ASET'];
        }

        if ($type === 'maintenance') {
            $query = Maintenance::with(['asset.batch', 'asset.unit', 'recorder']);
            if ($unitId !== null) {
                $query->whereHas('asset', fn ($q) => $q->where('unit_id', $unitId));
            }
            if (! empty($filters['start_date'])) {
                $query->whereDate('maintenance_date', '>=', $filters['start_date']);
            }
            if (! empty($filters['end_date'])) {
                $query->whereDate('maintenance_date', '<=', $filters['end_date']);
            }
            if ($ids->isNotEmpty()) {
                $query->whereIn('id', $ids);
            }

            if ($user->level === 'Keuangan') {
                $summaryQuery = DB::table('maintenances')
                    ->join('assets', 'assets.id', '=', 'maintenances.asset_id')
                    ->leftJoin('units', 'units.id', '=', 'assets.unit_id')
                    ->whereNull('maintenances.deleted_at');
                if ($unitId !== null) {
                    $summaryQuery->where('assets.unit_id', $unitId);
                }
                if (! empty($filters['start_date'])) {
                    $summaryQuery->whereDate('maintenances.maintenance_date', '>=', $filters['start_date']);
                }
                if (! empty($filters['end_date'])) {
                    $summaryQuery->whereDate('maintenances.maintenance_date', '<=', $filters['end_date']);
                }
                if ($ids->isNotEmpty()) {
                    $summaryQuery->whereIn('maintenances.id', $ids);
                }
                $data = $summaryQuery->select('assets.unit_id', 'units.name as unit_name', DB::raw('COUNT(maintenances.id) as record_count'), DB::raw('SUM(maintenances.cost) as total_cost'))
                    ->groupBy('assets.unit_id', 'units.name')->orderBy('units.name')->get();

                return [[
                    'rows' => $data,
                    'total_records' => (int) $data->sum('record_count'),
                    'total_cost' => (float) $data->sum('total_cost'),
                ], 'RINGKASAN BIAYA PEMELIHARAAN'];
            }

            return [$query->get(), 'LAPORAN PEMELIHARAAN ASET'];
        }

        return [$this->calculateFinancialStats($unitId, $filters), 'LAPORAN KEUANGAN ASET'];
    }

    private function effectiveUnitId(\App\Models\User $user, array $filters): ?int
    {
        if (in_array($user->level, ['Kaprodi', 'Kalab'], true)) {
            return $user->unit_id ? (int) $user->unit_id : -1;
        }

        return isset($filters['unit_id']) && $filters['unit_id'] !== '' ? (int) $filters['unit_id'] : null;
    }

    private function calculateFinancialStats(?int $unitId, array $filters): array
    {
        $assetValueQuery = DB::table('assets')
            ->join('asset_batches', 'assets.asset_batch_id', '=', 'asset_batches.id')
            ->whereNull('assets.deleted_at');
        $assetCountQuery = Asset::query();
        $maintenanceQuery = Maintenance::query()->whereHas('asset');
        if ($unitId !== null) {
            $assetValueQuery->where('assets.unit_id', $unitId);
            $assetCountQuery->where('unit_id', $unitId);
            $maintenanceQuery->whereHas('asset', fn ($q) => $q->where('unit_id', $unitId));
        }
        if (! empty($filters['start_date'])) {
            $assetValueQuery->whereDate('asset_batches.purchase_date', '>=', $filters['start_date']);
            $assetCountQuery->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '>=', $filters['start_date']));
            $maintenanceQuery->whereDate('maintenance_date', '>=', $filters['start_date']);
        }
        if (! empty($filters['end_date'])) {
            $assetValueQuery->whereDate('asset_batches.purchase_date', '<=', $filters['end_date']);
            $assetCountQuery->whereHas('batch', fn ($q) => $q->whereDate('purchase_date', '<=', $filters['end_date']));
            $maintenanceQuery->whereDate('maintenance_date', '<=', $filters['end_date']);
        }

        $totalValue = (int) $assetValueQuery->sum('asset_batches.price');
        $totalAssets = $assetCountQuery->count();
        $maintenanceCost = (float) $maintenanceQuery->sum('cost');
        $maintenanceRecords = (clone $maintenanceQuery)->count();
        $averageValue = $totalAssets > 0 ? $totalValue / $totalAssets : 0;

        $procurementQuery = DB::table('asset_requests')
            ->leftJoin('asset_request_items', 'asset_request_items.asset_request_id', '=', 'asset_requests.id')
            ->whereNull('asset_requests.deleted_at')
            ->whereIn('asset_requests.status', ['Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Diterima Sebagian', 'Selesai']);
        if ($unitId !== null) {
            $procurementQuery->where('asset_requests.unit_id', $unitId);
        }
        $procurementTotal = (float) $procurementQuery->sum(DB::raw('COALESCE(asset_request_items.estimated_price_per_unit, 0) * COALESCE(asset_request_items.quantity, 0)'));

        return [
            'total_assets' => $totalAssets,
            'total_value' => $totalValue,
            'maintenance_cost' => $maintenanceCost,
            'maintenance_records' => $maintenanceRecords,
            'procurement_total' => $procurementTotal,
            'average_value' => $averageValue,
        ];
    }
}
