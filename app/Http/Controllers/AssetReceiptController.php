<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AssetReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssetReceiptController extends Controller
{
    public function pdf(AssetReceipt $assetReceipt)
    {
        $assetReceipt->load(['assetRequest.unit', 'receiver']);
        $this->authorize('view', $assetReceipt->assetRequest);

        $safeFileName = str_replace(['/', '\\'], '-', $assetReceipt->receipt_number) . '.pdf';

        ActivityLog::record('REQUEST_RECEIPT_PDF', "Mencetak Form Penerimaan Barang {$assetReceipt->receipt_number}", 'requests');

        return Pdf::loadView('requests.receipt-pdf', [
            'receipt' => $assetReceipt,
        ])->setPaper('letter', 'portrait')->stream($safeFileName);
    }

    public function uploadSigned(Request $request, AssetReceipt $assetReceipt)
    {
        $assetReceipt->load('assetRequest');
        $this->authorize('receive', $assetReceipt->assetRequest);

        $validated = $request->validate([
            'signed_receipt_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($assetReceipt->signed_file_path && Storage::disk('local')->exists($assetReceipt->signed_file_path)) {
            Storage::disk('local')->delete($assetReceipt->signed_file_path);
        }

        $file = $validated['signed_receipt_file'];
        $path = $file->store('private/signed-receipts', 'local');

        $assetReceipt->update([
            'signed_file_path'   => $path,
            'signed_file_name'   => $file->getClientOriginalName(),
            'signed_uploaded_by' => Auth::id(),
            'signed_uploaded_at' => now(),
        ]);

        ActivityLog::record('REQUEST_SIGNED_RECEIPT_UPLOADED', "Mengunggah arsip bertandatangan {$assetReceipt->receipt_number}", 'requests');

        return redirect()->route('requests.show', $assetReceipt->assetRequest)
            ->with('success', "Arsip bertandatangan untuk {$assetReceipt->receipt_number} berhasil diunggah.");
    }

    public function downloadSigned(AssetReceipt $assetReceipt)
    {
        $assetReceipt->load('assetRequest');
        $this->authorize('view', $assetReceipt->assetRequest);

        if (! $assetReceipt->signed_file_path || ! Storage::disk('local')->exists($assetReceipt->signed_file_path)) {
            abort(404, 'File arsip penerimaan bertandatangan tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $assetReceipt->signed_file_path,
            $assetReceipt->signed_file_name ?: (str_replace('/', '-', $assetReceipt->receipt_number) . '-signed.pdf')
        );
    }
}