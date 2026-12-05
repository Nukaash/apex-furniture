@extends('layouts.app')

@section('title', 'Reports & Exports · Apex Interiors')
@section('header', 'Executive Operations & Financial Reports')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">
        <form method="GET" action="{{ route('reports.index') }}" class="d-flex flex-wrap align-items-end gap-2">
            <div>
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm">
            </div>
            <button type="submit" class="btn btn-dark btn-sm">Apply Range</button>
        </form>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.export', ['type' => 'sales', 'from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-outline-success">
                <i class="fa-solid fa-file-csv me-1"></i>Sales CSV
            </a>
            <a href="{{ route('reports.export-pdf', ['type' => 'sales', 'from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-danger">
                <i class="fa-solid fa-file-pdf me-1"></i>Sales PDF
            </a>
            <a href="{{ route('reports.export', ['type' => 'pipeline']) }}" class="btn btn-sm btn-outline-dark">
                <i class="fa-solid fa-file-csv me-1"></i>Pipeline CSV
            </a>
            <a href="{{ route('reports.export-pdf', ['type' => 'pipeline']) }}" class="btn btn-sm btn-outline-danger">
                <i class="fa-solid fa-file-pdf me-1"></i>Pipeline PDF
            </a>
            <a href="{{ route('reports.export', ['type' => 'unpaid']) }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-file-csv me-1"></i>Unpaid CSV
            </a>
            <a href="{{ route('reports.export-pdf', ['type' => 'unpaid']) }}" class="btn btn-sm btn-outline-danger">
                <i class="fa-solid fa-file-pdf me-1"></i>Unpaid PDF
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Orders Value ({{ $from }} to {{ $to }})</div>
                <div class="fs-4 fw-bold text-dark mt-1">UGX {{ number_format($salesOrders->sum('total_amount')) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Cash Collected ({{ $from }} to {{ $to }})</div>
                <div class="fs-4 fw-bold text-success mt-1">UGX {{ number_format($collectionsTotal) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Unpaid Receivables</div>
                <div class="fs-4 fw-bold text-danger mt-1">UGX {{ number_format($unpaidInvoices->sum('balance_due')) }}</div>
            </div>
        </div>
    </div>
</div>
{{-- 1. Sales Orders Summary --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Sales Orders ({{ $from }} to {{ $to }})</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Product Line</th>
                    <th>Project</th>
                    <th class="text-end">Amount (UGX)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salesOrders as $ord)
                    <tr>
                        <td class="fw-semibold">{{ $ord->order_number }}</td>
                        <td>{{ $ord->order_date }}</td>
                        <td>{{ $ord->client->company_name }}</td>
                        <td>{{ $ord->category->name }}</td>
                        <td>{{ $ord->project_title }}</td>
                        <td class="text-end fw-semibold">{{ number_format($ord->total_amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">No orders in selected date range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 2. Active Production Pipeline & Unpaid Invoices --}}
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Active Production Pipeline</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Project</th>
                            <th>Deadline</th>
                            <th>Stage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pipelineOrders as $pipe)
                            <tr>
                                <td class="fw-semibold">{{ $pipe->order_number }}</td>
                                <td>{{ $pipe->project_title }}</td>
                                <td>{{ $pipe->delivery_deadline }}</td>
                                <td><span class="badge bg-dark text-warning">{{ $pipe->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No active orders in workshop.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold text-danger">Unpaid &amp; Pending Invoices</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Due Date</th>
                            <th class="text-end">Balance Due (UGX)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($unpaidInvoices as $inv)
                            <tr>
                                <td class="fw-semibold">{{ $inv->invoice_number }}</td>
                                <td>{{ $inv->client->company_name }}</td>
                                <td>{{ $inv->due_date }}</td>
                                <td class="text-end fw-bold text-danger">{{ number_format($inv->balance_due) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">All invoices are fully settled.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
