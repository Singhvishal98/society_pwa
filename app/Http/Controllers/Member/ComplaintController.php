<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $complaints = \App\Models\Complaint::where('user_id', $request->user()->id)
                        ->latest()
                        ->paginate(10);
        return view('member.complaints.index', compact('complaints'));
    }

    public function create()
    {
        return view('member.complaints.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        \App\Models\Complaint::create([
            'user_id' => $request->user()->id,
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'Open',
        ]);

        return redirect()->route('member.complaints.index')->with('success', 'Complaint submitted successfully.');
    }

    public function show(Request $request, \App\Models\Complaint $complaint)
    {
        if ($complaint->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('member.complaints.show', compact('complaint'));
    }

    public function edit(string $id)
    {
        // View only or withdraw logic could go here
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
