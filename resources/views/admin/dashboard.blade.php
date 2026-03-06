@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Flats</h5>
                <h2 class="mb-0">{{ $stats['total_flats'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Collection</h5>
                <h2 class="mb-0">₹{{ number_format($stats['total_collection']) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Pending Dues</h5>
                <h2 class="mb-0">₹{{ number_format($stats['pending_dues']) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title">Active Complaints</h5>
                <h2 class="mb-0">{{ $stats['active_complaints'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-bar-chart-line me-2 text-primary"></i> Financial Overview (Past 6 Months)
            </div>
            <div class="card-body">
                <canvas id="financeChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-lightning-charge me-2 text-warning"></i> Quick Actions
    </div>
    <div class="card-body">
        <a href="{{ route('admin.societies.create') }}" class="btn btn-outline-primary mb-2 me-2">Create Society</a>
        <a href="{{ route('admin.wings.create') }}" class="btn btn-outline-success mb-2 me-2">Add Wing</a>
        <a href="{{ route('admin.flats.create') }}" class="btn btn-outline-info mb-2 me-2">Add Flat</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-warning mb-2">Register Member</a>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('financeChart').getContext('2d');
        
        const chartData = @json($chartData ?? null);
        
        if(chartData) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Income (Collections)',
                            data: chartData.income,
                            backgroundColor: 'rgba(25, 135, 84, 0.7)',
                            borderColor: 'rgb(25, 135, 84)',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Expenses',
                            data: chartData.expenses,
                            backgroundColor: 'rgba(220, 53, 69, 0.7)',
                            borderColor: 'rgb(220, 53, 69)',
                            borderWidth: 1,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString('en-IN');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) label += ': ';
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
