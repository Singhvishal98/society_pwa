@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="mb-0 text-gray-800 fw-bold">Community Polls</h2>
            <a href="{{ route('admin.polls.create') }}" class="btn btn-primary shadow-sm hover-scale">
                <i class="bi bi-pie-chart-fill me-1"></i> Create Poll
            </a>
        </div>
    </div>

    <div class="row">
        @forelse($polls as $poll)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 rounded-3">
                    <div class="card-header bg-white pt-3 pb-2 border-bottom-0 d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-secondary mb-2">{{ $poll->society->name }}</span>
                            <h5 class="card-title fw-bold text-dark mb-0">{{ $poll->question }}</h5>
                            <div class="small text-muted mt-1">Asked on {{ $poll->created_at->format('M d, Y') }}</div>
                        </div>
                        <div>
                            @if($poll->is_active)
                                <span class="badge bg-success shadow-sm px-2 py-1"><i class="bi bi-broadcast me-1"></i> Live</span>
                            @else
                                <span class="badge bg-danger shadow-sm px-2 py-1"><i class="bi bi-lock me-1"></i> Closed</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body">
                        @php
                            $totalVotes = $poll->options->sum(function($option) {
                                return $option->votes->count();
                            });
                        @endphp

                        <div class="mb-3 text-muted small fw-bold text-end">
                            Total Participants: <span class="badge bg-primary rounded-pill">{{ $totalVotes }}</span>
                        </div>

                        <div class="list-group list-group-flush mb-3">
                            @foreach($poll->options as $option)
                                @php
                                    $optionVotes = $option->votes->count();
                                    $percentage = $totalVotes > 0 ? round(($optionVotes / $totalVotes) * 100) : 0;
                                @endphp
                                <div class="list-group-item px-0 border-0 pb-3">
                                    <div class="d-flex justify-content-between align-items-end mb-1">
                                        <span class="fw-medium text-dark">{{ $option->option_text }}</span>
                                        <span class="small fw-bold text-muted">{{ $optionVotes }} votes ({{ $percentage }}%)</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top py-3 d-flex justify-content-between align-items-center rounded-bottom-3">
                        <form action="{{ route('admin.polls.update', $poll) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm {{ $poll->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                {!! $poll->is_active ? '<i class="bi bi-stop-circle me-1"></i> Close Poll' : '<i class="bi bi-play-circle me-1"></i> Re-open Poll' !!}
                            </button>
                        </form>

                        <form action="{{ route('admin.polls.destroy', $poll) }}" method="POST" onsubmit="return confirm('Deleting this poll will permanently erase all associated voting data. Are you absolutely sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete completely">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-pie-chart text-muted display-4 d-block mb-3"></i>
                        <h4 class="text-dark fw-bold">No Polls Run Yet</h4>
                        <p class="text-muted">Start engaging with your society by asking questions and running polls!</p>
                        <a href="{{ route('admin.polls.create') }}" class="btn btn-primary mt-2">Create First Poll</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
    
    @if($polls->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $polls->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
