<?php

use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KapsoWebhookController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentInstallmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Tenant\DocumentController as TenantDocumentController;
use App\Http\Controllers\Tenant\MaintenanceRequestController as TenantMaintenanceController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Kapso (WhatsApp) webhook: authenticated by its HMAC signature, not by a session
Route::post('/webhooks/kapso', KapsoWebhookController::class)->middleware('throttle:120,1')->name('webhooks.kapso');

// Tenant portal - single link access (no auth)
Route::middleware('tenant.token')->group(function (): void {
    Route::get('/tenant/{token}', [TenantPortalController::class, 'show'])->name('tenant.portal');
    Route::get('/tenant/{token}/maintenance', [TenantMaintenanceController::class, 'index'])->name('tenant.maintenance.index');
    Route::get('/tenant/{token}/maintenance/create', [TenantMaintenanceController::class, 'create'])->name('tenant.maintenance.create');
    Route::post('/tenant/{token}/maintenance', [TenantMaintenanceController::class, 'store'])->name('tenant.maintenance.store');
    Route::get('/tenant/{token}/maintenance/{maintenanceRequest}', [TenantMaintenanceController::class, 'show'])->name('tenant.maintenance.show');
    Route::get('/tenant/{token}/documents/{document}/download', [TenantDocumentController::class, 'download'])->name('tenant.documents.download');
});

// Official QR receipt verification & signed download (public access with signature or auth)
Route::get('/receipts/verify/{payment}', [PaymentController::class, 'verifyReceipt'])->name('payments.receipt.verify');
Route::get('/payments/{payment}/receipt', [PaymentController::class, 'downloadReceipt'])->name('payments.receipt');

Route::middleware(['auth', 'active', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/send-email', [DashboardController::class, 'sendEmail'])->name('dashboard.sendEmail');

    Route::resource('properties', PropertyController::class);
    Route::resource('tenants', TenantController::class);
    Route::post('/tenants/{tenant}/regenerate', [TenantController::class, 'regenerateLink'])->name('tenants.regenerate');
    Route::resource('leases', LeaseController::class);
    Route::patch('/payments/receipt-delivery', [PaymentController::class, 'updateReceiptDelivery'])->name('payments.receiptDelivery');
    Route::resource('payments', PaymentController::class);
    Route::post('/payments/generate-monthly', [PaymentController::class, 'generateMonthlyCharges'])->name('payments.generateMonthly');
    Route::post('/payments/{payment}/send-receipt', [PaymentController::class, 'sendReceiptNow'])->name('payments.sendReceipt');
    Route::post('/payments/{payment}/installments', [PaymentInstallmentController::class, 'store'])->name('payments.installments.store');
    Route::delete('/payments/{payment}/installments/{installment}', [PaymentInstallmentController::class, 'destroy'])->name('payments.installments.destroy');
    Route::post('/rent/send-reminders', [PaymentController::class, 'sendReminders'])->name('rent.sendReminders');
    Route::post('/payments/{payment}/send-reminder', [PaymentController::class, 'sendPaymentReminder'])->name('payments.sendReminder');

    Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    Route::get('/expenses/{expense}/receipt', [ExpenseController::class, 'receipt'])->name('expenses.receipt');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::post('/documents/upload', [DocumentController::class, 'upload'])->name('documents.upload');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::get('/maintenance', [MaintenanceRequestController::class, 'index'])->name('maintenance.index');
    Route::get('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'show'])->name('maintenance.show');
    Route::get('/maintenance/{maintenanceRequest}/edit', [MaintenanceRequestController::class, 'edit'])->name('maintenance.edit');
    Route::patch('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('maintenance.update');
    Route::delete('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'destroy'])->name('maintenance.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/{report}/download', [ReportController::class, 'download'])->name('reports.download');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});

Route::middleware(['auth', 'active', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/owners', [OwnerController::class, 'index'])->name('owners.index');
    Route::get('/owners/{owner}/edit', [OwnerController::class, 'edit'])->name('owners.edit');
    Route::put('/owners/{owner}', [OwnerController::class, 'update'])->name('owners.update');
    Route::patch('/owners/{owner}/status', [OwnerController::class, 'toggleStatus'])->name('owners.status');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
