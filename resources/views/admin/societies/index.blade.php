@extends('admin.layouts.app')

@section('title', 'Societies')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Societies List</h5>
        <a href="{{ route('admin.societies.create') }}" class="btn btn-primary btn-sm">Add New Society</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Registration No.</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($societies as $society)
                    <tr>
                        <td>{{ $society->id }}</td>
                        <td>{{ $society->name }}</td>
                        <td>{{ $society->registration_number ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($society->address, 50) ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.societies.edit', $society) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.societies.destroy', $society) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this society?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No societies found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($societies->hasPages())
    <div class="card-footer bg-white">
        {{ $societies->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
