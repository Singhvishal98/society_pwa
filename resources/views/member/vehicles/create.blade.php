<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Vehicle') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('member.vehicles.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Flat Selection -->
                        <div>
                            <label for="flat_id" class="block text-sm font-medium text-gray-700">Link to Flat / Property</label>
                            <select id="flat_id" name="flat_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" required>
                                <option value="">-- Choose your flat --</option>
                                @foreach($flats as $flat)
                                    <option value="{{ $flat->id }}" {{ old('flat_id') == $flat->id ? 'selected' : '' }}>
                                        {{ $flat->wing->society->name }} - {{ $flat->wing->name }} / {{ $flat->flat_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('flat_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Vehicle Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vehicle Type</label>
                            <div class="flex items-center space-x-6">
                                <label class="flex items-center">
                                    <input type="radio" name="type" value="2-Wheeler" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('type', '2-Wheeler') === '2-Wheeler' ? 'checked' : '' }} required>
                                    <span class="ml-2 text-sm text-gray-900 group flex items-center">
                                        <svg class="w-5 h-5 mr-1 text-gray-400 group-hover:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                                        2-Wheeler
                                    </span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="type" value="4-Wheeler" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('type') === '4-Wheeler' ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-900 group flex items-center">
                                        <svg class="w-5 h-5 mr-1 text-gray-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16a2 2 0 012-2h4a2 2 0 012 2v2a2 2 0 01-2 2H10a2 2 0 01-2-2v-2z"></path><path d="M16 11l-2-6H10L8 11h8z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 16c0 1.105-.895 2-2 2s-2-.895-2-2m-10 0c0 1.105-.895 2-2 2s-2-.895-2-2m14 0h-2V9a2 2 0 00-2-2h-8H5V16H3"></path></svg>
                                        4-Wheeler
                                    </span>
                                </label>
                            </div>
                            @error('type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Registration Number -->
                        <div>
                            <label for="registration_number" class="block text-sm font-medium text-gray-700">License Plate / Registration No.</label>
                            <input type="text" name="registration_number" id="registration_number" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 font-mono uppercase" placeholder="MH-12-AB-1234" value="{{ old('registration_number') }}" required>
                            <p class="mt-1 text-xs text-gray-500">Enter exactly as it appears on the number plate.</p>
                            @error('registration_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sticker Number -->
                        <div>
                            <label for="sticker_number" class="block text-sm font-medium text-gray-700">Parking Sticker No. (Optional)</label>
                            <input type="text" name="sticker_number" id="sticker_number" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 font-mono uppercase" placeholder="A101" value="{{ old('sticker_number') }}">
                            <p class="mt-1 text-xs text-gray-500">If your society issued a parking sticker, enter its ID here.</p>
                            @error('sticker_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t border-gray-100 flex justify-end gap-3">
                            <a href="{{ route('member.vehicles.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Register Vehicle
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
