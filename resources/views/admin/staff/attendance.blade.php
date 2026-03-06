@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row align-items-center mb-4 pb-3 border-bottom">
        <div class="col-md-8">
            <h2 class="mb-1 text-gray-800 fw-bold d-flex align-items-center">
                <i class="bi bi-clock-history text-primary me-2"></i> Attendance Log
            </h2>
            <p class="mb-0 text-muted">Viewing history for <strong>{{ $staff->name }}</strong> ({{ $staff->role }} - {{ $staff->society->name }})</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Directory
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4 g-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-primary text-white shadow-sm border-0 rounded-3 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: 0.75rem;">Total Days Logged</h6>
                    <h3 class="mb-0">{{ $attendances->total() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-success text-white shadow-sm border-0 rounded-3 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: 0.75rem;">Status</h6>
                    <h3 class="mb-0">{{ $staff->is_active ? 'Active Employee' : 'Inactive Employee' }}</h3>
                </div>
            </div>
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
                                    <th class="ps-4">Date</th>
                                    <th>Status</th>
                                    <th>Check-In Time</th>
                                    <th>Check-Out Time</th>
                                    <th>Hours Worked</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $log)
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">
                                            {{ $log->date->format('D, M d, Y') }}
                                        </td>
                                        <td>
                                            @if($log->status === 'present')
                                                <span class="badge bg-success">Present</span>
                                            @elseif($log->status === 'absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @elseif($log->status === 'half_day')
                                                <span class="badge bg-warning text-dark">Half Day</span>
                                            @elseif($log->status === 'late')
                                                <span class="badge bg-info text-dark">Late</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->check_in)
                                                <span class="text-muted fw-medium"><i class="bi bi-box-arrow-in-right text-success me-1"></i> {{ \Carbon\Carbon::parse($log->check_in)->format('h:i A') }}</span>
                                            @else
                                                <span class="text-muted fst-italic">--</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->check_out)
                                                <span class="text-muted fw-medium"><i class="bi bi-box-arrow-right text-danger me-1"></i> {{ \Carbon\Carbon::parse($log->check_out)->format('h:i A') }}</span>
                                            @else
                                                <span class="text-muted fst-italic">--</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->check_in && $log->check_out)
                                                @php
                                                    $in = \Carbon\Carbon::parse($log->check_in);
                                                    $out = \Carbon\Carbon::parse($log->check_out);
                                                    $diff = $in->diff($out);
                                                @endphp
                                                <span class="badge bg-light text-dark border">{{ $diff->format('%h hr %i min') }}</span>
                                            @else
                                                <span class="text-muted fst-italic">--</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-calendar-x fs-1 d-block mb-3 text-secondary"></i>
                                            <p class="mb-0 fs-5 fw-bold text-dark">No Attendance Logs Found</p>
                                            <p class="small">Gatekeepers or Admins have not logged any attendance data for {{ $staff->name }} yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($attendances->hasPages())
                    <div class="card-footer bg-white py-3 border-top-0">
                        {{ $attendances->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
