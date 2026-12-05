@extends('layouts.app')

@section('title', 'Record Payment · Apex Interiors')
@section('header', 'Record Client Payment Receipt')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 780px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Receipt Number</label>
                    <input type="text" name="receipt_number" value="{{ old('receipt_number', 'RCT-' . date('Y') . '-' . rand(1000, 9999)) }}" class="form-control @error('receipt_number') is-invalid @enderror" required>
                    @error('receipt_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Invoice (Showing Unpaid / Partial Balances)</label>
                    <select name="invoice_id" class="form-select @error('invoice_id') is-invalid @enderror" required>
                        <option value="">Select Invoice...</option>
                        @foreach($invoices as $inv)
                            <option value="{{ $inv->id }}" {{ old('invoice_id', $selectedInvoiceId) == $inv->id ? 'selected' : '' }}>
                                {{ $inv->invoice_number }} · {{ $inv->client->company_name }} — Balance Due: UGX {{ number_format($inv->balance_due) }}
                            </option>
                        @endforeach
                    </select>
                    @error('invoice_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Amount Paid (UGX)</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" min="1" class="form-control @error('amount') is-invalid @enderror" placeholder="e.g. 1500000" required>
                    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Payment Stage</label>
                    <select name="payment_stage" class="form-select @error('payment_stage') is-invalid @enderror" required>
                        @foreach(['Initial Deposit', 'Milestone Payment', 'Final Balance', 'Full Payment'] as $stage)
                            <option value="{{ $stage }}" {{ old('payment_stage') === $stage ? 'selected' : '' }}>{{ $stage }}</option>
                        @endforeach
                    </select>
                    @error('payment_stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        @foreach(['Bank Transfer', 'Cheque', 'Mobile Money', 'Cash'] as $method)
                            <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                        @endforeach
                    </select>
                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Bank / Transaction Reference # (Optional)</label>
                    <input type="text" name="reference_no" value="{{ old('reference_no') }}" class="form-control" placeholder="e.g. EFT-9928371 or Mobile Money ID">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="form-control @error('payment_date') is-invalid @enderror" required>
                    @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Accounting Notes (Optional)</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Deposit confirmation or cheque clearance notes...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Save Payment Receipt</button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

