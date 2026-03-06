@extends('admin.layouts.app')

@section('title', 'Edit Meeting')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Update Details</h5>
            <a href="{{ route('admin.meetings.index') }}" class="btn btn-sm btn-outline-secondary">Back to Meetings</a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.meetings.update', $meeting) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Meeting Title</label>
                        <input type="text" name="title" id="title" value="{{ $meeting->title }}" required class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="meeting_date" class="form-label">Date & Time</label>
                        <input type="datetime-local" name="meeting_date" id="meeting_date" value="{{ $meeting->meeting_date->format('Y-m-d\TH:i') }}" required class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="meeting_link" class="form-label">Meeting Link (Optional)</label>
                        <input type="url" name="meeting_link" id="meeting_link" value="{{ $meeting->meeting_link }}" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="scheduled" {{ $meeting->status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="completed" {{ $meeting->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $meeting->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control">{{ $meeting->description }}</textarea>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary">Update Meeting</button>
                </div>
            </form>
        </div>
    </div>
@endsection
