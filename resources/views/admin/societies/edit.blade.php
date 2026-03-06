@extends('admin.layouts.app')

@section('title', 'Edit Society')

@section('content')
<div class="card max-w-2xl">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Society</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.societies.update', $society) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Society Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $society->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="registration_number" class="form-label">Registration Number</label>
                <input type="text" class="form-control" id="registration_number" name="registration_number" value="{{ old('registration_number', $society->registration_number) }}">
            </div>

            <div class="mb-4">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $society->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Society</button>
            <a href="{{ route('admin.societies.index') }}" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
