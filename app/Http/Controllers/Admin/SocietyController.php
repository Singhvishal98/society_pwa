<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocietyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $societies = \App\Models\Society::latest()->paginate(10);
        return view('admin.societies.index', compact('societies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.societies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'registration_number' => 'nullable|string|max:255',
        ]);

        \App\Models\Society::create($validated);

        return redirect()->route('admin.societies.index')->with('success', 'Society created successfully.');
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
    public function edit(\App\Models\Society $society)
    {
        return view('admin.societies.edit', compact('society'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Society $society)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'registration_number' => 'nullable|string|max:255',
        ]);

        $society->update($validated);

        return redirect()->route('admin.societies.index')->with('success', 'Society updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Society $society)
    {
        $society->delete();
        return redirect()->route('admin.societies.index')->with('success', 'Society deleted successfully.');
    }
}
