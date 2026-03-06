@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Edit Notice / Circular</h5>
                    <a href="{{ route('admin.notices.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.notices.update', $notice) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Target Society</label>
                                <select class="form-select @error('society_id') is-invalid @enderror" name="society_id" required>
                                    @foreach($societies as $society)
                                        <option value="{{ $society->id }}" {{ old('society_id', $notice->society_id) == $society->id ? 'selected' : '' }}>
                                            {{ $society->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('society_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Expiry Date (Optional)</label>
                                <input type="date" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" value="{{ old('expiry_date', optional($notice->expiry_date)->format('Y-m-d')) }}">
                                <div class="form-text">Clear this to make the notice permanent.</div>
                                @error('expiry_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Notice Title Subject</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $notice->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Detailed Description / Content</label>
                                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="5" required>{{ old('content', $notice->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Update Document/Image (Optional)</label>
                                @if($notice->attachment_path)
                                    <div class="mb-2">
                                        <span class="badge bg-info text-dark">Current Attachment Exists</span>
                                        <a href="{{ asset('storage/' . $notice->attachment_path) }}" target="_blank" class="ms-2 small text-decoration-none">View Current</a>
                                    </div>
                                @endif
                                <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Upload a new file to replace the existing one, or leave blank to keep current. Max size: 5MB.</div>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ old('is_active', $notice->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold ms-2" for="isActiveSwitch">Publish and make visible to members</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-primary shadow px-5">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
