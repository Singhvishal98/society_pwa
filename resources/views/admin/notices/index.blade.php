@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="mb-0 text-gray-800 fw-bold">Digital Notice Board</h2>
            <a href="{{ route('admin.notices.create') }}" class="btn btn-primary shadow-sm hover-scale">
                <i class="bi bi-megaphone me-1"></i> Broadcast Notice
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Title & Details</th>
                                    <th>Target Society</th>
                                    <th>Status</th>
                                    <th>Attachment</th>
                                    <th>Published On</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notices as $notice)
                                    <tr>
                                        <td class="ps-4" style="max-width: 300px;">
                                            <div class="fw-bold text-dark text-truncate">{{ $notice->title }}</div>
                                            <div class="small text-muted text-truncate">{{ $notice->content }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $notice->society->name }}</span>
                                        </td>
                                        <td>
                                            @if($notice->is_active)
                                                @if($notice->expiry_date && $notice->expiry_date < now())
                                                    <span class="badge bg-warning text-dark">Expired</span>
                                                @else
                                                    <span class="badge bg-success">Active</span>
                                                @endif
                                            @else
                                                <span class="badge bg-danger">Draft / Hidden</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($notice->attachment_path)
                                                <a href="{{ asset('storage/' . $notice->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Attachment">
                                                    <i class="bi bi-paperclip"></i> View File
                                                </a>
                                            @else
                                                <span class="text-muted small">No File</span>
                                            @endif
                                        </td>
                                        <td>{{ $notice->created_at->format('d M, Y h:i A') }}</td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-sm btn-outline-primary" title="Edit Notice">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this notice? It will be removed from all member dashboards.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-info-square fs-1 d-block mb-3"></i>
                                            <p class="mb-0 fs-5">No notices have been broadcasted yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($notices->hasPages())
                    <div class="card-footer bg-white py-3 border-top-0">
                        {{ $notices->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
