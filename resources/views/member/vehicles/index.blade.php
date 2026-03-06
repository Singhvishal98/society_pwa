<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Vehicles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
            @endif

            <!-- Vehicle Summary/Header Card -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-100 mb-6 flex justify-between items-center p-6">
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Registered Vehicles</h3>
                    <p class="text-sm text-gray-500 mt-1">Manage your cars & bikes for security clearance.</p>
                </div>
                <a href="{{ route('member.vehicles.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-indigo-700 shadow-sm transition-colors">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add Vehicle
                </a>
            </div>

            <!-- Vehicles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($vehicles as $vehicle)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="h-3 w-full {{ $vehicle->type === '4-Wheeler' ? 'bg-indigo-500' : 'bg-emerald-500' }}"></div>
                        
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-gray-100 px-3 py-1 rounded text-2xl font-black text-gray-800 tracking-widest border border-gray-200 uppercase font-mono">
                                    {{ $vehicle->registration_number }}
                                </div>
                                
                                @if($vehicle->type === '4-Wheeler')
                                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-full">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16a2 2 0 012-2h4a2 2 0 012 2v2a2 2 0 01-2 2H10a2 2 0 01-2-2v-2z"></path><path d="M16 11l-2-6H10L8 11h8z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 16c0 1.105-.895 2-2 2s-2-.895-2-2m-10 0c0 1.105-.895 2-2 2s-2-.895-2-2m14 0h-2V9a2 2 0 00-2-2h-8H5V16H3"></path></svg>
                                    </div>
                                @else
                                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-full">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 w-24">Type:</span>
                                    <span class="font-semibold text-gray-900">{{ $vehicle->type }}</span>
                                </div>
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 w-24">Sticker ID:</span>
                                    @if($vehicle->sticker_number)
                                        <span class="font-mono bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded text-xs border border-yellow-200">{{ $vehicle->sticker_number }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Not Assigned</span>
                                    @endif
                                </div>
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-500 w-24">Linked Flat:</span>
                                    <span class="font-semibold text-gray-900 border-b border-gray-200 pb-0.5">
                                        {{ $vehicle->flat->wing->name }} - {{ $vehicle->flat->flat_number }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex gap-2 pt-4 border-t border-gray-100">
                                <a href="{{ route('member.vehicles.edit', $vehicle) }}" class="flex-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 rounded text-center text-sm transition-colors">
                                    Edit Details
                                </a>
                                <form action="{{ route('member.vehicles.destroy', $vehicle) }}" method="POST" class="flex-1" onsubmit="return confirm('Remove this vehicle from your account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 font-medium py-2 rounded text-center text-sm transition-colors border border-red-100">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">No Vehicles Registered</h3>
                            <p class="text-gray-500 mb-4 text-sm">You haven't added any vehicles for parking clearance yet.</p>
                            <a href="{{ route('member.vehicles.create') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-500 font-medium">
                                Register your first vehicle <span aria-hidden="true"> &rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>
</x-app-layout>
