
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AlertController;
use App\Http\Controllers\PublicVerificationController;

// ── Public Routes (No Auth) ────────────────────────────────────────────────
// This is what the QR code points to — accessible to anyone with a phone
Route::get('/verify/{token}', [PublicVerificationController::class, 'verify'])
    ->name('verify.document');

Route::get('/verify/{token}/result', [PublicVerificationController::class, 'result'])
    ->name('verify.result');

// ── Publisher Dashboard (Auth Required) ───────────────────────────────────
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('index');

    // Documents
    Route::resource('documents', DocumentController::class);
    Route::post('documents/{document}/revoke', [DocumentController::class, 'revoke'])
        ->name('documents.revoke');
    Route::post('documents/{document}/reinstate', [DocumentController::class, 'reinstate'])
        ->name('documents.reinstate');

    // QR Codes
    Route::post('documents/{document}/generate-qr', [QrCodeController::class, 'generate'])
        ->name('qr.generate');
    Route::get('documents/{document}/download-qr', [QrCodeController::class, 'download'])
        ->name('qr.download');
    Route::get('documents/{document}/print-sheet', [QrCodeController::class, 'printSheet'])
        ->name('qr.print-sheet');
    Route::post('documents/bulk-generate', [QrCodeController::class, 'bulkGenerate'])
        ->name('qr.bulk-generate');

    // Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])
        ->name('analytics.index');
    Route::get('analytics/document/{document}', [AnalyticsController::class, 'document'])
        ->name('analytics.document');
    Route::get('analytics/export', [AnalyticsController::class, 'export'])
        ->name('analytics.export');

    // Counterfeit Alerts
    Route::get('alerts', [AlertController::class, 'index'])
        ->name('alerts.index');
    Route::post('alerts/{alert}/resolve', [AlertController::class, 'resolve'])
        ->name('alerts.resolve');
});

// ── REST API (API Key Auth) ────────────────────────────────────────────────
Route::middleware(['api.key'])->prefix('api/v1')->name('api.')->group(function () {
    Route::get('verify/{token}', [\App\Http\Controllers\Api\VerificationApiController::class, 'verify']);
    Route::get('document/{serial}', [\App\Http\Controllers\Api\VerificationApiController::class, 'lookup']);
});
