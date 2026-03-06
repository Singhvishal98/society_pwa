@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Add New Facility</h5>
                    <a href="{{ route('admin.facilities.index') }}" class="btn btn-sm btn-outline-secondary">Go Back</a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.facilities.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Select Society</label>
                                <select class="form-select @error('society_id') is-invalid @enderror" name="society_id" required>
                                    <option value="">-- Choose Society --</option>
                                    @foreach($societies as $society)
                                        <option value="{{ $society->id }}" {{ old('society_id') == $society->id ? 'selected' : '' }}>
                                            {{ $society->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('society_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Facility Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Clubhouse, Swimming Pool, Party Hall">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Description (Optional)</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Brief details about the facility...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Rules / Terms of Use (Optional)</label>
                                <textarea name="rules" class="form-control @error('rules') is-invalid @enderror" rows="3" placeholder="Any specific rules members must follow?">{{ old('rules') }}</textarea>
                                @error('rules')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mt-4">
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isPaidSwitch" name="is_paid" value="1" {{ old('is_paid') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold ms-2" for="isPaidSwitch">Is this a Paid Facility?</label>
                                </div>
                            </div>

                            <div class="col-md-6 mt-4" id="feeAmountContainer" style="display: {{ old('is_paid') ? 'block' : 'none' }};">
                                <label class="form-label fw-bold">Booking Fee (₹)</label>
                                <input type="number" step="0.01" min="0" name="fee_amount" id="fee_amount" class="form-control @error('fee_amount') is-invalid @enderror" value="{{ old('fee_amount') }}">
                                @error('fee_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-primary shadow px-5">Create Facility</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isPaidSwitch = document.getElementById('isPaidSwitch');
        const feeAmountContainer = document.getElementById('feeAmountContainer');
        const feeAmountInput = document.getElementById('fee_amount');

        isPaidSwitch.addEventListener('change', function() {
            if (this.checked) {
                feeAmountContainer.style.display = 'block';
                feeAmountInput.setAttribute('required', 'required');
            } else {
                feeAmountContainer.style.display = 'none';
                feeAmountInput.removeAttribute('required');
                feeAmountInput.value = '';
            }
        });
    });
</script>
@endpush
@endsection
