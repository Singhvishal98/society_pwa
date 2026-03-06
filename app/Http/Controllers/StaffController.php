<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Society;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of the society staff.
     */
    public function index()
    {
        $staffs = Staff::with('society')->latest()->paginate(10);
        return view('admin.staff.index', compact('staffs'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $societies = Society::all();
        return view('admin.staff.create', compact('societies'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        Staff::create($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member added successfully.');
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(Staff $staff)
    {
        $societies = Society::all();
        return view('admin.staff.edit', compact('staff', 'societies'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        $staff->update($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member removed securely.');
    }
}
