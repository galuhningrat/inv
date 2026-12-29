<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\User;
use App\Support\AssetSensitiveData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $assetVisibility = $this->assetVisibility($user);
        $assets = $this->assetQuery($user, $assetVisibility);
        $statsCacheKey = sprintf('sinadas:dash:stats:v%d:u%d:%s:%d', (int) Cache::get('sinadas:dash:version', 1), $user->id, $user->level, (int) ($user->unit_id ?? 0));
        $stats = Cache::remember($statsCacheKey, 60, function () use ($assets) {
            $counts = (clone $assets)
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status');

            return [
                'total_assets' => (int) $counts->sum(),
                'borrowed_assets' => (int) ($counts['Dipinjam'] ?? 0),
                'available_assets' => (int) ($counts['Tersedia'] ?? 0),
                'maintenance_assets' => (int) ($counts['Maintenance'] ?? 0),
            ];
        });
        $recentAssets = $assetVisibility
            ? AssetSensitiveData::maskCollection((clone $assets)->with(['batch.assetType', 'location_ref'])->latest()->take(5)->get(), $user)
            : collect();

        $chartData = $assetVisibility ? [
            'labels' => ['Tersedia', 'Dipinjam', 'Maintenance'],
            'data' => [$stats['available_assets'], $stats['borrowed_assets'], $stats['maintenance_assets']],
            'colors' => ['#10b981', '#f59e0b', '#ef4444'],
        ] : null;

        $widgets = $this->dashboardWidgets($user, $stats);
        $expiringIntangibleAssets = in_array($user->level, config('permissions.abilities.intangibleAssets.manageAll', []), true)
            ? \App\Models\IntangibleAsset::getExpiringSoonAssets()
            : collect();

        $topUnitChart = $assetVisibility ? $this->topUnitChartData($user) : null;
        $actionQueue = $this->roleActionQueue($user);
        $quickActions = $this->roleQuickActions($user);

        return view('dashboard.index', compact(
            'widgets',
            'stats',
            'recentAssets',
            'chartData',
            'expiringIntangibleAssets',
            'topUnitChart',
            'actionQueue',
            'quickActions'
        ));
    }

    public function getStats()
    {
        $user = auth()->user();
        $assetVisibility = $this->assetVisibility($user);
        $assets = $this->assetQuery($user, $assetVisibility);
        $privileged = in_array($user->level, config('permissions.abilities.assets.manageAll', []), true);
        $apiCacheKey = sprintf('sinadas:dash:api:v%d:u%d:%s:%d', (int) Cache::get('sinadas:dash:version', 1), $user->id, $user->level, (int) ($user->unit_id ?? 0));
        $data = Cache::remember($apiCacheKey, 60, function () use ($assets, $privileged) {
            $counts = (clone $assets)
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status');

            return [
                'total_assets' => (int) $counts->sum(),
                'borrowed_assets' => (int) ($counts['Dipinjam'] ?? 0),
                'available_assets' => (int) ($counts['Tersedia'] ?? 0),
                'maintenance_assets' => (int) ($counts['Maintenance'] ?? 0),
                'total_users' => $privileged ? User::count() : null,
                'total_batches' => $privileged ? AssetBatch::count() : null,
            ];
        });

        if (in_array($user->level, ['Admin', 'Sarpras', 'Rektor', 'Keuangan'], true)) {
            $data['total_asset_value'] = $this->calculateTotalAssetValue();
        }

        if (! $assetVisibility) {
            // Preserve a stable numeric API field without disclosing institution-wide totals.
            $data['total_asset_value'] = 0;
            $data['my_active_borrowings'] = Borrowing::where('borrower_user_id', $user->id)->whereIn('status', ['Aktif', 'Dipinjam', 'Terlambat', 'Proses Pengembalian', 'Perlu Tindak Lanjut'])->count();
            $data['my_maintenance_reports'] = Maintenance::where('recorded_by', $user->id)->count();
        }

        if (in_array($user->level, ['Admin', 'Sarpras', 'Rektor', 'PJ Pengadaan', 'Keuangan', 'Kaprodi', 'Kalab'], true)) {
            $requests = AssetRequest::query();
            if (in_array($user->level, ['Kaprodi', 'Kalab'], true)) {
                $requests->where('unit_id', $user->unit_id ?? -1);
            }
            $data['requests_pending'] = (clone $requests)->where('status', 'Pending')->count();
            $data['requests_disbursed'] = (clone $requests)->where('status', 'Dana Cair')->count();
        }

        return response()->json($data);
    }

    private function assetVisibility(User $user): bool
    {
        return in_array($user->level, [
            'Admin', 'Sarpras', 'Rektor', 'Kaprodi', 'Kalab', 'Aslab',
        ], true);
    }

    private function assetQuery(User $user, bool $visible)
    {
        $query = Asset::query();
        if (! $visible) {
            return $query->whereRaw('1 = 0');
        }

        if (in_array($user->level, ['Kaprodi', 'Kalab', 'Aslab'], true)) {
            return $query->where('unit_id', $user->unit_id ?? -1);
        }

        return $query;
    }

    private function dashboardWidgets(User $user, array $assetStats): array
    {
        if ($this->assetVisibility($user)) {
            $total = max(1, (int) ($assetStats['total_assets'] ?? 0));
            $meta = [
                'total_assets' => [
                    'label' => 'Aset pada cakupan Anda',
                    'icon' => '📦',
                    'tone' => 'blue',
                    'sub' => 'Seluruh unit terdata',
                    'url' => route('assets-inv.index'),
                ],
                'borrowed_assets' => [
                    'label' => 'Dipinjam',
                    'icon' => '🔄',
                    'tone' => 'amber',
                    'sub' => round(($assetStats['borrowed_assets'] / $total) * 100, 1) . '% sedang dipinjam',
                    'url' => route('assets-inv.index', ['status' => 'Dipinjam']),
                ],
                'available_assets' => [
                    'label' => 'Tersedia',
                    'icon' => '✅',
                    'tone' => 'green',
                    'sub' => round(($assetStats['available_assets'] / $total) * 100, 1) . '% siap digunakan',
                    'url' => route('assets-inv.index', ['status' => 'Tersedia']),
                ],
                'maintenance_assets' => [
                    'label' => 'Maintenance',
                    'icon' => '🛠️',
                    'tone' => 'red',
                    'sub' => round(($assetStats['maintenance_assets'] / $total) * 100, 1) . '% dalam perbaikan',
                    'url' => route('assets-inv.index', ['status' => 'Maintenance']),
                ],
            ];

            return collect($assetStats)->map(fn ($value, $key) => array_merge($meta[$key], ['value' => $value]))->values()->all();
        }

        if ($user->level === 'Keuangan') {
            $summary = $this->financialSummary();

            return [
                ['label' => 'Nilai aset', 'value' => 'Rp '.number_format($summary['asset_value'], 0, ',', '.')],
                ['label' => 'Biaya pemeliharaan', 'value' => 'Rp '.number_format($summary['maintenance_cost'], 0, ',', '.')],
                ['label' => 'Pengadaan disetujui', 'value' => $summary['approved_disbursements']],
            ];
        }

        if ($user->level === 'PJ Pengadaan') {
            return [
                ['label' => 'Menunggu verifikasi', 'value' => AssetRequest::where('status', 'Pending')->count()],
                ['label' => 'Menunggu pencairan', 'value' => AssetRequest::where('status', 'Disetujui')->count()],
                ['label' => 'Dana cair', 'value' => AssetRequest::where('status', 'Dana Cair')->count()],
            ];
        }

        if ($user->level === 'Tim Pemeliharaan') {
            return [
                ['label' => 'Perlu verifikasi', 'value' => Maintenance::where('status', 'Menunggu Verifikasi')->count()],
                ['label' => 'Dalam pengerjaan', 'value' => Maintenance::whereIn('status', ['Diterima', 'Dalam Proses', 'Menunggu Komponen'])->count()],
                ['label' => 'Selesai', 'value' => Maintenance::where('status', 'Selesai')->count()],
            ];
        }

        $activeBorrowings = Borrowing::where('borrower_user_id', $user->id)->whereIn('status', ['Aktif', 'Dipinjam', 'Terlambat', 'Proses Pengembalian', 'Perlu Tindak Lanjut'])->count();
        $tickets = Maintenance::where('recorded_by', $user->id);

        return [
            ['label' => 'Peminjaman aktif Anda', 'value' => $activeBorrowings],
            ['label' => 'Laporan pemeliharaan Anda', 'value' => (clone $tickets)->count()],
            ['label' => 'Menunggu tindak lanjut', 'value' => (clone $tickets)->whereIn('status', ['Menunggu Verifikasi', 'Diterima', 'Dalam Proses'])->count()],
        ];
    }

    private function financialSummary(): array
    {
        return [
            'asset_value' => $this->calculateTotalAssetValue(),
            'maintenance_cost' => (float) Maintenance::sum('cost'),
            'approved_disbursements' => AssetRequest::whereIn('status', ['Disetujui', 'Dana Cair', 'Dikonfirmasi', 'Diterima', 'Diterima Sebagian', 'Selesai'])->count(),
        ];
    }

    private function calculateTotalAssetValue(): int
    {
        return (int) DB::table('assets')
            ->join('asset_batches', 'assets.asset_batch_id', '=', 'asset_batches.id')
            ->whereNull('assets.deleted_at')
            ->sum('asset_batches.price');
    }

    private function topUnitChartData(User $user): ?array
    {
        $query = DB::table('assets')
            ->join('units', 'assets.unit_id', '=', 'units.id')
            ->whereNull('assets.deleted_at');

        if (in_array($user->level, ['Kaprodi', 'Kalab', 'Aslab'], true)) {
            $query->where('assets.unit_id', $user->unit_id ?? -1);
        }

        $rows = $query
            ->select('units.name', DB::raw('COUNT(assets.id) as total'))
            ->groupBy('units.id', 'units.name')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        if ($rows->isEmpty()) {
            return null;
        }

        return [
            'labels' => $rows->pluck('name')->all(),
            'data' => $rows->pluck('total')->map(fn ($v) => (int) $v)->all(),
        ];
    }

    private function roleActionQueue(User $user): array
    {
        $items = [];
        $level = $user->level;

        if (in_array($level, ['Admin', 'Sarpras', 'PJ Pengadaan', 'Rektor', 'Keuangan', 'Kaprodi', 'Kalab'], true)) {
            $reqQ = AssetRequest::query();
            if (in_array($level, ['Kaprodi', 'Kalab'], true)) {
                $reqQ->where('unit_id', $user->unit_id ?? -1);
            }
            $targetStatuses = match ($level) {
                'PJ Pengadaan' => ['Pending', 'Dana Cair'],
                'Rektor' => ['Diverifikasi'],
                'Keuangan' => ['Disetujui'],
                default => ['Pending', 'Diverifikasi', 'Disetujui'],
            };
            $count = (clone $reqQ)->whereIn('status', $targetStatuses)->count();
            $items[] = [
                'title' => 'Pengajuan Menunggu Proses',
                'count' => $count,
                'desc' => 'Pengajuan pengadaan barang/jasa yang memerlukan tindakan.',
                'url' => route('requests.index'),
                'tone' => $count > 0 ? 'amber' : 'neutral',
            ];
        }

        if (in_array($level, ['Admin', 'Sarpras', 'Rektor', 'Kalab'], true)) {
            $borQ = Borrowing::whereIn('status', [
                'Menunggu Pemeriksaan Sarpras',
                'Menunggu Persetujuan Kalab',
                'Menunggu Persetujuan Rektor',
                'Terlambat',
                'Perlu Tindak Lanjut',
            ]);
            if ($level === 'Kalab') {
                $unitId = $user->unit_id ?? -1;
                $borQ->whereHas('items', fn ($q) => $q->where('owner_unit_id', $unitId));
            }
            $count = $borQ->count();
            $items[] = [
                'title' => 'Peminjaman & Jatuh Tempo',
                'count' => $count,
                'desc' => 'Permohonan peminjaman aktif, clearance unit, atau keterlambatan.',
                'url' => route('borrowings.index'),
                'tone' => $count > 0 ? 'blue' : 'neutral',
            ];
        }

        if (in_array($level, ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Tim Pemeliharaan'], true)) {
            $mntQ = Maintenance::whereIn('status', [
                'Menunggu Verifikasi',
                'Menunggu Konfirmasi Unit',
                'Respons Diaktifkan',
                'Dalam Proses',
                'Dalam Penanganan',
                'Laporan Menunggu Review Ketua STTI',
            ]);
            if ($level === 'Kalab') {
                $unitId = $user->unit_id ?? -1;
                $mntQ->whereHas('asset', fn ($q) => $q->where('unit_id', $unitId));
            }
            $count = $mntQ->count();
            $items[] = [
                'title' => 'Tiket Pemeliharaan Aktif',
                'count' => $count,
                'desc' => 'Pemeliharaan rutin berjalan maupun laporan darurat (emergensi).',
                'url' => route('maintenances.index'),
                'tone' => $count > 0 ? 'red' : 'neutral',
            ];
        }

        return $items;
    }

    private function roleQuickActions(User $user): array
    {
        $actions = [];
        $level = $user->level;

        if (in_array($level, config('permissions.abilities.requests.create', []), true)) {
            $actions[] = ['label' => '+ Pengajuan Baru', 'url' => route('requests.create'), 'primary' => true];
        }
        if (in_array($level, config('permissions.abilities.borrowings.create', []), true)) {
            $actions[] = ['label' => '+ Peminjaman Aset', 'url' => route('borrowings.create'), 'primary' => false];
        }
        if (in_array($level, config('permissions.abilities.maintenances.create', []), true)) {
            $actions[] = ['label' => '+ Lapor Pemeliharaan', 'url' => route('maintenances.create'), 'primary' => false];
        }
        if (in_array($level, config('permissions.abilities.reports.view', []), true)) {
            $actions[] = ['label' => '📊 Buka Laporan', 'url' => route('reports.index'), 'primary' => false];
        }
        if (in_array($level, config('permissions.abilities.qrCodes.manage', []), true)) {
            $actions[] = ['label' => '📱 Manajemen QR', 'url' => route('qrcodes.index'), 'primary' => false];
        }

        return $actions;
    }
}
