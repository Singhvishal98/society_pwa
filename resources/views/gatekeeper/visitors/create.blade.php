@extends('gatekeeper.layouts.app')

@section('title', 'New Visitor Entry')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Visitor Details</h5>
                <a href="{{ route('gatekeeper.dashboard') }}" class="btn btn-sm btn-outline-secondary">Go Back</a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('gatekeeper.visitors.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Society</label>
                            <select class="form-select" name="society_id" id="society_id" required>
                                <option value="">-- Choose Society --</option>
                                @foreach($societies as $society)
                                    <option value="{{ $society->id }}">{{ $society->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Flat To Visit</label>
                            <select class="form-select" name="flat_id" id="flat_id" required>
                                <option value="">-- Choose Flat --</option>
                                @foreach($societies as $society)
                                    @foreach($society->wings as $wing)
                                        @foreach($wing->flats as $flat)
                                            <option value="{{ $flat->id }}" data-society="{{ $society->id }}">
                                                {{ $wing->name }} - {{ $flat->flat_number }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </select>
                            <div class="form-text">Select the society first to filter flats.</div>
                        </div>

                        <div class="col-12 mt-4 text-primary text-uppercase fw-bold" style="font-size: 0.8rem;">Personal Info</div>
                        <hr class="mt-0">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Visitor Full Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Rahul Sharma">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mobile Number</label>
                            <input type="tel" name="phone" class="form-control" required placeholder="10-digit number">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Purpose of Visit</label>
                            <select name="purpose" class="form-select" required>
                                <option value="Guest/Relative">Guest / Relative</option>
                                <option value="Delivery (Amazon/Flipkart)">Delivery (Amazon/Flipkart)</option>
                                <option value="Food Delivery (Zomato/Swiggy)">Food Delivery (Zomato/Swiggy)</option>
                                <option value="Cab/Taxi">Cab / Taxi</option>
                                <option value="Service/Repair">Service / Repair</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Vehicle Number (Optional)</label>
                            <input type="text" name="vehicle_no" class="form-control" placeholder="e.g. MH 12 AB 1234">
                        </div>
                    </div>

                    <div class="mt-5 d-grid">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right me-2"></i> Record Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const societySelect = document.getElementById('society_id');
        const flatSelect = document.getElementById('flat_id');

        function filterFlats() {
            const selectedSociety = societySelect.value;
            
            Array.from(flatSelect.options).forEach(option => {
                if(option.value === "") {
                    option.hidden = false;
                    option.disabled = false;
                } else if(option.dataset.society === selectedSociety) {
                    option.hidden = false;
                    option.disabled = false;
                } else {
                    option.hidden = true;
                    option.disabled = true;
                }
            });
            
            flatSelect.value = ""; // Reset flat selection
        }

        societySelect.addEventListener('change', filterFlats);
        
        // Initial setup
        filterFlats();
    });
</script>
@endpush
@endsection
