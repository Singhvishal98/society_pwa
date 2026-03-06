<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function index()
    {
        // For simplicity, we assume one society or the active one
        $society = auth()->user()->flats()->first()?->wing?->society ?? \App\Models\Society::first();

        // Get all meetings ordered by date
        $meetings = Meeting::where('society_id', $society->id)
            ->orderBy('meeting_date', 'desc')
            ->paginate(15);

        return view('admin.meetings.index', compact('meetings', 'society'));
    }

    public function create()
    {
        $society = auth()->user()->flats()->first()?->wing?->society ?? \App\Models\Society::first();
        return view('admin.meetings.create', compact('society'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'society_id' => 'required|exists:societies,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meeting_date' => 'required|date',
            'meeting_link' => 'nullable|url',
        ]);

        Meeting::create($request->all());

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting created successfully.');
    }

    public function edit(Meeting $meeting)
    {
        return view('admin.meetings.edit', compact('meeting'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meeting_date' => 'required|date',
            'meeting_link' => 'nullable|url',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $meeting->update($request->all());

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting updated successfully.');
    }

    public function destroy(Meeting $meeting)
    {
        $meeting->delete();
        return redirect()->route('admin.meetings.index')->with('success', 'Meeting deleted successfully.');
    }
}
