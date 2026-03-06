@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-4 d-flex justify-content-between align-items-center rounded-top-4">
                    <h5 class="mb-0 fw-bold d-flex align-items-center"><i class="bi bi-person-badge text-primary me-2 ms-1 fs-4"></i> Profile: New Staff Member</h5>
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-sm btn-light border shadow-sm">Cancel</a>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.staff.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Deploy To Society</label>
                                <select class="form-select" name="society_id" required>
                                    <option value="">-- Choose Assigned Society --</option>
                                    @foreach($societies as $society)
                                        <option value="{{ $society->id }}" {{ old('society_id') == $society->id ? 'selected' : '' }}>
                                            {{ $society->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('society_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Role / Title (e.g Gatekeeper)</label>
                                <input type="text" name="role" class="form-control" value="{{ old('role') }}" placeholder="Plumber, Security Chief, Sweeper..." required>
                                @error('role')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Full Legal Name</label>
                                <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name') }}" placeholder="John Doe" required>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Phone Contact (Optional)</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+91 98765 43210">
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Monthly Salary (₹)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">₹</span>
                                    <input type="number" step="100" name="salary" class="form-control border-start-0 ps-0" value="{{ old('salary') }}" placeholder="15000">
                                </div>
                                <div class="form-text">Leave blank if unpaid or external vendor variable.</div>
                                @error('salary')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4 bg-light rounded-3 p-3 border">
                                <div class="form-check form-switch fs-5 mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold ms-2 text-dark" for="isActiveSwitch">Staff Member is Currently Active</label>
                                </div>
                                <div class="small text-muted ms-5 mt-1">If disabled, they are treated as terminated/suspended and won't appear in daily rosters.</div>
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-primary shadow px-5 py-2 fw-bold text-uppercase" style="letter-spacing: 0.5px;">Onboard Staff Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
