<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flats = \App\Models\Flat::with(['wing.society', 'user'])->latest()->paginate(10);
        return view('admin.flats.index', compact('flats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wings = \App\Models\Wing::with('society')->get();
        $users = \App\Models\User::where('role', 'member')->get();
        return view('admin.flats.create', compact('wings', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wing_id' => 'required|exists:wings,id',
            'user_id' => 'nullable|exists:users,id',
            'flat_number' => 'required|string|max:255',
            'area' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        \App\Models\Flat::create($validated);

        return redirect()->route('admin.flats.index')->with('success', 'Flat created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Flat $flat)
    {
        $wings = \App\Models\Wing::with('society')->get();
        $users = \App\Models\User::where('role', 'member')->get();
        return view('admin.flats.edit', compact('flat', 'wings', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Flat $flat)
    {
        $validated = $request->validate([
            'wing_id' => 'required|exists:wings,id',
            'user_id' => 'nullable|exists:users,id',
            'flat_number' => 'required|string|max:255',
            'area' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        $flat->update($validated);

        return redirect()->route('admin.flats.index')->with('success', 'Flat updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Flat $flat)
    {
        $flat->delete();
        return redirect()->route('admin.flats.index')->with('success', 'Flat deleted successfully.');
    }
}
