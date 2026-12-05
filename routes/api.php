<?php

use App\Http\Controllers\OrderController;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Apex Custom Furniture & Commercial Interiors Ltd
|--------------------------------------------------------------------------
| Prefix: /api (automatically applied by Laravel)
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // 1. Live Workshop & Production Summary
    Route::get('/dashboard/summary', function () {
        return response()->json([
            'status' => 'success',
            'data' => [
                'active_orders' => Order::whereNotIn('status', ['Delivered', 'Cancelled'])->count(),
                'in_production' => Order::where('status', 'In Production')->count(),
                'low_stock_materials' => Material::whereColumn('quantity_in_stock', '<=', 'reorder_level')->count(),
                'outstanding_balance_ugx' => (float) Invoice::where('balance_due', '>', 0)->sum('balance_due'),
            ],
        ]);
    })->name('dashboard.summary');

    // 2. Active Custom Orders Feed
    Route::get('/orders', function () {
        $orders = Order::with(['client:id,client_code,company_name', 'category:id,code,name'])
            ->latest()
            ->take(20)
            ->get(['id', 'order_number', 'client_id', 'category_id', 'project_title', 'revision_number', 'delivery_deadline', 'total_amount', 'status']);

        return response()->json([
            'status' => 'success',
            'count' => $orders->count(),
            'data' => $orders,
        ]);
    })->name('orders.index');

    // 3. Live Material Stock & Craftsman Workload Check
    Route::get('/resources/check', [OrderController::class, 'checkResources'])->name('resources.check');
});
