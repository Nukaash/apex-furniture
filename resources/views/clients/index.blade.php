@extends('layouts.app')

@section('title', 'Clients · Apex Interiors')
@section('header', 'Corporate & Commercial Clients')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" action="{{ route('clients.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Code, company, contact, phone...">
        <select name="industry" class="form-select form-select-sm" style="width: 195px;">
            <option value="">All Industries</option>
            @foreach(['Banking & Finance', 'Hospitality & Hotels', 'Corporate Office', 'Education & Healthcare', 'Retail & Commercial'] as $ind)
                <option value="{{ $ind }}" {{ request('industry') === $ind ? 'selected' : '' }}>{{ $ind }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
        @if(request()->hasAny(['search', 'industry']))
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>

    <a href="{{ route('clients.create') }}" class="btn btn-dark btn-sm">
        <i class="fa-solid fa-plus me-1 text-warning"></i>Register Client
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Company &amp; Industry</th>
                    <th>Contact Person</th>
                    <th>Delivery Site</th>
                    <th>Credit Limit (UGX)</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td class="fw-semibold">{{ $client->client_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $client->company_name }}</div>
                            <small class="text-muted">{{ $client->industry }} @if($client->tax_tin) · TIN: {{ $client->tax_tin }} @endif</small>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $client->contact_person }}</div>
                            <small class="text-muted">{{ $client->phone }} · {{ $client->user->email }}</small>
                        </td>
                        <td class="small">{{ Str::limit($client->delivery_address, 40) }}</td>
                        <td class="fw-semibold">{{ number_format($client->credit_limit) }}</td>
                        <td class="text-end">
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this client and their portal login?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No corporate clients registered yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($clients->hasPages())
        <div class="card-footer bg-white">
            {{ $clients->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
