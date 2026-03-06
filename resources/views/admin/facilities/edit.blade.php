@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Edit Facility: {{ $facility->name }}</h5>
                    <a href="{{ route('admin.facilities.index') }}" class="btn btn-sm btn-outline-secondary">Go Back</a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.facilities.update', $facility) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted">Belongs to Society</label>
                                <input type="text" class="form-control bg-light" value="{{ $facility->society->name }}" readonly>
                                <!-- Cannot change society after creation to avoid breaking historical booking records -->
                            </div>

                            <div class="col-12 mt-3">
                                <label class="form-label fw-bold">Facility Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $facility->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Description (Optional)</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $facility->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Rules / Terms of Use (Optional)</label>
                                <textarea name="rules" class="form-control @error('rules') is-invalid @enderror" rows="3">{{ old('rules', $facility->rules) }}</textarea>
                                @error('rules')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mt-4">
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isPaidSwitch" name="is_paid" value="1" {{ old('is_paid', $facility->is_paid) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold ms-2" for="isPaidSwitch">Is this a Paid Facility?</label>
                                </div>
                            </div>

                            <div class="col-md-6 mt-4" id="feeAmountContainer" style="display: {{ old('is_paid', $facility->is_paid) ? 'block' : 'none' }};">
                                <label class="form-label fw-bold">Booking Fee (₹)</label>
                                <input type="number" step="0.01" min="0" name="fee_amount" id="fee_amount" class="form-control @error('fee_amount') is-invalid @enderror" value="{{ old('fee_amount', $facility->fee_amount) }}">
                                @error('fee_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-danger" onclick="if(confirm('Delete this facility?')) { document.getElementById('delete-form').submit(); }">
                                Delete Facility
                            </button>
                            <button type="submit" class="btn btn-primary shadow px-5">Save Changes</button>
                        </div>
                    </form>

                    <!-- Hidden Delete Form -->
                    <form id="delete-form" action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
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
            }
        });
    });
</script>
@endpush
@endsection
