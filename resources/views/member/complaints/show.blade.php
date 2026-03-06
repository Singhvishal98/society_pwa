<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Complaint Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $complaint->subject }}</h3>
                        <p class="text-sm text-gray-500 mt-1">Submitted on {{ $complaint->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        @if($complaint->status == 'Resolved')
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">Resolved</span>
                        @elseif($complaint->status == 'In Progress')
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">In Progress</span>
                        @else
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">Open</span>
                        @endif
                    </div>
                </div>

                <div class="border-t border-gray-200 py-6">
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Description</h4>
                    <div class="bg-gray-50 rounded p-4 text-gray-800 whitespace-pre-wrap">{{ $complaint->description }}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('member.complaints.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                        &larr; Back to Complaints
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</x-app-layout>
