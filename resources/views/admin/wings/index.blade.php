@extends('admin.layouts.app')

@section('title', 'Wings')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Wings List</h5>
        <a href="{{ route('admin.wings.create') }}" class="btn btn-primary btn-sm">Add New Wing</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Society</th>
                        <th>Wing Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wings as $wing)
                    <tr>
                        <td>{{ $wing->id }}</td>
                        <td>{{ $wing->society->name }}</td>
                        <td>{{ $wing->name }}</td>
                        <td>
                            <a href="{{ route('admin.wings.edit', $wing) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.wings.destroy', $wing) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this wing?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No wings found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($wings->hasPages())
    <div class="card-footer bg-white">
        {{ $wings->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
