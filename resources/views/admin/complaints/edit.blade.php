@extends('admin.layouts.app')

@section('title', 'Update Complaint Status')

@section('content')
<div class="card max-w-2xl mx-auto">
    <div class="card-header bg-white">
        <h5 class="mb-0">Update Complaint #{{ $complaint->id }}</h5>
    </div>
    <div class="card-body">
        
        <div class="mb-4 pb-3 border-bottom">
            <h6 class="text-muted mb-1">Subject</h6>
            <p class="fw-bold">{{ $complaint->subject }}</p>
            
            <h6 class="text-muted mb-1">Member</h6>
            <p class="mb-0">{{ $complaint->user->name }}</p>
        </div>

        <form action="{{ route('admin.complaints.update', $complaint) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="status" class="form-label fw-bold">Current Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Open" {{ $complaint->status == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="In Progress" {{ $complaint->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
                @error('status')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex">
                <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                <a href="{{ route('admin.complaints.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>

    </div>
</div>
@endsection
