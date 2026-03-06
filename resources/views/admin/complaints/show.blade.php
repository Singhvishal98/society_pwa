@extends('admin.layouts.app')

@section('title', 'Complaint Details')

@section('content')
<div class="card max-w-4xl mx-auto">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Complaint #{{ $complaint->id }}</h5>
        <div>
            @if($complaint->status == 'Resolved')
                <span class="badge bg-success fs-6">Resolved</span>
            @elseif($complaint->status == 'In Progress')
                <span class="badge bg-warning text-dark fs-6">In Progress</span>
            @else
                <span class="badge bg-danger fs-6">Open</span>
            @endif
        </div>
    </div>
    
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted mb-1">Submitted By</h6>
                <p class="fw-bold mb-0">{{ $complaint->user->name }} ({{ $complaint->user->email }})</p>
            </div>
            <div class="col-md-6 text-md-end">
                <h6 class="text-muted mb-1">Date Submitted</h6>
                <p class="mb-0">{{ $complaint->created_at->format('d F Y, H:i A') }}</p>
            </div>
        </div>

        <hr>

        <div class="mb-4 mt-4">
            <h6 class="text-muted mb-2">Subject</h6>
            <h5 class="fw-bold">{{ $complaint->subject }}</h5>
        </div>

        <div class="mb-4">
            <h6 class="text-muted mb-2">Description / Details</h6>
            <div class="p-3 bg-light rounded border">
                {!! nl2br(e($complaint->description)) !!}
            </div>
        </div>

        <div class="d-flex mt-5">
            <a href="{{ route('admin.complaints.index') }}" class="btn btn-light border me-2">Back to List</a>
            <a href="{{ route('admin.complaints.edit', $complaint) }}" class="btn btn-primary">Update Status</a>
        </div>
    </div>
</div>
@endsection
