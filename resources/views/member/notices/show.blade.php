<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notice Details') }}
            </h2>
            <a href="{{ route('member.notices.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Back to Board
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm overflow-hidden sm:rounded-2xl border border-gray-100">
                
                <!-- Notice Header -->
                <div class="px-6 py-8 md:px-10 border-b border-gray-100 bg-gray-50/50">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-4 font-medium uppercase tracking-wider">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Published: {{ $notice->created_at->format('F d, Y \a\t h:i A') }}</span>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-2">
                        {{ $notice->title }}
                    </h1>
                    
                    <div class="mt-4 flex items-center text-sm text-gray-600 bg-white inline-flex px-3 py-1 rounded-full border border-gray-200">
                        <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Issued by: <span class="font-semibold text-gray-900 ml-1">{{ $notice->society->name }} Administration</span>
                    </div>
                </div>

                <!-- Notice Content -->
                <div class="px-6 py-8 md:px-10 md:py-12 bg-white">
                    <div class="prose prose-indigo max-w-none text-gray-700 text-lg leading-relaxed whitespace-pre-line">
                        {{ $notice->content }}
                    </div>
                </div>

                <!-- Attachments Section -->
                @if($notice->attachment_path)
                    <div class="px-6 py-6 md:px-10 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 h-10 w-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Attached Document</h4>
                                <p class="text-xs text-gray-500">Click to view or download the attached file.</p>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $notice->attachment_path) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            <svg class="mr-2 -ml-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            View File
                        </a>
                    </div>
                @endif
                
            </div>
            
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-400">This is an official communication from {{ $notice->society->name }}.</p>
            </div>
        </div>
    </div>
</x-app-layout>
