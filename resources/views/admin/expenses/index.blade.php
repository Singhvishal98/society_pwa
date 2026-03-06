@extends('admin.layouts.app')

@section('title', 'Expense Tracker')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-bg-secondary">
            <div class="card-body">
                <h5 class="card-title">Total Expenses</h5>
                <h2 class="mb-0">₹{{ number_format($totalExpenses, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Expenses List</h5>
        <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary btn-sm">Record New Expense</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Amount (₹)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->id }}</td>
                        <td>{{ $expense->expense_date->format('d M Y') }}</td>
                        <td>{{ $expense->title }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($expense->description, 50) ?? '-' }}</td>
                        <td>₹{{ number_format($expense->amount, 2) }}</td>
                        <td>
                            <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this expense?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No expenses recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($expenses->hasPages())
    <div class="card-footer bg-white">
        {{ $expenses->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
