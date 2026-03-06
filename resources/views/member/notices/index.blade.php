<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notice Board') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p>{{ session('error') }}</p>
            </div>
            @endif

            <div class="mb-8 text-center space-y-2">
                <h3 class="text-3xl font-extrabold text-gray-900">Virtual Notice Board</h3>
                <p class="text-gray-500">Stay up to date with the latest society announcements, events, and circulars.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($notices as $notice)
                    <a href="{{ route('member.notices.show', $notice) }}" class="block hover:no-underline transform transition duration-300 hover:-translate-y-1">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden h-full flex flex-col hover:shadow-lg relative">
                            
                            <!-- Highlight ribbon for new content (Within 7 days) -->
                            @if($notice->created_at->diffInDays(now()) < 7)
                                <div class="absolute top-0 right-0 -mt-2 -mr-2 bg-indigo-600 text-white text-xs font-bold px-3 py-1 pb-2 pt-3 shadow-sm transform translate-x-2 translate-y-2 rotate-45 z-10 w-24 text-center">
                                    NEW
                                </div>
                            @endif

                            <div class="p-6 flex-grow flex flex-col">
                                <div class="flex items-center space-x-2 mb-3 text-sm text-gray-500">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="font-medium text-indigo-700">{{ $notice->created_at->format('M d, Y') }}</span>
                                </div>
                                
                                <h4 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 leading-snug">{{ $notice->title }}</h4>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3 overflow-hidden flex-grow">
                                    {{ Str::limit($notice->content, 120) }}
                                </p>

                                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <div class="text-sm font-medium text-indigo-600 flex items-center group-hover:text-indigo-800">
                                        Read full notice <span aria-hidden="true" class="ml-1">&rarr;</span>
                                    </div>
                                    @if($notice->attachment_path)
                                        <div class="flex items-center text-gray-400" title="Contains Attachment">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl p-16 text-center shadow-sm">
                            <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-4">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Board is Empty</h3>
                            <p class="text-gray-500 max-w-sm mx-auto text-sm">There are currently no active notices or circulars published by the society administration.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($notices->hasPages())
                <div class="mt-8">
                    {{ $notices->links() }}
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
