<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetBatch;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\User;
use App\Support\AssetSensitiveData;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $assetVisibility = $this->assetVisibility($user);
        $assets = $this->assetQuery($user, $assetVisibility);
        $stats = [
            'total_assets' => (clone $assets)->count(),
            'borrowed_assets' => (clone $assets)->where('status', 'Dipinjam')->count(),
            'available_assets' => (clone $assets)->where('status', 'Tersedia')->count(),
            'maintenance_assets' => (clone $assets)->where('status', 'Maintenance')->count(),
        ];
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

        return view('dashboard.index', compact('widgets', 'stats', 'recentAssets', 'chartData', 'expiringIntangibleAssets'));
    }

    public function getStats()
    {
        $user = auth()->user();
        $assetVisibility = $this->assetVisibility($user);
        $assets = $this->assetQuery($user, $assetVisibility);
        $privileged = in_array($user->level, config('permissions.abilities.assets.manageAll', []), true);
        $data = [
            'total_assets' => (clone $assets)->count(),
            'borrowed_assets' => (clone $assets)->where('status', 'Dipinjam')->count(),
            'available_assets' => (clone $assets)->where('status', 'Tersedia')->count(),
            'maintenance_assets' => (clone $assets)->where('status', 'Maintenance')->count(),
            'total_users' => $privileged ? User::count() : null,
            'total_batches' => $privileged ? AssetBatch::count() : null,
        ];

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
            $labels = [
                'total_assets' => 'Aset pada cakupan Anda',
                'borrowed_assets' => 'Dipinjam',
                'available_assets' => 'Tersedia',
                'maintenance_assets' => 'Maintenance',
            ];

            return collect($assetStats)->map(fn ($value, $key) => ['label' => $labels[$key], 'value' => $value])->values()->all();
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
}
