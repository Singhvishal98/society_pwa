<?php

namespace App\Http\Controllers\Gatekeeper;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $visitors = Visitor::with(['society', 'flat.wing'])->latest()->paginate(15);
        return view('gatekeeper.visitors.index', compact('visitors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // For simplicity, gatekeeper will just select the society/wing/flat
        $societies = \App\Models\Society::with('wings.flats')->get();
        return view('gatekeeper.visitors.create', compact('societies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'flat_id' => 'required|exists:flats,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'purpose' => 'required|string|max:255',
            'vehicle_no' => 'nullable|string|max:50',
        ]);

        $validated['in_time'] = now();
        $validated['status'] = 'pending'; // In real world, push notification goes here. Currently pending.

        Visitor::create($validated);

        return redirect()->route('gatekeeper.visitors.index')->with('success', 'Visitor entry created successfully. Waiting for member approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Visitor $visitor)
    {
        return view('gatekeeper.visitors.show', compact('visitor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Visitor $visitor)
    {
        $societies = \App\Models\Society::with('wings.flats')->get();
        return view('gatekeeper.visitors.edit', compact('visitor', 'societies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Visitor $visitor)
    {
        // Gatekeepers mainly update to mark "left" (checkout). 
        if ($request->has('action') && $request->action === 'checkout') {
            $visitor->update([
                'out_time' => now(),
                'status' => 'left'
            ]);
            return redirect()->route('gatekeeper.visitors.index')->with('success', 'Visitor marked as left.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'purpose' => 'required|string|max:255',
            'vehicle_no' => 'nullable|string|max:50',
        ]);

        $visitor->update($validated);
        return redirect()->route('gatekeeper.visitors.index')->with('success', 'Visitor details updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Visitor $visitor)
    {
        $visitor->delete();
        return redirect()->route('gatekeeper.visitors.index')->with('success', 'Visitor record deleted.');
    }
}
