@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number . ' · Apex Interiors')
@section('header', 'Commercial Invoice Statement · ' . $invoice->invoice_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i>Back to Invoices
    </a>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark">
            <i class="fa-solid fa-print me-1"></i>Print Invoice
        </button>
        @if(in_array(auth()->user()->role, ['admin', 'accountant']) && $invoice->balance_due > 0)
            <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-dark">
                <i class="fa-solid fa-plus me-1 text-warning"></i>Record Payment
            </a>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm" style="max-width: 850px;">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h4 class="fw-bold mb-1">APEX CUSTOM FURNITURE &amp; COMMERCIAL INTERIORS LTD</h4>
                <div class="small text-muted">Industrial Area, Kampala · Commercial Fit-Out &amp; Joinery Division</div>
            </div>
            <div class="text-end">
                <div class="h5 fw-bold mb-1">{{ $invoice->invoice_number }}</div>
                <span class="badge bg-dark text-warning">{{ $invoice->status }}</span>
            </div>
        </div>

        <div class="row g-3 small mb-4">
            <div class="col-sm-6">
                <div class="text-muted">Billed To:</div>
                <div class="fw-bold fs-6">{{ $invoice->client->company_name }}</div>
                <div>Attn: {{ $invoice->client->contact_person }}</div>
                <div>{{ $invoice->client->billing_address }}</div>
                @if($invoice->client->tax_tin)<div>TIN: {{ $invoice->client->tax_tin }}</div>@endif
            </div>
            <div class="col-sm-6 text-sm-end">
                <div><span class="text-muted">Order Ref:</span> <strong>{{ $invoice->order->order_number }}</strong></div>
                <div><span class="text-muted">Issue Date:</span> {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}</div>
                <div><span class="text-muted">Due Date:</span> <strong>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</strong></div>
            </div>
        </div>

        <table class="table table-bordered align-middle mb-4">
            <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Amount (UGX)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $invoice->order->project_title }}</div>
                        <small class="text-muted">{{ $invoice->order->dimensions ?? '' }} · {{ $invoice->order->finish_type ?? '' }}</small>
                    </td>
                    <td class="text-center">{{ $invoice->order->quantity }}</td>
                    <td class="text-end">{{ number_format($invoice->subtotal) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Subtotal</th>
                    <td class="text-end">{{ number_format($invoice->subtotal) }}</td>
                </tr>
                <tr>
                    <th colspan="2" class="text-end">VAT Tax</th>
                    <td class="text-end">{{ number_format($invoice->tax_amount) }}</td>
                </tr>
                <tr>
                    <th colspan="2" class="text-end">Total Invoice Amount</th>
                    <td class="text-end fw-bold">UGX {{ number_format($invoice->total_amount) }}</td>
                </tr>
                <tr>
                    <th colspan="2" class="text-end text-success">Total Paid to Date</th>
                    <td class="text-end text-success fw-semibold">UGX {{ number_format($invoice->amount_paid) }}</td>
                </tr>
                <tr class="table-light">
                    <th colspan="2" class="text-end text-danger">Remaining Balance Due</th>
                    <td class="text-end text-danger fw-bold">UGX {{ number_format($invoice->balance_due) }}</td>
                </tr>
            </tfoot>
        </table>

        <h6 class="fw-semibold small text-uppercase text-muted mb-2">Payment Receipt History</h6>
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Receipt #</th>
                    <th>Date</th>
                    <th>Stage</th>
                    <th>Method / Ref</th>
                    <th class="text-end">Amount Paid (UGX)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoice->payments as $pay)
                    <tr>
                        <td class="fw-semibold">{{ $pay->receipt_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $pay->payment_stage }}</span></td>
                        <td class="small">{{ $pay->payment_method }} @if($pay->reference_no)({{ $pay->reference_no }})@endif</td>
                        <td class="text-end fw-semibold text-success">{{ number_format($pay->amount) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3 small">No payments recorded against this invoice yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
