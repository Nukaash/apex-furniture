@extends('layouts.app')

@section('title', 'Invoices · Apex Interiors')
@section('header', 'Commercial Invoices & Client Billing')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('invoices.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Invoice #, order #, or client...">
        <select name="status" class="form-select form-select-sm" style="width: 165px;">
            <option value="">All Billing Statuses</option>
            @foreach(['Unpaid', 'Partially Paid', 'Paid', 'Overdue'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if(in_array($role, ['admin', 'accountant']))
        <a href="{{ route('invoices.create') }}" class="btn btn-dark btn-sm">
            <i class="fa-solid fa-plus me-1 text-warning"></i>Generate Invoice
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Client &amp; Order</th>
                    <th>Total (UGX)</th>
                    <th>Paid / Balance Due</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="fw-semibold">{{ $inv->invoice_number }}</td>
                        <td>
                            <div class="fw-semibold">{{ $inv->client->company_name }}</div>
                            <small class="text-muted">{{ $inv->order->order_number }} · {{ $inv->order->project_title }}</small>
                        </td>
                        <td class="fw-semibold">{{ number_format($inv->total_amount) }}</td>
                        <td class="small">
                            <div class="text-success">Paid: {{ number_format($inv->amount_paid) }}</div>
                            <div class="text-danger fw-semibold">Due: {{ number_format($inv->balance_due) }}</div>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($inv->due_date)->format('d M Y') }}</td>
                        <td>
                            @if($inv->status === 'Paid')
                                <span class="badge bg-success-subtle text-success-emphasis">Paid</span>
                            @elseif($inv->status === 'Partially Paid')
                                <span class="badge bg-warning-subtle text-warning-emphasis">Partially Paid</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger-emphasis">{{ $inv->status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-outline-dark">Statement</a>
                            @if(in_array($role, ['admin', 'accountant']) && $inv->balance_due > 0)
                                <a href="{{ route('payments.create', ['invoice_id' => $inv->id]) }}" class="btn btn-sm btn-warning text-dark fw-semibold">Record Payment</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No invoices generated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($invoices->hasPages())
        <div class="card-footer bg-white">{{ $invoices->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
