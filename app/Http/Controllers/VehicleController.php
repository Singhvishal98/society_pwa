<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Vehicle;
use App\Models\Flat;

class VehicleController extends Controller
{
    /**
     * Admin: View all vehicles
     */
    public function adminIndex(Request $request)
    {
        $query = Vehicle::with(['user', 'flat.wing.society'])->latest();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('registration_number', 'like', "%{$search}%")
                  ->orWhere('sticker_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $vehicles = $query->paginate(15);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    /**
     * Member: View their own vehicles
     */
    public function index(Request $request)
    {
        $vehicles = Vehicle::where('user_id', $request->user()->id)->with('flat.wing')->get();
        return view('member.vehicles.index', compact('vehicles'));
    }

    /**
     * Member: Show the form for creating a new vehicle.
     */
    public function create(Request $request)
    {
        $flats = $request->user()->flats()->with('wing.society')->get();
        return view('member.vehicles.create', compact('flats'));
    }

    /**
     * Member: Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'flat_id' => 'required|exists:flat_user,flat_id,user_id,' . $request->user()->id,
            'type' => 'required|in:2-Wheeler,4-Wheeler',
            'registration_number' => 'required|string|unique:vehicles,registration_number|max:50',
            'sticker_number' => 'nullable|string|unique:vehicles,sticker_number|max:50',
        ]);

        $validated['user_id'] = $request->user()->id;
        
        // Ensure they actually own/rent the flat they are registering to
        $ownsFlat = $request->user()->flats()->where('flats.id', $validated['flat_id'])->exists();
        if (!$ownsFlat) {
            abort(403, 'Unauthorized flat selection.');
        }

        Vehicle::create($validated);

        return redirect()->route('member.vehicles.index')->with('success', 'Vehicle registered successfully.');
    }

    /**
     * Member: Show the form for editing the specified vehicle.
     */
    public function edit(Request $request, Vehicle $vehicle)
    {
        if ($vehicle->user_id !== $request->user()->id) abort(403);
        
        $flats = $request->user()->flats()->with('wing.society')->get();
        return view('member.vehicles.edit', compact('vehicle', 'flats'));
    }

    /**
     * Member: Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        if ($vehicle->user_id !== $request->user()->id) abort(403);

        $validated = $request->validate([
            'flat_id' => 'required|exists:flat_user,flat_id,user_id,' . $request->user()->id,
            'type' => 'required|in:2-Wheeler,4-Wheeler',
            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number,' . $vehicle->id,
            'sticker_number' => 'nullable|string|max:50|unique:vehicles,sticker_number,' . $vehicle->id,
        ]);

        $vehicle->update($validated);

        return redirect()->route('member.vehicles.index')->with('success', 'Vehicle details updated successfully.');
    }

    /**
     * Member: Remove the specified vehicle from storage.
     */
    public function destroy(Request $request, Vehicle $vehicle)
    {
        if ($vehicle->user_id !== $request->user()->id) abort(403);
        
        $vehicle->delete();
        return redirect()->route('member.vehicles.index')->with('success', 'Vehicle removed successfully.');
    }
}
