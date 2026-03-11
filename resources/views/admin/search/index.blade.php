@extends('admin.layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="card border-0 shadow-sm mb-3" style="border-radius: 14px;">
    <div class="card-body">
        @if($q === '')
            <h5 class="mb-1">Type in search bar to find residents, complaints, or visitors.</h5>
        @else
            <h5 class="mb-1">Results for: "{{ $q }}"</h5>
            <p class="text-muted mb-0">
                {{ $members->count() }} members, {{ $complaints->count() }} complaints, {{ $visitors->count() }} visitors
            </p>
        @endif
    </div>
</div>

@if($q !== '')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white fw-bold">Members</div>
                <div class="card-body">
                    @forelse($members as $member)
                        <div class="border rounded p-2 mb-2">
                            <div class="fw-bold">{{ $member->name }}</div>
                            <div class="small text-muted">{{ $member->email }}</div>
                            <a class="small" href="{{ route('admin.users.edit', $member) }}">Open member</a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No member found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white fw-bold">Complaints</div>
                <div class="card-body">
                    @forelse($complaints as $complaint)
                        <div class="border rounded p-2 mb-2">
                            <div class="fw-bold">{{ $complaint->subject }}</div>
                            <div class="small text-muted">By {{ $complaint->user->name ?? 'Resident' }} | {{ $complaint->status }}</div>
                            <a class="small" href="{{ route('admin.complaints.show', $complaint) }}">Open complaint</a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No complaint found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white fw-bold">Visitors</div>
                <div class="card-body">
                    @forelse($visitors as $visitor)
                        <div class="border rounded p-2 mb-2">
                            <div class="fw-bold">{{ $visitor->name }}</div>
                            <div class="small text-muted">
                                {{ $visitor->phone }} | {{ $visitor->status }}<br>
                                {{ $visitor->flat->wing->society->name ?? 'Society' }} - {{ $visitor->flat->flat_number ?? 'N/A' }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No visitor found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
