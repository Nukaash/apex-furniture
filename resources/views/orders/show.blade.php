@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' · Apex Interiors')
@section('header', 'Order Specifications · ' . $order->order_number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i>Back to Orders
    </a>

    <div class="d-flex gap-2">
        @if($order->blueprint_path)
            <a href="{{ asset('storage/' . $order->blueprint_path) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="fa-solid fa-file-arrow-down me-1"></i>Download Design Blueprint
            </a>
        @endif
        @if(auth()->user()->role !== 'client')
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-dark">
                <i class="fa-solid fa-pen-to-square me-1 text-warning"></i>Update Stage / Revision
            </a>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">{{ $order->project_title }}</span>
                <div>
                    <span class="badge bg-light text-dark border me-1">Revision {{ $order->revision_number }}</span>
                    <span class="badge bg-dark text-warning">{{ $order->status }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3 small">
                    <div class="col-sm-4">
                        <div class="text-muted">Corporate Client</div>
                        <div class="fw-semibold">{{ $order->client->company_name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Product Line</div>
                        <div class="fw-semibold">{{ $order->category->name }} (Qty: {{ $order->quantity }})</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Delivery Deadline</div>
                        <div class="fw-semibold text-danger">{{ \Carbon\Carbon::parse($order->delivery_deadline)->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Dimensions</div>
                        <div class="fw-semibold">{{ $order->dimensions ?? 'Standard' }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Surface / Wood Finish</div>
                        <div class="fw-semibold">{{ $order->finish_type ?? 'As specified' }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Contract Value</div>
                        <div class="fw-semibold text-success">UGX {{ number_format($order->total_amount) }}</div>
                    </div>
                </div>

                <h6 class="fw-semibold small text-uppercase text-muted border-top pt-3">Approved Client Specifications</h6>
                <p class="small mb-3" style="white-space: pre-line;">{{ $order->specifications }}</p>

                <h6 class="fw-semibold small text-uppercase text-muted border-top pt-3">Design Revision Log</h6>
                <p class="small text-muted mb-0" style="white-space: pre-line;">{{ $order->revision_notes ?? 'No revision notes recorded.' }}</p>
            </div>
        </div>

        {{-- Reserved Bill of Materials --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Reserved Workshop Materials</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Material</th>
                            <th>Reserved Qty</th>
                            <th>Unit Cost (UGX)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->materials as $om)
                            <tr>
                                <td class="fw-semibold">{{ $om->material->sku }}</td>
                                <td>{{ $om->material->name }}</td>
                                <td>{{ $om->quantity_required }} {{ $om->material->unit }}</td>
                                <td>{{ number_format($om->unit_cost_at_order) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3 small">No materials reserved on this order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Assigned Team Card --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Assigned Project Team</div>
            <div class="card-body small">
                <div class="mb-3">
                    <div class="text-muted">Sales Manager</div>
                    <div class="fw-semibold">{{ $order->salesManager->user->name ?? 'Unassigned' }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted">Lead Furniture Designer</div>
                    <div class="fw-semibold">{{ $order->designer->user->name ?? 'Unassigned' }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted">Lead Workshop Craftsman</div>
                    <div class="fw-semibold">{{ $order->craftsman->user->name ?? 'Unassigned' }}</div>
                </div>
                <div class="border-top pt-3">
                    <div class="text-muted">Estimated Workshop Labor</div>
                    <div class="fw-semibold">{{ $order->estimated_hours }} Hours</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
