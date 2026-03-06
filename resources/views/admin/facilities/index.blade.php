@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="mb-0 text-gray-800 fw-bold">Manage Facilities / Amenities</h2>
            <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary shadow-sm hover-scale">
                <i class="bi bi-plus-lg me-1"></i> Add Facility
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
                                    <th class="ps-4">Facility Name</th>
                                    <th>Society</th>
                                    <th>Fee Type</th>
                                    <th>Amount (₹)</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($facilities as $facility)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $facility->name }}</div>
                                            <div class="small text-muted text-truncate" style="max-width: 250px;">
                                                {{ $facility->description ?? 'No description' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $facility->society->name }}</span>
                                        </td>
                                        <td>
                                            @if($facility->is_paid)
                                                <span class="badge bg-warning text-dark"><i class="bi bi-currency-rupee"></i> Paid</span>
                                            @else
                                                <span class="badge bg-success"><i class="bi bi-gift"></i> Free</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            {{ $facility->is_paid ? number_format($facility->fee_amount, 2) : '-' }}
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this facility? This cannot be undone.');">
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
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-building fs-1 d-block mb-3"></i>
                                            <p class="mb-0 fs-5">No facilities created yet.</p>
                                            <a href="{{ route('admin.facilities.create') }}" class="btn btn-sm btn-outline-primary mt-3">Create First Facility</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($facilities->hasPages())
                    <div class="card-footer bg-white py-3 border-top-0">
                        {{ $facilities->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
