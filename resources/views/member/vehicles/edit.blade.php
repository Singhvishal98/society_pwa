<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Vehicle Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('member.vehicles.update', $vehicle) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Flat Selection -->
                        <div>
                            <label for="flat_id" class="block text-sm font-medium text-gray-700">Link to Flat / Property</label>
                            <select id="flat_id" name="flat_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" required>
                                @foreach($flats as $flat)
                                    <option value="{{ $flat->id }}" {{ old('flat_id', $vehicle->flat_id) == $flat->id ? 'selected' : '' }}>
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
                                    <input type="radio" name="type" value="2-Wheeler" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('type', $vehicle->type) === '2-Wheeler' ? 'checked' : '' }} required>
                                    <span class="ml-2 text-sm text-gray-900">2-Wheeler</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="type" value="4-Wheeler" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ old('type', $vehicle->type) === '4-Wheeler' ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-900">4-Wheeler</span>
                                </label>
                            </div>
                            @error('type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Registration Number -->
                        <div>
                            <label for="registration_number" class="block text-sm font-medium text-gray-700">License Plate / Registration No.</label>
                            <input type="text" name="registration_number" id="registration_number" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 font-mono uppercase" value="{{ old('registration_number', $vehicle->registration_number) }}" required>
                            @error('registration_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sticker Number -->
                        <div>
                            <label for="sticker_number" class="block text-sm font-medium text-gray-700">Parking Sticker No. (Optional)</label>
                            <input type="text" name="sticker_number" id="sticker_number" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 font-mono uppercase" value="{{ old('sticker_number', $vehicle->sticker_number) }}">
                            @error('sticker_number')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-5 border-t border-gray-100 flex justify-between items-center">
                            <!-- Helper link to trigger delete from form via JS if needed, but simple cancel is better here -->
                            <a href="{{ route('member.vehicles.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700">Cancel</a>
                            
                            <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Save Changes
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
