@extends('admin.layouts.app')

@section('title', 'Edit Flat')

@section('content')
<div class="card max-w-2xl">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Flat</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.flats.update', $flat) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="wing_id" class="form-label">Wing <span class="text-danger">*</span></label>
                <select class="form-select" id="wing_id" name="wing_id" required>
                    <option value="">Select Wing</option>
                    @foreach($wings as $wing)
                        <option value="{{ $wing->id }}" {{ old('wing_id', $flat->wing_id) == $wing->id ? 'selected' : '' }}>
                            {{ $wing->society->name }} - Wing {{ $wing->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="flat_number" class="form-label">Flat Number <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="flat_number" name="flat_number" value="{{ old('flat_number', $flat->flat_number) }}" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="type" class="form-label">Type (e.g. 2BHK)</label>
                    <input type="text" class="form-control" id="type" name="type" value="{{ old('type', $flat->type) }}">
                </div>
                <div class="col-md-6">
                    <label for="area" class="form-label">Area (sq.ft)</label>
                    <input type="text" class="form-control" id="area" name="area" value="{{ old('area', $flat->area) }}">
                </div>
            </div>

            <div class="mb-4">
                <label for="user_id" class="form-label">Assign to Member</label>
                <select class="form-select" id="user_id" name="user_id">
                    <option value="">-- Unassigned --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $flat->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Flat</button>
            <a href="{{ route('admin.flats.index') }}" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
