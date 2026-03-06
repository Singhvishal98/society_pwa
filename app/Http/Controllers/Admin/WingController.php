<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wings = \App\Models\Wing::with('society')->latest()->paginate(10);
        return view('admin.wings.index', compact('wings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $societies = \App\Models\Society::all();
        return view('admin.wings.create', compact('societies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'name' => 'required|string|max:255',
        ]);

        \App\Models\Wing::create($validated);

        return redirect()->route('admin.wings.index')->with('success', 'Wing created successfully.');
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
    public function edit(\App\Models\Wing $wing)
    {
        $societies = \App\Models\Society::all();
        return view('admin.wings.edit', compact('wing', 'societies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Wing $wing)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'name' => 'required|string|max:255',
        ]);

        $wing->update($validated);

        return redirect()->route('admin.wings.index')->with('success', 'Wing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Wing $wing)
    {
        $wing->delete();
        return redirect()->route('admin.wings.index')->with('success', 'Wing deleted successfully.');
    }
}
