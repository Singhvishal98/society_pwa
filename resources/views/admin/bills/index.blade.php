@extends('admin.layouts.app')

@section('title', 'Maintenance Bills')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Bills List</h5>
        <a href="{{ route('admin.bills.create') }}" class="btn btn-primary btn-sm">Generate Monthly Bills</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Billing Month</th>
                        <th>Flat</th>
                        <th>Member</th>
                        <th>Total Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills as $bill)
                    <tr>
                        <td>{{ $bill->id }}</td>
                        <td>{{ $bill->billing_month->format('M Y') }}</td>
                        <td>{{ $bill->flat->wing->society->name ?? '' }} - {{ $bill->flat->wing->name ?? '' }} - {{ $bill->flat->flat_number }}</td>
                        <td>{{ $bill->flat->user ? $bill->flat->user->name : 'Unassigned' }}</td>
                        <td>₹{{ number_format($bill->total_amount, 2) }}</td>
                        <td>{{ $bill->due_date->format('d M Y') }}</td>
                        <td>
                            @if($bill->status == 'Paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($bill->status == 'Partially Paid')
                                <span class="badge bg-warning">Partially Paid</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                            
                            @if($bill->late_fee_applied)
                                <span class="badge bg-danger mt-1">Late Fee</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.bills.show', $bill) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            
                            <form action="{{ route('admin.bills.destroy', $bill) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this bill?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No bills found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bills->hasPages())
    <div class="card-footer bg-white">
        {{ $bills->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
