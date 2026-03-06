<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Notice;
use App\Models\Society;
use Illuminate\Support\Facades\Storage;

class NoticeController extends Controller
{
    /**
     * Admin: Display a listing of the notices.
     */
    public function index()
    {
        $notices = Notice::with('society')->latest()->paginate(10);
        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Admin: Show the form for creating a new notice.
     */
    public function create()
    {
        $societies = Society::all();
        return view('admin.notices.create', compact('societies'));
    }

    /**
     * Admin: Store a newly created notice in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB limit
            'expiry_date' => 'nullable|date|after_or_equal:today',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('notices', 'public');
            $validated['attachment_path'] = $path;
        }

        Notice::create($validated);

        return redirect()->route('admin.notices.index')->with('success', 'Notice broadcasted successfully.');
    }

    /**
     * Admin: Show the form for editing the specified notice.
     */
    public function edit(Notice $notice)
    {
        $societies = Society::all();
        return view('admin.notices.edit', compact('notice', 'societies'));
    }

    /**
     * Admin: Update the specified notice.
     */
    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'expiry_date' => 'nullable|date|after_or_equal:today',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('attachment')) {
            // Delete old attachment if it exists
            if ($notice->attachment_path) {
                Storage::disk('public')->delete($notice->attachment_path);
            }
            $path = $request->file('attachment')->store('notices', 'public');
            $validated['attachment_path'] = $path;
        }

        $notice->update($validated);

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully.');
    }

    /**
     * Admin: Remove the specified notice.
     */
    public function destroy(Notice $notice)
    {
        if ($notice->attachment_path) {
            Storage::disk('public')->delete($notice->attachment_path);
        }
        $notice->delete();
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully.');
    }

    /**
     * Member: Display active notices for their society.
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
        
        $notices = Notice::where('society_id', $societyId)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>=', now());
            })
            ->latest()
            ->paginate(10);

        return view('member.notices.index', compact('notices'));
    }

    /**
     * Member: View a specific notice.
     */
    public function memberShow(Request $request, Notice $notice)
    {
        // Verify user belongs to same society
        $societyId = $request->user()->flats()->first()->wing->society_id;
        if ($notice->society_id !== $societyId || !$notice->is_active) {
            abort(403, 'Unauthorized notice access.');
        }

        return view('member.notices.show', compact('notice'));
    }
}
