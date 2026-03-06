@extends('admin.layouts.app')

@section('title', 'Schedule New Meeting')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Meeting Details</h5>
            <a href="{{ route('admin.meetings.index') }}" class="btn btn-sm btn-outline-secondary">Back to Meetings</a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.meetings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="society_id" value="{{ $society->id ?? 1 }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Meeting Title</label>
                        <input type="text" name="title" id="title" required class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="meeting_date" class="form-label">Date & Time</label>
                        <input type="datetime-local" name="meeting_date" id="meeting_date" required class="form-control">
                    </div>

                    <div class="col-12">
                        <label for="meeting_link" class="form-label">Meeting Link (Optional, e.g., Zoom/Meet)</label>
                        <input type="url" name="meeting_link" id="meeting_link" class="form-control">
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control"></textarea>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary">Schedule Meeting</button>
                </div>
            </form>
        </div>
    </div>
@endsection
