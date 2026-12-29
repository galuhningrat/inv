<?php

namespace App\Http\Controllers;

use App\Models\AssetBatch;
use App\Models\AssetType;
use App\Models\Unit;
use App\Models\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;
use App\Support\QrScanToken;
use DefectiveCode\QrCode\Laravel\Facades\QrCode as QrCodeGenerator;

class QrCodeController extends Controller
{
    /**
     * Menampilkan daftar QR Code
     */
    protected function applyQrFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code_content', 'ILIKE', "%{$search}%")
                    ->orWhere('qr_code_id', 'ILIKE', "%{$search}%")
                    ->orWhereHas('asset', function ($q2) use ($search) {
                        $q2->where('asset_id', 'ILIKE', "%{$search}%")
                            ->orWhere('legacy_code', 'ILIKE', "%{$search}%")
                            ->orWhere('location', 'ILIKE', "%{$search}%")
                            ->orWhere('serial_number', 'ILIKE', "%{$search}%")
                            ->orWhereHas('batch', function ($b) use ($search) {
                                $b->where('name', 'ILIKE', "%{$search}%")
                                    ->orWhere('brand', 'ILIKE', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->filled('unit_id')) {
            $unitId = (int) $request->unit_id;
            $query->whereHas('asset', function ($q) use ($unitId) {
                $q->where('unit_id', $unitId)
                    ->orWhereHas('batch', fn ($b) => $b->where('unit_id', $unitId));
            });
        }

        if ($request->filled('asset_type_id')) {
            $typeId = (int) $request->asset_type_id;
            $query->whereHas('asset.batch', fn ($b) => $b->where('asset_type_id', $typeId));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    }

    public function index(Request $request)
    {
        Gate::authorize('manage-qr-codes');
        $query = QrCode::with(['asset.batch.assetType', 'asset.unit']);
        $this->applyQrFilters($query, $request);

        $qrCodes = $query->latest()->paginate(20)->withQueryString();
        $units = Unit::orderBy('name')->get(['id', 'name']);
        $assetTypes = AssetType::orderBy('name')->get(['id', 'name']);

        return view('qrcodes.index', compact('qrCodes', 'units', 'assetTypes'));
    }

    /**
     * Menampilkan detail QR Code
     */
    public function show(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        $qrCode->load('asset');
        return view('qrcodes.show', compact('qrCode'));
    }

    /**
     * Cetak QR Code Tunggal
     */
    public function print(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        $qrCode->load('asset.batch.assetType');

        $svg = QrCodeGenerator::size(300)
            ->format('svg')
            ->errorCorrection('H')
            ->generate(QrScanToken::url($qrCode));

        // Bungkus dalam array agar view-nya bisa sama dengan printBatch
        $qrCodesData = [
            ['qrCode' => $qrCode, 'qrCodeSvg' => $svg]
        ];

        return view('qrcodes.print', compact('qrCodesData'));
    }

    /**
     * 🔥 Cetak Semua QR Code dalam Satu Grup (Batch) 🔥
     */
    public function printBatch(Request $request)
    {
        Gate::authorize('manage-qr-codes');
        $batchId = $request->query('batch_id');
        $batch = AssetBatch::with(['assets.qrCodes', 'assets.batch.assetType'])->findOrFail($batchId);

        $qrCodesData = [];

        foreach ($batch->assets as $asset) {
            foreach ($asset->qrCodes as $qrCode) {
                if ($qrCode->status !== 'Aktif') {
                    continue;
                }
                // Pastikan relasi dimuat untuk view
                $qrCode->setRelation('asset', $asset);

                $svg = QrCodeGenerator::size(300)
                    ->format('svg')
                    ->errorCorrection('H')
                    ->generate(QrScanToken::url($qrCode));

                $qrCodesData[] = [
                    'qrCode' => $qrCode,
                    'qrCodeSvg' => $svg
                ];
            }
        }

        return view('qrcodes.print', compact('qrCodesData', 'batch'));
    }

    /**
     * Mengubah status aktif/nonaktif QR Code
     */
    public function toggleStatus(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        DB::transaction(function () use ($qrCode): void {
            $locked = QrCode::lockForUpdate()->findOrFail($qrCode->id);
            if ($locked->status === 'Aktif') {
                $locked->status = 'Nonaktif';
                $locked->scan_token_hash = null;
                $locked->scan_token_ciphertext = null;
                $locked->token_rotated_at = now();
            } else {
                $locked->status = 'Aktif';
                QrScanToken::assign($locked);
            }
            $locked->save();
        });
        $qrCode->refresh();
        ActivityLog::record('QR_STATUS_UPDATED', "Mengubah status QR Code {$qrCode->qr_code_id}");

        return redirect()->back()->with('success', 'Status QR Code berhasil diubah.');
    }

    public function regenerateToken(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        QrScanToken::rotate($qrCode);
        ActivityLog::record('QR_TOKEN_REGENERATED', "Meregenerasi token QR Code {$qrCode->qr_code_id}");

        return redirect()->back()->with('success', 'Token QR Code berhasil diregenerasi. QR cetak lama tidak lagi berlaku.');
    }

    /**
     * Menghapus QR Code
     */
    public function destroy(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        ActivityLog::record('QR_DELETED', "Menghapus QR Code {$qrCode->qr_code_id}");
        QrScanToken::revoke($qrCode);
        $qrCode->delete();
        return redirect()->back()->with('success', 'QR Code berhasil dihapus.');
    }

    public function exportPdf(QrCode $qrCode)
    {
        Gate::authorize('manage-qr-codes');
        $qrCode->load('asset.batch.assetType');

        // 🔥 KEMBALIKAN KE FORMAT SVG 🔥
        $svg = QrCodeGenerator::size(300)
            ->format('svg')
            ->errorCorrection('H')
            ->generate(QrScanToken::url($qrCode));

        $qrCodesData = [
            // 🔥 ENCODE SVG KE BASE64 AGAR DOMBDF BISA MERENDERNYA 🔥
            ['qrCode' => $qrCode, 'qrCodeBase64' => 'data:image/svg+xml;base64,' . base64_encode($svg)]
        ];

        $pdf = Pdf::loadView('qrcodes.pdf', compact('qrCodesData'));
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'QR-' . ($qrCode->asset->asset_id ?? 'Aset') . '.pdf';
        $fileName = preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $fileName);

        return $pdf->download($fileName);
    }

    public function exportAllPdf(Request $request)
    {
        Gate::authorize('manage-qr-codes');
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $limit = min(max((int) $request->query('limit', 250), 1), 500);
        $offset = max((int) $request->query('offset', 0), 0);

        $query = QrCode::query()
            ->select('qr_codes.*')
            ->join('assets', 'assets.id', '=', 'qr_codes.asset_id')
            ->leftJoin('units', 'units.id', '=', 'assets.unit_id')
            ->leftJoin('asset_batches', 'asset_batches.id', '=', 'assets.asset_batch_id')
            ->leftJoin('asset_types', 'asset_types.id', '=', 'asset_batches.asset_type_id')
            ->with(['asset.batch.assetType', 'asset.unit'])
            ->where('qr_codes.status', 'Aktif')
            ->whereNull('assets.deleted_at');

        if ($request->filled('unit_id')) {
            $query->where('assets.unit_id', (int) $request->query('unit_id'));
        }

        $qrCodesData = $query
            ->orderByRaw('COALESCE(units.name, \'ZZZ\') ASC')
            ->orderByRaw('COALESCE(asset_types.name, \'ZZZ\') ASC')
            ->orderBy('assets.asset_id', 'ASC')
            ->skip($offset)
            ->take($limit)
            ->get()
            ->map(function ($qrCode) {
                $svg = QrCodeGenerator::size(160)
                    ->format('svg')
                    ->errorCorrection('M')
                    ->generate(QrScanToken::url($qrCode));

                return [
                    'qrCode' => $qrCode,
                    'qrCodeBase64' => 'data:image/svg+xml;base64,' . base64_encode($svg),
                ];
            })->all();

        $pdf = Pdf::loadView('qrcodes.pdf', compact('qrCodesData'));
        $pdf->setPaper('A4', 'portrait');

        $suffix = $offset > 0 ? "-bagian-" . ((int) floor($offset / $limit) + 1) : '';
        return $pdf->download("daftar-qrcode{$suffix}.pdf");
    }

    public function exportBatchPdf(Request $request)
    {
        Gate::authorize('manage-qr-codes');
        $batchId = $request->query('batch_id');
        $batch = AssetBatch::with(['assets.qrCodes', 'assets.batch.assetType'])->findOrFail($batchId);

        $qrCodesData = [];

        foreach ($batch->assets as $asset) {
            foreach ($asset->qrCodes as $qrCode) {
                if ($qrCode->status !== 'Aktif') {
                    continue;
                }
                $qrCode->setRelation('asset', $asset);

                // 🔥 KEMBALIKAN KE FORMAT SVG 🔥
                $svg = QrCodeGenerator::size(300)
                    ->format('svg')
                    ->errorCorrection('H')
                    ->generate(QrScanToken::url($qrCode));

                $qrCodesData[] = [
                    'qrCode' => $qrCode,
                    // 🔥 ENCODE SVG KE BASE64 AGAR DOMBDF BISA MERENDERNYA 🔥
                    'qrCodeBase64' => 'data:image/svg+xml;base64,' . base64_encode($svg)
                ];
            }
        }

        $pdf = Pdf::loadView('qrcodes.pdf', compact('qrCodesData', 'batch'));
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'QR-Batch-' . ($batch->name ?? 'Grup') . '.pdf';
        $fileName = preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $fileName);

        return $pdf->download($fileName);
    }
}
