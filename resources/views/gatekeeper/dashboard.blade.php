@extends('gatekeeper.layouts.app')

@section('title', 'Security Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- Total Visitors Today -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Entries Today</p>
                        <h2 class="mb-0 fw-bold">{{ $totalVisitorsToday }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-people fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Currently Inside -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Currently Inside</p>
                        <h2 class="mb-0 fw-bold">{{ $currentlyInside }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-box-arrow-in-right fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pending Approvals</p>
                        <h2 class="mb-0 fw-bold">{{ $pendingApprovals }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 text-center mt-5">
        <a href="{{ route('gatekeeper.visitors.create') }}" class="btn btn-primary btn-lg px-5 py-3 fs-4 shadow rounded-pill">
            <i class="bi bi-person-plus-fill me-2"></i> New Visitor Entry
        </a>
    </div>
</div>
@endsection
