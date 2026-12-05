@extends('layouts.app')

@section('title', 'Generate Invoice · Apex Interiors')
@section('header', 'Generate Commercial VAT Invoice')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 760px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('invoices.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Invoice Number</label>
                    <input type="text" name="invoice_number" value="{{ old('invoice_number', 'INV-' . date('Y') . '-' . rand(1000, 9999)) }}" class="form-control @error('invoice_number') is-invalid @enderror" required>
                    @error('invoice_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Custom Order to Bill</label>
                    <select name="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                        <option value="">Select Custom Order...</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                {{ $order->order_number }} · {{ $order->client->company_name }} — UGX {{ number_format($order->total_amount) }}
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">VAT Rate (%)</label>
                    <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', 18) }}" min="0" max="100" class="form-control @error('tax_rate') is-invalid @enderror" required>
                    @error('tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Issue Date</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', date('Y-m-d')) }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Payment Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" class="form-control @error('due_date') is-invalid @enderror" required>
                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Payment Terms / Billing Notes (Optional)</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="e.g. 60% initial deposit required prior to timber procurement; 40% final balance on delivery.">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Generate Commercial Invoice</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
