<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetReceiptController;
use App\Http\Controllers\AssetRequestController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntangibleAssetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\NotificationInboxController;
use App\Http\Controllers\ProfileEmailNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\QrCodeScanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('SELECT 1');
        \Illuminate\Support\Facades\Cache::put('sinadas:health:ping', 'ok', 10);
        $cacheOk = \Illuminate\Support\Facades\Cache::get('sinadas:health:ping') === 'ok';

        return response()->json([
            'status' => $cacheOk ? 'healthy' : 'degraded',
            'app' => config('app.name'),
            'database' => 'connected',
            'cache' => $cacheOk ? 'operational' : 'degraded',
            'timestamp' => now()->toIso8601String(),
        ], $cacheOk ? 200 : 503);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'unhealthy',
            'app' => config('app.name'),
            'database' => 'error',
            'timestamp' => now()->toIso8601String(),
        ], 503);
    }
})->name('system.health');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/email-notifications/verify/{user}/{hash}', [ProfileEmailNotificationController::class, 'verify'])
    ->where('hash', '[a-f0-9]{40}')
    ->middleware(['signed', 'throttle:10,1'])
    ->name('email-notifications.verify');

// Authenticated routes
Route::get('/scan/{token}', [QrCodeScanController::class, 'show'])
    ->where('token', '[A-Za-z0-9_-]{43}')
    ->middleware(['throttle:30,1', 'auth'])
    ->name('qrcodes.scan');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/signature', [ProfileController::class, 'updateSignature'])->name('profile.signature.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:5,1')->name('profile.password.update');
    Route::get('/profile/notifications', [ProfileEmailNotificationController::class, 'show'])->name('profile.notifications.edit');
    Route::put('/profile/notifications', [ProfileEmailNotificationController::class, 'update'])->name('profile.notifications.update');
    Route::post('/profile/notifications/verification', [ProfileEmailNotificationController::class, 'sendVerification'])
        ->middleware('throttle:5,1')->name('profile.notifications.verification');
    Route::post('/notifications/{id}/read', [NotificationInboxController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationInboxController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/stats', [DashboardController::class, 'getStats'])->name('api.stats');

    // 🔥 POIN BARU: Panduan Terpadu (Fisik & Non-Fisik)
    Route::get('/guides', function (\Illuminate\Http\Request $request) {
        return redirect()->route('guides.flowchart', $request->query());
    })->name('guides.index');

    Route::get('/flowchart', function (\Illuminate\Http\Request $request) {
        $u = $request->user();
        $allowedModules = ['borrowing', 'maintenance', 'requests', 'assets-inv'];
        $hasAny = false;
        foreach ($allowedModules as $m) {
            if (\Illuminate\Support\Facades\Gate::forUser($u)->allows('access-module', $m)) {
                $hasAny = true;
                break;
            }
        }
        abort_unless($hasAny, 403, 'Anda tidak memiliki akses ke halaman panduan alur sistem.');
        return view('guides.flowchart');
    })->name('guides.flowchart');

    // Assets Management
    Route::middleware(['level:assets-inv'])->group(function () {
        // Redirect URL lama ke halaman panduan terpadu yang baru
        Route::get('/assets-inv/panduan', function () {
            return redirect()->route('guides.index');
        })->name('assets-inv.guide');

        Route::get('/assets-inv', [AssetController::class, 'index'])->name('assets-inv.index');
        Route::get('/assets-inv/create', [AssetController::class, 'create'])->name('assets-inv.create');
        Route::get('/assets-inv/group-detail', [AssetController::class, 'groupDetail'])->name('assets-inv.group-detail');
        Route::get('/assets-inv/{asset}/documents/{scope}/{key}/{index?}', [AssetController::class, 'downloadDocument'])
            ->where(['scope' => 'batch|unit', 'key' => '[A-Za-z0-9_-]+', 'index' => '[0-9]+'])
            ->name('assets-inv.document.download');
        Route::get('/assets-inv/batch/{batch}/edit', [AssetController::class, 'editBatch'])->name('assets-inv.edit-batch');
        Route::put('/assets-inv/batch/{batch}', [AssetController::class, 'updateBatch'])->name('assets-inv.update-batch');
        Route::post('/assets-inv', [AssetController::class, 'store'])->name('assets-inv.store');
        Route::get('/assets-inv/{asset}', [AssetController::class, 'show'])->name('assets-inv.show');
        Route::get('/assets-inv/{asset}/edit', [AssetController::class, 'edit'])->name('assets-inv.edit');
        Route::put('/assets-inv/{asset}', [AssetController::class, 'update'])->name('assets-inv.update');
        Route::delete('/assets-inv/{asset}', [AssetController::class, 'destroy'])->name('assets-inv.destroy');

        Route::get('/intangible-assets', [IntangibleAssetController::class, 'index'])->name('intangible-assets.index');
        Route::get('/intangible-assets/create', [IntangibleAssetController::class, 'create'])->name('intangible-assets.create');
        Route::post('/intangible-assets', [IntangibleAssetController::class, 'store'])->name('intangible-assets.store');
        Route::get('/intangible-assets/{intangibleAsset}', [IntangibleAssetController::class, 'show'])->name('intangible-assets.show');

        Route::get('/intangible-assets/{intangibleAsset}/edit', [IntangibleAssetController::class, 'edit'])->name('intangible-assets.edit');
        Route::put('/intangible-assets/{intangibleAsset}', [IntangibleAssetController::class, 'update'])->name('intangible-assets.update');

        Route::delete('/intangible-assets/{intangibleAsset}', [IntangibleAssetController::class, 'destroy'])->name('intangible-assets.destroy');

        // Rute download file privat
        // Rute download file privat (protected by middleware 'level:assets-inv' di grup atas)
        Route::get('/intangible-assets/{intangibleAsset}/download-certificate', [IntangibleAssetController::class, 'downloadCertificate'])
            ->name('intangible-assets.download-certificate');

        // API for modal
        Route::get('/api/assets/{asset}/detail', [AssetController::class, 'showModal'])->name('api.assets.detail');

        Route::post('/assets/generate-qrcode', [AssetController::class, 'generateQrCode'])->name('assets.generate-qrcode');
        Route::post('/assets/bulk-delete', [AssetController::class, 'bulkDelete'])->name('assets.bulk-delete');
    });

    // Borrowing Management
    Route::middleware(['level:borrowing'])->group(function () {
        Route::get('/borrowings/documents/{borrowingDocument}/download', [BorrowingController::class, 'downloadDocument'])->name('borrowings.document.download');
        Route::get('/borrowings/{borrowing}/documents/{type}', [BorrowingController::class, 'document'])->where('type', 'form|handover|return')->name('borrowings.document');
        Route::get('/borrowings/lab-availability', [BorrowingController::class, 'labAvailability'])->name('borrowings.lab-availability');
    Route::resource('borrowings', BorrowingController::class)->except(['edit', 'update']);
        Route::post('/borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])->name('borrowings.cancel');
        Route::put('/borrowings/{borrowing}/request', [BorrowingController::class, 'updateRequest'])->name('borrowings.update-request');
        Route::post('/borrowings/{borrowing}/review', [BorrowingController::class, 'review'])->name('borrowings.review');
        Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('/borrowings/{borrowing}/handover', [BorrowingController::class, 'handover'])->name('borrowings.handover');
        Route::post('/borrowings/{borrowing}/compensation', [BorrowingController::class, 'recordCompensation'])->name('borrowings.compensation');
        Route::post('/borrowings/{borrowing}/sanction', [BorrowingController::class, 'recordSanction'])->name('borrowings.sanction');
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnAsset'])->name('borrowings.return');
        Route::post('/borrowings/{borrowing}/approve-cross-unit', [BorrowingController::class, 'approveCrossUnit'])->name('borrowings.approve-cross-unit');
        Route::post('/borrowings/{borrowing}/reject-cross-unit', [BorrowingController::class, 'rejectCrossUnit'])->name('borrowings.reject-cross-unit');
    });

    // Maintenance Management
    Route::middleware(['level:maintenance'])->group(function () {
        Route::resource('maintenances', MaintenanceController::class)->except(['edit']); // update diaktifkan lagi
        Route::get('/maintenances/asset/{id}', [MaintenanceController::class, 'showAssetDetail'])->name('maintenances.asset.detail');
        Route::post('/maintenances/{maintenance}/verify', [MaintenanceController::class, 'verify'])->name('maintenances.verify');
        Route::post('/maintenances/{maintenance}/confirm-emergency', [MaintenanceController::class, 'confirmEmergency'])->name('maintenances.confirm-emergency');
        Route::post('/maintenances/{maintenance}/activate-emergency', [MaintenanceController::class, 'activateEmergency'])->name('maintenances.activate-emergency');
        Route::post('/maintenances/{maintenance}/emergency-decision', [MaintenanceController::class, 'decideEmergency'])->name('maintenances.emergency-decision');
        Route::post('/maintenances/{maintenance}/attachments', [MaintenanceController::class, 'uploadAttachment'])->name('maintenances.attachments.store');
        Route::get('/maintenances/{maintenance}/attachments/{attachment}', [MaintenanceController::class, 'downloadAttachment'])->name('maintenances.attachments.download');
        Route::get('/maintenances/{maintenance}/pdf/{document}', [MaintenanceController::class, 'downloadPdf'])->name('maintenances.pdf');
    });

    // User Management
    Route::middleware(['level:users'])->group(function () {
        Route::resource('users', UserController::class);

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // Asset Requests Management
    Route::middleware(['level:requests'])->group(function () {
        Route::get('/requests/{assetRequest}/procurement', [\App\Http\Controllers\ProcurementOfferController::class, 'index'])->name('procurement.index');
        Route::get('/requests/{assetRequest}/procurement/create', [\App\Http\Controllers\ProcurementOfferController::class, 'create'])->name('procurement.create');
        Route::post('/requests/{assetRequest}/procurement', [\App\Http\Controllers\ProcurementOfferController::class, 'store'])->name('procurement.store');
        Route::post('/procurement/{offer}/select', [\App\Http\Controllers\ProcurementOfferController::class, 'selectVendor'])->name('procurement.select');

        Route::get('/procurement/{offer}/quotation', [\App\Http\Controllers\ProcurementOfferController::class, 'downloadQuotation'])->name('procurement.download-quotation');

        Route::get('/requests/create-service/{category?}', [AssetRequestController::class, 'createService'])
            ->name('requests.create-service')
            ->whereIn('category', ['pemeliharaan', 'instalasi', 'pelatihan', 'sewa', 'konsultasi']);
        Route::post('/requests/create-service/{category}', [AssetRequestController::class, 'storeService'])
            ->name('requests.store-service')
            ->whereIn('category', ['pemeliharaan', 'instalasi', 'pelatihan', 'sewa', 'konsultasi']);
        Route::resource('requests', AssetRequestController::class)
            ->parameters(['requests' => 'assetRequest'])
            ->except(['edit', 'update']);
        Route::post('/requests/{assetRequest}/verify', [AssetRequestController::class, 'verify'])->name('requests.verify');
        Route::post('/requests/{assetRequest}/approve', [AssetRequestController::class, 'approve'])->name('requests.approve');
        Route::post('/requests/{assetRequest}/reject', [AssetRequestController::class, 'reject'])->name('requests.reject');
        Route::get('/requests/{assetRequest}/receive', [AssetRequestController::class, 'showReceiveForm'])->name('requests.receive.form');
        Route::post('/requests/{assetRequest}/receive', [AssetRequestController::class, 'receive'])->name('requests.receive');
        Route::get('/request-items/{item}/receipt-proof', [AssetRequestController::class, 'downloadReceiptProof'])->name('requests.receipt-proof.download');
        Route::get('/asset-receipts/{assetReceipt}/pdf', [AssetReceiptController::class, 'pdf'])->name('asset-receipts.pdf');
        Route::post('/asset-receipts/{assetReceipt}/upload-signed', [AssetReceiptController::class, 'uploadSigned'])->name('asset-receipts.upload-signed');
        Route::get('/asset-receipts/{assetReceipt}/download-signed', [AssetReceiptController::class, 'downloadSigned'])->name('asset-receipts.download-signed');
        Route::post('/requests/{assetRequest}/confirm', [AssetRequestController::class, 'confirmPhysical'])->name('requests.confirm');
        Route::post('/requests/{assetRequest}/disburse', [AssetRequestController::class, 'disburseFund'])->name('requests.disburse');
        Route::get('/requests/{assetRequest}/approval', [AssetRequestController::class, 'approval'])->name('requests.approval');
        Route::post('/requests/{assetRequest}/items/{item}/approve', [AssetRequestController::class, 'approveItem'])->name('requests.approve-item');
        Route::post('/requests/{assetRequest}/service-items/{item}/approve', [AssetRequestController::class, 'approveServiceItem'])
            ->name('requests.approve-service-item');
        Route::get('/requests/{assetRequest}/complete-service', [AssetRequestController::class, 'showCompleteServiceForm'])
            ->name('requests.complete-service.form');
        Route::post('/requests/{assetRequest}/complete-service', [AssetRequestController::class, 'completeService'])
            ->name('requests.complete-service');
    });

    // Reports
    Route::middleware(['level:reports'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    });

    // QR Code Management
    Route::middleware(['level:qrCode'])->group(function () {
        Route::get('/qrcodes', [QrCodeController::class, 'index'])->name('qrcodes.index');
        Route::get('/qrcodes/export/pdf', [QrCodeController::class, 'exportAllPdf'])->name('qrcodes.export-pdf');

        Route::get('/qrcodes/pdf-batch', [QrCodeController::class, 'exportBatchPdf'])->name('qrcodes.pdf-batch');
        Route::get('/qrcodes/{qrCode}/pdf', [QrCodeController::class, 'exportPdf'])->name('qrcodes.pdf');

        Route::get('/qrcodes/print-batch', [QrCodeController::class, 'printBatch'])->name('qrcodes.print-batch');
        Route::get('/qrcodes/{qrCode}', [QrCodeController::class, 'show'])->name('qrcodes.show');
        Route::delete('/qrcodes/{qrCode}', [QrCodeController::class, 'destroy'])->name('qrcodes.destroy');
        Route::post('/qrcodes/{qrCode}/toggle-status', [QrCodeController::class, 'toggleStatus'])->name('qrcodes.toggle-status');
        Route::post('/qrcodes/{qrCode}/regenerate-token', [QrCodeController::class, 'regenerateToken'])->name('qrcodes.regenerate-token');
        Route::get('/qrcodes/{qrCode}/print', [QrCodeController::class, 'print'])->name('qrcodes.print');
    });
});
