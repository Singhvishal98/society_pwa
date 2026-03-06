<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Raise a Complaint') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                
                <form method="POST" action="{{ route('member.complaints.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="subject" class="block font-medium text-sm text-gray-700">Subject <span class="text-red-500">*</span></label>
                        <input id="subject" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="subject" value="{{ old('subject') }}" required autofocus />
                        @error('subject')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block font-medium text-sm text-gray-700">Description <span class="text-red-500">*</span></label>
                        <textarea id="description" name="description" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">Please provide detailed information about your issue or request.</p>
                    </div>

                    <div class="flex items-center justify-end">
                        <a class="underline text-sm text-gray-600 hover:text-gray-900 mr-4" href="{{ route('member.complaints.index') }}">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Submit Complaint
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
</x-app-layout>
