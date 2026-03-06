@extends('gatekeeper.layouts.app')

@section('title', 'Visitor Log')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Recent Entries</h5>
        <a href="{{ route('gatekeeper.visitors.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> New Entry</a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Visitor Name</th>
                        <th>Mobile</th>
                        <th>Visiting Flat</th>
                        <th>Purpose</th>
                        <th>In Time</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visitors as $visitor)
                        <tr>
                            <td class="ps-4 fw-bold">
                                {{ $visitor->name }}
                                @if($visitor->vehicle_no)
                                    <div class="text-muted small fw-normal"><i class="bi bi-car-front text-secondary"></i> {{ $visitor->vehicle_no }}</div>
                                @endif
                            </td>
                            <td>{{ $visitor->phone }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $visitor->flat->wing->name }} - {{ $visitor->flat->flat_number }}</span>
                            </td>
                            <td>{{ $visitor->purpose }}</td>
                            <td>{{ $visitor->in_time ? $visitor->in_time->format('h:i A') : '-' }}</td>
                            <td>
                                @if($visitor->status === 'pending')
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Waiting</span>
                                @elseif($visitor->status === 'approved')
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Inside</span>
                                @elseif($visitor->status === 'rejected')
                                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rejected</span>
                                @else
                                    <span class="badge bg-secondary"><i class="bi bi-box-arrow-right"></i> Left</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($visitor->status === 'approved' || $visitor->status === 'pending')
                                    <form action="{{ route('gatekeeper.visitors.update', $visitor) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="action" value="checkout">
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold" onclick="return confirm('Mark this visitor as left?');">
                                            Checkout
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">{{ $visitor->out_time ? $visitor->out_time->format('h:i A') : 'N/A' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
                                No visitor logs found for today.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($visitors->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $visitors->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
