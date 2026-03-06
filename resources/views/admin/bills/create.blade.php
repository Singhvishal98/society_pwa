@extends('admin.layouts.app')

@section('title', 'Generate Monthly Bills')

@section('content')
<div class="card max-w-2xl">
    <div class="card-header bg-white">
        <h5 class="mb-0">Generate Bills for All Flats</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            This action will securely generate a maintenance bill for the specified month for every active flat in the system. Bills that have already been generated for this month will be skipped automatically to prevent duplicates.
        </div>
        
        <form action="{{ route('admin.bills.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="billing_month" class="form-label">Billing Month <span class="text-danger">*</span></label>
                    <input type="month" class="form-control" id="billing_month" name="billing_month" value="{{ old('billing_month', now()->format('Y-m')) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="due_date" name="due_date" value="{{ old('due_date', now()->addDays(15)->format('Y-m-d')) }}" required>
                </div>
            </div>

            <h6 class="mt-4 border-bottom pb-2">Default Bill Items (Applied per Flat)</h6>
            
            <div class="mb-3">
                <label for="maintenance" class="form-label">Maintenance Charges (₹)</label>
                <input type="number" step="0.01" class="form-control" id="maintenance" name="maintenance" value="{{ old('maintenance', 1500) }}" required>
            </div>

            <div class="mb-3">
                <label for="water" class="form-label">Water Charges (₹)</label>
                <input type="number" step="0.01" class="form-control" id="water" name="water" value="{{ old('water', 300) }}" required>
            </div>

            <div class="mb-3">
                <label for="lift" class="form-label">Lift Charges (₹)</label>
                <input type="number" step="0.01" class="form-control" id="lift" name="lift" value="{{ old('lift', 200) }}" required>
            </div>

            <div class="mb-3">
                <label for="security" class="form-label">Security Charges (₹)</label>
                <input type="number" step="0.01" class="form-control" id="security" name="security" value="{{ old('security', 500) }}" required>
            </div>

            <div class="mb-4">
                <label for="sinking_fund" class="form-label">Sinking Fund (₹)</label>
                <input type="number" step="0.01" class="form-control" id="sinking_fund" name="sinking_fund" value="{{ old('sinking_fund', 250) }}" required>
            </div>

            <h6 class="mt-4 border-bottom pb-2">Individual Flat Charges (Optional)</h6>
            <div class="alert alert-secondary small">
                Enter specific Light Bill readings/amounts and optionally attach the actual PDF/image for each flat.
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Flat Details</th>
                            <th>Member</th>
                            <th style="width: 150px;">Light Bill (₹)</th>
                            <th>Upload Document</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($flats as $flat)
                        <tr>
                            <td class="align-middle">{{ $flat->wing->society->name }} - Wing {{ $flat->wing->name }} - Flat {{ $flat->flat_number }}</td>
                            <td class="align-middle">{{ $flat->user ? $flat->user->name : 'Unassigned' }}</td>
                            <td class="align-middle">
                                <input type="number" step="0.01" min="0" class="form-control form-control-sm" name="light_bills[{{ $flat->id }}]" placeholder="0.00" value="{{ old('light_bills.'.$flat->id) }}">
                            </td>
                            <td class="align-middle">
                                <input class="form-control form-control-sm" type="file" name="documents[{{ $flat->id }}]" accept=".pdf,.jpg,.jpeg,.png">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to generate bills for all flats?');">Generate Bills</button>
            <a href="{{ route('admin.bills.index') }}" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
