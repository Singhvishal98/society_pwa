@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Create New Poll</h5>
                    <a href="{{ route('admin.polls.index') }}" class="btn btn-sm btn-outline-secondary">Go Back</a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.polls.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Target Society</label>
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

                            <div class="col-12 mt-4">
                                <label class="form-label fw-bold">Poll Question</label>
                                <input type="text" name="question" class="form-control form-control-lg @error('question') is-invalid @enderror" value="{{ old('question') }}" placeholder="What should we name the new park?" required>
                                @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <label class="form-label fw-bold d-flex justify-content-between">
                                    Poll Options
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addOptionBtn">+ Add Option</button>
                                </label>
                                
                                <div id="optionsContainer">
                                    <!-- Initially providing 2 mandatory options -->
                                    <div class="input-group mb-2 option-row">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-circle"></i></span>
                                        <input type="text" name="options[]" class="form-control" placeholder="Option 1" required>
                                        <button class="btn btn-outline-danger remove-option" type="button" disabled><i class="bi bi-x-lg"></i></button>
                                    </div>
                                    <div class="input-group mb-2 option-row">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-circle"></i></span>
                                        <input type="text" name="options[]" class="form-control" placeholder="Option 2" required>
                                        <button class="btn btn-outline-danger remove-option" type="button" disabled><i class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                                <div class="form-text mt-2 text-danger">@error('options') {{ $message }} @enderror</div>
                                <div class="form-text mt-2 text-danger">@error('options.*') {{ $message }} @enderror</div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isActiveSwitch" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold ms-2" for="isActiveSwitch">Start collecting votes immediately</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-primary shadow px-5"><i class="bi bi-bar-chart-fill me-2"></i> Publish Poll</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('optionsContainer');
        const addBtn = document.getElementById('addOptionBtn');

        addBtn.addEventListener('click', function() {
            const rowCount = container.querySelectorAll('.option-row').length + 1;
            const newRow = document.createElement('div');
            newRow.className = 'input-group mb-2 option-row';
            newRow.innerHTML = `
                <span class="input-group-text bg-light text-muted"><i class="bi bi-circle"></i></span>
                <input type="text" name="options[]" class="form-control" placeholder="Option ${rowCount}" required>
                <button class="btn btn-outline-danger remove-option" type="button"><i class="bi bi-x-lg"></i></button>
            `;
            container.appendChild(newRow);
            
            // Re-apply removal logic
            setupRemoveButtons();
        });

        function setupRemoveButtons() {
            const removeBtns = document.querySelectorAll('.remove-option');
            removeBtns.forEach((btn, index) => {
                // Keep first two disabled just to make sure they submit a valid poll
                if (index < 2) {
                    btn.disabled = true;
                } else {
                    btn.disabled = false;
                    btn.onclick = function() {
                        this.closest('.option-row').remove();
                    };
                }
            });
        }
        
        setupRemoveButtons();
    });
</script>
@endsection
