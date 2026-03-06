@extends('admin.layouts.app')

@section('title', 'Add Wing')

@section('content')
<div class="card max-w-2xl">
    <div class="card-header bg-white">
        <h5 class="mb-0">Wing Details</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.wings.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="society_id" class="form-label">Society <span class="text-danger">*</span></label>
                <select class="form-select" id="society_id" name="society_id" required>
                    <option value="">Select Society</option>
                    @foreach($societies as $society)
                        <option value="{{ $society->id }}" {{ old('society_id') == $society->id ? 'selected' : '' }}>{{ $society->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="name" class="form-label">Wing Name (e.g. A, B-12) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Save Wing</button>
            <a href="{{ route('admin.wings.index') }}" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
