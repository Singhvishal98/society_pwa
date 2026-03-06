@extends('admin.layouts.app')

@section('title', 'Flats')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Flats List</h5>
        <a href="{{ route('admin.flats.create') }}" class="btn btn-primary btn-sm">Add New Flat</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Society - Wing</th>
                        <th>Flat Number</th>
                        <th>Member Assigned</th>
                        <th>Type / Area</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($flats as $flat)
                    <tr>
                        <td>{{ $flat->id }}</td>
                        <td>{{ $flat->wing->society->name }} - {{ $flat->wing->name }}</td>
                        <td>{{ $flat->flat_number }}</td>
                        <td>
                            @if($flat->user)
                                <span class="badge bg-success">{{ $flat->user->name }}</span>
                            @else
                                <span class="badge bg-secondary">Unassigned</span>
                            @endif
                        </td>
                        <td>{{ $flat->type ?? '-' }} / {{ $flat->area ? $flat->area . ' sq.ft' : '-' }}</td>
                        <td>
                            <a href="{{ route('admin.flats.edit', $flat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.flats.destroy', $flat) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this flat?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No flats found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($flats->hasPages())
    <div class="card-footer bg-white">
        {{ $flats->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
