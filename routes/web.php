<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductionScheduleController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;






use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-data', [DashboardController::class, 'liveData'])->name('dashboard.live-data');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class)->except(['show']);

    });
    Route::middleware('role:admin,sales_manager,designer,craftsman')->group(function () {
    Route::resource('materials', MaterialController::class)->except(['show']);
});
Route::middleware('role:admin,sales_manager')->group(function () {
    Route::resource('clients', ClientController::class)->except(['show']);
});
Route::middleware('role:admin,sales_manager,designer,craftsman,client')->group(function () {
    Route::get('/orders/check-resources', [OrderController::class, 'checkResources'])->name('orders.check-resources');
    Route::resource('orders', OrderController::class);
});
Route::middleware('role:admin,sales_manager,craftsman')->group(function () {
    Route::resource('schedules', ProductionScheduleController::class)->except(['show']);
});
Route::middleware('role:admin,accountant,client')->group(function () {
    Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');

});
Route::middleware('role:admin,sales_manager,accountant')->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');

});
});

require __DIR__.'/auth.php';
