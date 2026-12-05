<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function buildMetrics(): array
    {
        $stages = [
            'Pending Design',
            'Design Approved',
            'In Production',
            'Quality Check',
            'Ready for Delivery',
            'Delivered',
        ];

        $stageCounts = collect($stages)->map(
            fn ($stage) => Order::where('status', $stage)->count()
        )->values();

        // Last 6 months revenue trend
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $monthLabels = $months->map(fn ($date) => $date->format('M Y'))->values();
        $monthlyRevenue = $months->map(
            fn ($date) => (float) Payment::whereYear('payment_date', $date->year)
                ->whereMonth('payment_date', $date->month)
                ->sum('amount')
        )->values();

        return [
            'active_orders' => Order::whereNotIn('status', ['Delivered', 'Cancelled'])->count(),
            'total_clients' => Client::count(),
            'active_craftsmen' => Employee::whereIn('department', ['Joinery & Woodwork', 'Upholstery & Finishing'])
                ->where('status', 'Active')
                ->count(),
            'low_stock_count' => Material::whereColumn('quantity_in_stock', '<=', 'reorder_level')->count(),
            'pending_invoices' => Invoice::whereIn('status', ['Unpaid', 'Partially Paid', 'Overdue'])->count(),
            'outstanding_balance' => (float) Invoice::whereIn('status', ['Unpaid', 'Partially Paid', 'Overdue'])->sum('balance_due'),
            'total_revenue' => (float) Payment::sum('amount'),
            'stage_labels' => $stages,
            'stage_counts' => $stageCounts,
            'month_labels' => $monthLabels,
            'monthly_revenue' => $monthlyRevenue,
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? 'client');
        $metrics = $this->buildMetrics();

        $employee = Employee::where('user_id', $user->id)->first();
        $client = Client::where('user_id', $user->id)->first();

        $recentOrders = Order::with(['client', 'category', 'designer.user', 'craftsman.user'])
            ->when($role === 'designer' && $employee, fn ($q) => $q->where('designer_id', $employee->id))
            ->when($role === 'craftsman' && $employee, fn ($q) => $q->where('craftsman_id', $employee->id))
            ->when($role === 'sales_manager' && $employee, fn ($q) => $q->where('sales_manager_id', $employee->id))
            ->when($role === 'client' && $client, fn ($q) => $q->where('client_id', $client->id))
            ->latest()
            ->limit(6)
            ->get();

        $recentInvoices = Invoice::with(['client', 'order'])
            ->when($role === 'client' && $client, fn ($q) => $q->where('client_id', $client->id))
            ->latest()
            ->limit(5)
            ->get();

        $lowStockMaterials = Material::whereColumn('quantity_in_stock', '<=', 'reorder_level')
            ->orderBy('quantity_in_stock')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'user',
            'role',
            'employee',
            'client',
            'metrics',
            'recentOrders',
            'recentInvoices',
            'lowStockMaterials'
        ));
    }

    public function liveData()
    {
        return response()->json($this->buildMetrics());
    }
}
