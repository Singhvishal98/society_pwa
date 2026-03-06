@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row align-items-center mb-4 pb-3 border-bottom">
        <div class="col-md-6">
            <h2 class="mb-1 text-gray-800 fw-bold d-flex align-items-center">
                <i class="bi bi-file-earmark-spreadsheet text-success me-2 ms-1"></i> Balance Sheet
            </h2>
            <p class="mb-0 text-muted">A clear breakdown of society income versus expenses.</p>
        </div>
        <div class="col-md-6 mt-3 mt-md-0">
            <form action="{{ route('admin.reports.balance_sheet') }}" method="GET" class="d-flex justify-content-md-end gap-2 align-items-center">
                <div class="col-auto">
                    <select name="month" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()">
                        <option value="all">Entire Year</option>
                        @for($i=1; $i<=12; $i++)
                            <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>{{ date("F", mktime(0, 0, 0, $i, 10)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <select name="year" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()">
                        @for($y=date('Y'); $y>=date('Y')-5; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="row mb-4 g-4 relative">
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0 rounded-4 h-100 overflow-hidden relative">
                <div class="card-body p-4 z-10 relative">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-2 fs-6"><i class="bi bi-arrow-down-left-circle me-1"></i> Total Inflow</h6>
                    <h2 class="mb-0 fw-bold">₹{{ number_format($totalIncome, 2) }}</h2>
                </div>
                <i class="bi bi-wallet2 text-white opacity-25 position-absolute" style="font-size: 6rem; right: -10px; bottom: -20px;"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white shadow-sm border-0 rounded-4 h-100 overflow-hidden relative">
                <div class="card-body p-4 z-10 relative">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-2 fs-6"><i class="bi bi-arrow-up-right-circle me-1"></i> Total Outflow</h6>
                    <h2 class="mb-0 fw-bold">₹{{ number_format($totalExpense, 2) }}</h2>
                </div>
                <i class="bi bi-cart-x text-white opacity-25 position-absolute" style="font-size: 6rem; right: -10px; bottom: -20px;"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card {{ $netBalance >= 0 ? 'bg-primary' : 'bg-warning text-dark' }} text-white shadow-sm border-0 rounded-4 h-100 overflow-hidden relative">
                <div class="card-body p-4 z-10 relative">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-2 fs-6"><i class="bi bi-bank me-1"></i> Net Balance</h6>
                    <h2 class="mb-0 fw-bold">₹{{ number_format(abs($netBalance), 2) }} {{ $netBalance < 0 ? '(Deficit)' : '' }}</h2>
                </div>
                <i class="bi bi-safe2 text-white opacity-25 position-absolute" style="font-size: 6rem; right: -10px; bottom: -20px;"></i>
            </div>
        </div>
    </div>

    <!-- Breakdown Tables -->
    <div class="row g-4">
        <!-- Incomes -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-success-subtle py-3 border-0 rounded-top-4">
                    <h6 class="mb-0 fw-bold text-success d-flex align-items-center">
                        <i class="bi bi-cash-coin me-2"></i> Income Breakdown
                    </h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Source</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($incomeByCategory as $income)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $income['category'] }}</td>
                                <td class="text-end pe-4 text-success fw-bold">+₹{{ number_format($income['total'], 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-4 text-muted">No income recorded for this period.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td class="ps-4 fw-bold">Total Inflow</td>
                                <td class="text-end pe-4 fw-bold fs-5 text-success">₹{{ number_format($totalIncome, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Expenses -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-danger-subtle py-3 border-0 rounded-top-4">
                    <h6 class="mb-0 fw-bold text-danger d-flex align-items-center">
                        <i class="bi bi-receipt me-2"></i> Expenditure Breakdown
                    </h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Category</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expensesByCategory as $expense)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $expense->category }}</td>
                                <td class="text-end pe-4 text-danger fw-bold">-₹{{ number_format($expense->total, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-4 text-muted">No expenses recorded for this period.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td class="ps-4 fw-bold">Total Outflow</td>
                                <td class="text-end pe-4 fw-bold fs-5 text-danger">₹{{ number_format($totalExpense, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .btn, form, #sidebar, .navbar { display: none !important; }
        body { margin: 0; padding: 20px; background: white; }
        .card { border: 1px solid #ddd !important; box-shadow: none !important; }
    }
</style>
@endsection
