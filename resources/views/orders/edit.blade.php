@extends('layouts.app')

@section('title', 'Update Order · Apex Interiors')
@section('header', 'Update Order & Production Stage · ' . $order->order_number)

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 850px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('orders.update', $order) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Project / Furniture Title</label>
                    <input type="text" name="project_title" value="{{ old('project_title', $order->project_title) }}" class="form-control @error('project_title') is-invalid @enderror" required>
                    @error('project_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Production Stage / Status</label>
                    <select name="status" class="form-select fw-semibold @error('status') is-invalid @enderror" required>
                        @foreach(['Pending Design', 'Revision Requested', 'Design Approved', 'In Production', 'Quality Check', 'Ready for Delivery', 'Delivered', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', $order->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Dimensions (L x W x H)</label>
                    <input type="text" name="dimensions" value="{{ old('dimensions', $order->dimensions) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Wood / Surface Finish</label>
                    <input type="text" name="finish_type" value="{{ old('finish_type', $order->finish_type) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Priority Level</label>
                    <select name="priority" class="form-select" required>
                        @foreach(['Normal', 'Urgent', 'Corporate SLA'] as $pr)
                            <option value="{{ $pr }}" {{ old('priority', $order->priority) === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assigned Designer</label>
                    <select name="designer_id" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach($designers as $des)
                            <option value="{{ $des->id }}" {{ old('designer_id', $order->designer_id) == $des->id ? 'selected' : '' }}>{{ $des->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assigned Craftsman</label>
                    <select name="craftsman_id" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach($craftsmen as $cr)
                            <option value="{{ $cr->id }}" {{ old('craftsman_id', $order->craftsman_id) == $cr->id ? 'selected' : '' }}>{{ $cr->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Delivery Deadline</label>
                    <input type="date" name="delivery_deadline" value="{{ old('delivery_deadline', $order->delivery_deadline) }}" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Technical Specifications (Changing auto-increments Revision #)</label>
                    <textarea name="specifications" rows="3" class="form-control @error('specifications') is-invalid @enderror" required>{{ old('specifications', $order->specifications) }}</textarea>
                    @error('specifications')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Upload Revised Blueprint (Optional)</label>
                    <input type="file" name="blueprint" class="form-control @error('blueprint') is-invalid @enderror">
                    @error('blueprint')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Revision / Workshop Progress Notes</label>
                    <input type="text" name="revision_notes" value="{{ old('revision_notes', $order->revision_notes) }}" class="form-control" placeholder="e.g. Rev 2 approved by client; moving to Joinery">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-dark px-4">Save Changes</button>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
