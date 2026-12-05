@extends('layouts.app')

@section('title', 'Edit Client · Apex Interiors')
@section('header', 'Edit Client · ' . $client->client_code)

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 850px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Client Code</label>
                    <input type="text" name="client_code" value="{{ old('client_code', $client->client_code) }}" class="form-control @error('client_code') is-invalid @enderror" required>
                    @error('client_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Company / Organization Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $client->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" required>
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Industry Sector</label>
                    <select name="industry" class="form-select @error('industry') is-invalid @enderror" required>
                        @foreach(['Banking & Finance', 'Hospitality & Hotels', 'Corporate Office', 'Education & Healthcare', 'Retail & Commercial'] as $ind)
                            <option value="{{ $ind }}" {{ old('industry', $client->industry) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                        @endforeach
                    </select>
                    @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Primary Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $client->contact_person) }}" class="form-control @error('contact_person') is-invalid @enderror" required>
                    @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Portal Login Email</label>
                    <input type="email" name="email" value="{{ old('email', $client->user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Primary Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Alternative Phone (Optional)</label>
                    <input type="text" name="alt_phone" value="{{ old('alt_phone', $client->alt_phone) }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tax TIN (Optional)</label>
                    <input type="text" name="tax_tin" value="{{ old('tax_tin', $client->tax_tin) }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Head Office Billing Address</label>
                    <input type="text" name="billing_address" value="{{ old('billing_address', $client->billing_address) }}" class="form-control @error('billing_address') is-invalid @enderror" required>
                    @error('billing_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Installation / Delivery Site Address</label>
                    <input type="text" name="delivery_address" value="{{ old('delivery_address', $client->delivery_address) }}" class="form-control @error('delivery_address') is-invalid @enderror" required>
                    @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Approved Corporate Credit Limit (UGX)</label>
                    <input type="number" step="0.01" name="credit_limit" value="{{ old('credit_limit', $client->credit_limit) }}" min="0" class="form-control @error('credit_limit') is-invalid @enderror" required>
                    @error('credit_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Update Client Profile</button>
                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
