@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2 class="mb-0 text-gray-800 fw-bold">Vehicle Directory</h2>
            
            <form action="{{ route('admin.vehicles.index') }}" method="GET" class="d-flex" style="max-width: 400px; width: 100%;">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search Registration NO, Sticker, or Owner" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                    @if(request('search'))
                        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Vehicle Details</th>
                                    <th>Sticker NO.</th>
                                    <th>Owner Name</th>
                                    <th>Flat Link</th>
                                    <th>Added On</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($vehicles as $vehicle)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark fs-5 text-uppercase" style="letter-spacing: 1px;">
                                                {{ $vehicle->registration_number }}
                                            </div>
                                            <div class="small text-muted">
                                                @if($vehicle->type === '4-Wheeler')
                                                    <i class="bi bi-car-front-fill text-primary"></i> 4-Wheeler (Car)
                                                @else
                                                    <i class="bi bi-bicycle text-success"></i> 2-Wheeler (Bike/Scooter)
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($vehicle->sticker_number)
                                                <span class="badge bg-dark px-3 py-2 fs-6 border border-secondary">{{ $vehicle->sticker_number }}</span>
                                            @else
                                                <span class="text-muted fst-italic">Not Issued</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $vehicle->user->name }}</div>
                                            <div class="small text-muted">{{ $vehicle->user->phone ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $vehicle->flat->wing->society->name }} <br>
                                                {{ $vehicle->flat->wing->name }} - {{ $vehicle->flat->flat_number }}
                                            </span>
                                        </td>
                                        <td>{{ $vehicle->created_at->format('d M, Y') }}</td>
                                        <td class="text-end pe-4">
                                            @php
                                                $waText = "Dear {$vehicle->user->name}, please move your vehicle ({$vehicle->registration_number}) as it is parked inappropriately. Thank you.";
                                            @endphp
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $vehicle->user->phone) }}?text={{ urlencode($waText) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Send WhatsApp Warning">
                                                <i class="bi bi-whatsapp"></i> Warn
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-car-front fs-1 d-block mb-3"></i>
                                            <p class="mb-0 fs-5">No vehicles found matching criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($vehicles->hasPages())
                    <div class="card-footer bg-white py-3 border-top-0">
                        {{ $vehicles->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
