@extends('layouts.app')

@section('title', 'Payments · Apex Interiors')
@section('header', 'Payment Receipts & Deposit Ledger')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('payments.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Receipt #, reference, or client...">
        <select name="payment_stage" class="form-select form-select-sm" style="width: 175px;">
            <option value="">All Payment Stages</option>
            @foreach(['Initial Deposit', 'Milestone Payment', 'Final Balance', 'Full Payment'] as $stage)
                <option value="{{ $stage }}" {{ request('payment_stage') === $stage ? 'selected' : '' }}>{{ $stage }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'payment_stage']))
            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    @if(in_array($role, ['admin', 'accountant']))
        <a href="{{ route('payments.create') }}" class="btn btn-dark btn-sm">
            <i class="fa-solid fa-plus me-1 text-warning"></i>Record Payment Receipt
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Receipt #</th>
                    <th>Client &amp; Invoice</th>
                    <th>Payment Stage</th>
                    <th>Method &amp; Ref</th>
                    <th>Date</th>
                    <th class="text-end">Amount (UGX)</th>
                    @if(in_array($role, ['admin', 'accountant']))
                        <th class="text-end">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $pay)
                    <tr>
                        <td class="fw-semibold">{{ $pay->receipt_number }}</td>
                        <td>
                            <div class="fw-semibold">{{ $pay->client->company_name }}</div>
                            <small class="text-muted">Invoice: {{ $pay->invoice->invoice_number }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $pay->payment_stage }}</span></td>
                        <td class="small">
                            <div>{{ $pay->payment_method }}</div>
                            <small class="text-muted">{{ $pay->reference_no ?? '—' }}</small>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') }}</td>
                        <td class="text-end fw-bold text-success">{{ number_format($pay->amount) }}</td>
                        @if(in_array($role, ['admin', 'accountant']))
                            <td class="text-end">
                                <form action="{{ route('payments.destroy', $pay) }}" method="POST" class="d-inline" onsubmit="return confirm('Reverse this payment and restore invoice balance?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Reverse</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No payment receipts recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($payments->hasPages())
        <div class="card-footer bg-white">{{ $payments->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
