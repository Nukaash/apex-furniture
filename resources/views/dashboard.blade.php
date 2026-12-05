@extends('layouts.app')

@section('title', 'Dashboard · Apex Interiors')
@section('header', 'Operations Dashboard')

@section('content')
{{-- 1. Profile & Role Summary Card --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            @if ($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle object-fit-cover border" width="54" height="54">
            @else
                <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center fs-5 flex-shrink-0" style="width: 54px; height: 54px;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <div>
                <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                    <span class="badge bg-dark text-warning text-capitalize">{{ str_replace('_', ' ', $role) }}</span>
                    <span>{{ $user->email }}</span>
                    @if ($employee)
                        <span>· {{ $employee->employee_code }} ({{ $employee->department }})</span>
                    @elseif ($client)
                        <span>· {{ $client->client_code }} ({{ $client->company_name }})</span>
                    @endif
                </div>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-pencil-square me-1"></i>Edit Profile
        </a>
    </div>
</div>

{{-- 2. Role-Based KPI Cards --}}
<div class="row g-3 mb-4">
    @if (in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman']))
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Active Custom Orders</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="kpiActiveOrders">{{ $metrics['active_orders'] }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($role, ['admin', 'sales_manager']))
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Corporate Clients</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="kpiClients">{{ $metrics['total_clients'] }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($role, ['admin', 'sales_manager', 'craftsman']))
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Active Workshop Staff</div>
                    <div class="fs-4 fw-bold text-dark mt-1" id="kpiCraftsmen">{{ $metrics['active_craftsmen'] }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman']))
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Low-Stock Materials</div>
                    <div class="fs-4 fw-bold text-danger mt-1" id="kpiLowStock">{{ $metrics['low_stock_count'] }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($role, ['admin', 'accountant']))
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Collected (UGX)</div>
                    <div class="fs-4 fw-bold text-success mt-1" id="kpiRevenue">{{ number_format($metrics['total_revenue']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pending Invoices</div>
                    <div class="fs-4 fw-bold text-warning mt-1" id="kpiPendingInvoices">{{ $metrics['pending_invoices'] }}</div>
                </div>
            </div>
        </div>
    @endif

    @if ($role === 'client')
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">My Custom Orders</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ $recentOrders->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">My Invoices</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ $recentInvoices->count() }}</div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- 3. Live Charts Row (Visible for all roles) --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Production Pipeline by Stage</span>
                <span class="badge bg-success-subtle text-success">Live</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 240px;">
                    <canvas id="pipelineChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">6-Month Collected Revenue Trend (UGX)</div>
            <div class="card-body">
                <div style="position: relative; height: 240px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- 4. Bottom Tables Row --}}
<div class="row g-3">
    <div class="{{ in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman']) ? 'col-lg-8' : 'col-12' }}">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Recent Custom Orders</span>
                <span class="badge bg-light text-dark border">Latest 6</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Client / Project</th>
                            <th>Deadline</th>
                            <th>Stage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->order_number }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->project_title }}</div>
                                    <small class="text-muted">{{ $order->client->company_name ?? '—' }} · Rev {{ $order->revision_number }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($order->delivery_deadline)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No custom orders recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if (in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman']))
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <span class="fw-semibold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Low-Stock Alerts</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Material</th>
                                <th class="text-end">Available</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockMaterials as $mat)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small">{{ $mat->name }}</div>
                                        <small class="text-muted">{{ $mat->sku }}</small>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-danger-subtle text-danger-emphasis">
                                            {{ $mat->available_stock }} {{ $mat->unit }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4 small">All materials above reorder level.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Chart.js Script (Full jsDelivr URL + 5-Second Live Polling) --}}


<script src="https://jsdelivr.net"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const script = document.createElement('script');
    script.src = ['https:/', 'cdn.jsdelivr.net', 'npm', 'chart.js'].join('/');
    script.onload = function () {
        let pipelineChart = null;
        let revenueChart = null;

        const pipelineEl = document.getElementById('pipelineChart');
        if (pipelineEl) {
            pipelineChart = new Chart(pipelineEl, {
                type: 'doughnut',
                data: {
                    labels: @json($metrics['stage_labels']),
                    datasets: [{
                        data: @json($metrics['stage_counts']),
                        backgroundColor: ['#6c757d', '#0dcaf0', '#f59e0b', '#0d6efd', '#20c997', '#198754']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
                }
            });
        }

        const revenueEl = document.getElementById('revenueChart');
        if (revenueEl) {
            revenueChart = new Chart(revenueEl, {
                type: 'bar',
                data: {
                    labels: @json($metrics['month_labels']),
                    datasets: [{
                        label: 'Revenue (UGX)',
                        data: @json($metrics['monthly_revenue']),
                        backgroundColor: '#212529',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } },
                    plugins: { legend: { display: false } }
                }
            });
        }

        setInterval(async () => {
            try {
                const res = await fetch("{{ route('dashboard.live-data') }}");
                const data = await res.json();

                if (document.getElementById('kpiActiveOrders')) document.getElementById('kpiActiveOrders').textContent = data.active_orders;
                if (document.getElementById('kpiClients')) document.getElementById('kpiClients').textContent = data.total_clients;
                if (document.getElementById('kpiCraftsmen')) document.getElementById('kpiCraftsmen').textContent = data.active_craftsmen;
                if (document.getElementById('kpiLowStock')) document.getElementById('kpiLowStock').textContent = data.low_stock_count;
                if (document.getElementById('kpiRevenue')) document.getElementById('kpiRevenue').textContent = Number(data.total_revenue).toLocaleString();
                if (document.getElementById('kpiPendingInvoices')) document.getElementById('kpiPendingInvoices').textContent = data.pending_invoices;

                if (pipelineChart) {
                    pipelineChart.data.datasets[0].data = data.stage_counts;
                    pipelineChart.update('none');
                }
                if (revenueChart) {
                    revenueChart.data.labels = data.month_labels;
                    revenueChart.data.datasets[0].data = data.monthly_revenue;
                    revenueChart.update('none');
                }
            } catch (e) {}
        }, 5000);
    };
    document.head.appendChild(script);
});
</script>
@endsection
