@extends('admin.layouts.app')

@section('title', 'Manage Meetings')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold leading-6 text-gray-900">Meetings List</h1>
                <p class="mt-2 text-sm text-gray-700">A list of all society meetings, their status, and the ability to notify members via WhatsApp.</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <a href="{{ route('admin.meetings.create') }}" class="btn btn-primary bg-indigo-600 border-0">Schedule Meeting</a>
            </div>
        </div>

        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                        <table class="table table-hover min-w-full divide-y divide-gray-300">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Title</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date & Time</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-end">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($meetings as $meeting)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                            {{ $meeting->title }}
                                            @if($meeting->meeting_link)
                                                <div class="text-xs text-indigo-600"><a href="{{ $meeting->meeting_link }}" target="_blank">View Link</a></div>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $meeting->meeting_date->format('d M, Y h:i A') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            @if ($meeting->status === 'scheduled')
                                                <span class="badge bg-primary">Scheduled</span>
                                            @elseif ($meeting->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-danger">Cancelled</span>
                                            @endif
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-end text-sm font-medium sm:pr-6">
                                            <!-- WhatsApp Notify Button -->
                                            @php
                                                $waText = urlencode("Society Update: A meeting regarding '{$meeting->title}' is scheduled on {$meeting->meeting_date->format('d M, Y h:i A')}. Please try to attend. " . ($meeting->meeting_link ? "Link: {$meeting->meeting_link}" : ""));
                                            @endphp
                                            <a href="https://wa.me/?text={{ $waText }}" target="_blank" class="btn btn-sm btn-outline-success me-2">
                                                <i class="bi bi-whatsapp"></i> Notify
                                            </a>

                                            <a href="{{ route('admin.meetings.edit', $meeting) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                            <form action="{{ route('admin.meetings.destroy', $meeting) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this meeting?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-sm text-gray-500">No meetings scheduled.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            {{ $meetings->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
