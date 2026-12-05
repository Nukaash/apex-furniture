@extends('layouts.app')

@section('title', 'Edit Product Category · Apex Interiors')
@section('header', 'Edit Product Line · ' . $category->code)

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Category Code</label>
                    <input type="text" name="code" value="{{ old('code', $category->code) }}" class="form-control @error('code') is-invalid @enderror" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Product Line Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Standard Production Lead Time (Days)</label>
                    <input type="number" name="default_lead_days" value="{{ old('default_lead_days', $category->default_lead_days) }}" min="1" max="365" class="form-control @error('default_lead_days') is-invalid @enderror" required>
                    @error('default_lead_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Starting Base Price (UGX)</label>
                    <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $category->base_price) }}" min="0" class="form-control @error('base_price') is-invalid @enderror" required>
                    @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Commercial Specifications &amp; Overview</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="isActive">Active for New Custom Orders</label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Update Product Category</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
