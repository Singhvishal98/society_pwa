<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Facility;

class FacilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facilities = Facility::with('society')->latest()->paginate(10);
        return view('admin.facilities.index', compact('facilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $societies = \App\Models\Society::all();
        return view('admin.facilities.create', compact('societies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'is_paid' => 'boolean',
            'fee_amount' => 'required_if:is_paid,1|numeric|min:0',
        ]);

        $validated['is_paid'] = $request->has('is_paid');

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Facility created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facility $facility)
    {
        $societies = \App\Models\Society::all();
        return view('admin.facilities.edit', compact('facility', 'societies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'is_paid' => 'boolean',
            'fee_amount' => 'required_if:is_paid,1|numeric|min:0',
        ]);

        $validated['is_paid'] = $request->has('is_paid');
        $validated['fee_amount'] = $validated['is_paid'] ? $validated['fee_amount'] : 0;

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Facility updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facility $facility)
    {
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('success', 'Facility deleted successfully.');
    }

    /**
     * MEMBER ROUTES
     */
    public function memberIndex(Request $request)
    {
        // Get the society ID of the current member's first flat
        $user = $request->user();
        $flats = $user->flats()->with('wing.society')->get();
        
        if ($flats->isEmpty()) {
            return redirect()->route('member.dashboard')->with('error', 'No society linked to your account.');
        }

        $societyId = $flats->first()->wing->society_id;
        $facilities = Facility::where('society_id', $societyId)->get();

        return view('member.facilities.index', compact('facilities'));
    }
}
