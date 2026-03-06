<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Community Polls') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <p class="font-medium">{{ session('error') }}</p>
            </div>
            @endif
            
            @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
            @endif

            <div class="mb-8 text-center space-y-2">
                <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Have Your Say</h3>
                <p class="text-gray-500">Participate in active community decisions by casting your vote securely and anonymously.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($polls as $poll)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        
                        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                            <div class="flex justify-between items-start mb-3">
                                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 uppercase tracking-wider rounded-full flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 00-1.668-1.973z" clip-rule="evenodd"></path></svg>
                                    Active Poll
                                </span>
                                <span class="text-xs text-gray-400 font-medium">Added {{ $poll->created_at->diffForHumans() }}</span>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 leading-snug">{{ $poll->question }}</h4>
                        </div>
                        
                        <div class="p-6">
                            @php
                                $hasVoted = $poll->hasUserVoted(Auth::id());
                                $totalVotes = $poll->options->sum(function($option) { return $option->votes->count(); });
                            @endphp

                            @if($hasVoted)
                                <div class="mb-4 text-center p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                                    <div class="flex items-center justify-center text-emerald-600 mb-1">
                                        <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        <span class="font-bold">Vote Recorded</span>
                                    </div>
                                    <p class="text-xs text-emerald-700">Thank you for participating! Results so far:</p>
                                </div>

                                <div class="space-y-4">
                                    @foreach($poll->options as $option)
                                        @php
                                            $optionVotes = $option->votes->count();
                                            $percentage = $totalVotes > 0 ? round(($optionVotes / $totalVotes) * 100) : 0;
                                        @endphp
                                        <div class="relative">
                                            <div class="flex justify-between items-end mb-1 z-10 relative px-2">
                                                <span class="text-sm font-semibold text-gray-800">{{ $option->option_text }}</span>
                                                <span class="text-xs font-bold text-gray-500">{{ $percentage }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-100 rounded-lg h-10 overflow-hidden relative">
                                                <div class="bg-indigo-100 h-10 transition-all duration-1000 ease-out absolute left-0 top-0" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 text-right text-xs text-gray-400 font-medium">Total society votes: {{ $totalVotes }}</div>
                                
                            @else
                                <form action="{{ route('member.polls.vote', $poll) }}" method="POST">
                                    @csrf
                                    <div class="space-y-3 mb-5">
                                        @foreach($poll->options as $option)
                                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500 transition-colors group">
                                                <input type="radio" name="poll_option_id" value="{{ $option->id }}" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" required>
                                                <span class="ml-3 block text-sm font-medium text-gray-900 group-hover:text-indigo-800 transition-colors">
                                                    {{ $option->option_text }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                    
                                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:-translate-y-0.5">
                                        Cast My Vote Securely
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white border-2 border-dashed border-gray-200 rounded-2xl p-16 text-center shadow-sm">
                            <div class="mx-auto w-20 h-20 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mb-5">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">No Polls Active</h3>
                            <p class="text-gray-500 max-w-sm mx-auto">There are currently no active community polls requiring your input right now. Check back later!</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($polls->hasPages())
                <div class="mt-8">
                    {{ $polls->links() }}
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
