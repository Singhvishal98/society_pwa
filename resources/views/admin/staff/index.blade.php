@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="mb-0 text-gray-800 fw-bold">Staff Directory</h2>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary shadow-sm hover-scale">
                <i class="bi bi-person-plus-fill me-1"></i> Add New Staff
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
                                    <th class="ps-4">Staff Name & Contact</th>
                                    <th>Role / Position</th>
                                    <th>Society</th>
                                    <th>Salary</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Manage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($staffs as $staff)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $staff->name }}</div>
                                            <div class="small">
                                                @if($staff->phone)
                                                    <a href="tel:{{ $staff->phone }}" class="text-decoration-none text-muted"><i class="bi bi-telephone-fill me-1"></i>{{ $staff->phone }}</a>
                                                @else
                                                    <span class="text-muted fst-italic">No Phone Recorded</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary rounded-pill px-3">{{ $staff->role }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted fw-bold">{{ $staff->society->name }}</span>
                                        </td>
                                        <td>
                                            @if($staff->salary)
                                                <span class="fw-bold text-dark">₹{{ number_format($staff->salary, 2) }}</span>
                                            @else
                                                <span class="text-muted">Not Set</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($staff->is_active)
                                                <span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-circle-fill text-success" style="font-size: 0.5rem; vertical-align: middle;"></i> Active</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-circle-fill text-danger" style="font-size: 0.5rem; vertical-align: middle;"></i> Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.staff.attendance.index', $staff) }}" class="btn btn-sm btn-outline-info" title="View Attendance Log">
                                                    <i class="bi bi-calendar-check-fill"></i> Log
                                                </a>
                                                <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-sm btn-outline-primary" title="Edit Profile">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                                <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Are you sure you want to completely remove this staff record? Related attendance records will also be lost.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Terminate Data">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-people fs-1 d-block mb-3 text-secondary"></i>
                                            <p class="mb-0 fs-5 fw-bold text-dark">No Staff Hired Yet</p>
                                            <p class="small">Add your Gatekeepers, Cleaners, and Management staff here.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($staffs->hasPages())
                    <div class="card-footer bg-white py-3 border-top-0">
                        {{ $staffs->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
