<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Society;

class PollController extends Controller
{
    /**
     * Admin: Display a listing of polls.
     */
    public function index()
    {
        $polls = Poll::with(['society', 'options'])->latest()->paginate(10);
        return view('admin.polls.index', compact('polls'));
    }

    /**
     * Admin: Show the form for creating a new poll.
     */
    public function create()
    {
        $societies = Society::all();
        return view('admin.polls.create', compact('societies'));
    }

    /**
     * Admin: Store a newly created poll and its options.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'society_id' => 'required|exists:societies,id',
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|distinct|max:255',
            'is_active' => 'boolean',
        ]);

        $poll = Poll::create([
            'society_id' => $validated['society_id'],
            'question' => $validated['question'],
            'is_active' => $request->has('is_active'),
        ]);

        foreach ($validated['options'] as $optionText) {
            $poll->options()->create(['option_text' => $optionText]);
        }

        return redirect()->route('admin.polls.index')->with('success', 'Poll broadcasted successfully.');
    }

    /**
     * Admin: Remove the specified poll.
     */
    public function destroy(Poll $poll)
    {
        $poll->delete();
        return redirect()->route('admin.polls.index')->with('success', 'Poll deleted successfully.');
    }

    /**
     * Admin/Member: Toggle poll activation status (Bonus helper).
     */
    public function update(Request $request, Poll $poll)
    {
        // Simple toggle for admins
        if ($request->user('web')->role === 'admin') {
            $poll->update(['is_active' => !$poll->is_active]);
            return back()->with('success', 'Poll status toggled.');
        }
        abort(403);
    }

    /**
     * Member: Display active polls for their society.
     */
    public function memberIndex(Request $request)
    {
        $user = $request->user();
        $flats = $user->flats()->with('wing.society')->get();
        
        if ($flats->isEmpty()) {
            return redirect()->route('member.dashboard')->with('error', 'No society linked to your account.');
        }

        $societyId = $flats->first()->wing->society_id;
        
        $polls = Poll::with('options.votes')
            ->where('society_id', $societyId)
            ->where('is_active', true)
            ->latest()
            ->paginate(10);

        return view('member.polls.index', compact('polls'));
    }

    /**
     * Member: Cast a vote on a specific poll.
     */
    public function castVote(Request $request, Poll $poll)
    {
        $validated = $request->validate([
            'poll_option_id' => 'required|exists:poll_options,id',
        ]);

        $user = $request->user();
        
        // Verify user hasn't voted
        if ($poll->hasUserVoted($user->id)) {
            return back()->with('error', 'You have already voted on this poll.');
        }

        // Verify the option belongs to this exact poll
        $option = PollOption::findOrFail($validated['poll_option_id']);
        if ($option->poll_id !== $poll->id) {
            abort(403);
        }

        PollVote::create([
            'poll_id' => $poll->id,
            'poll_option_id' => $option->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Your vote has been cast anonymously.');
    }
}
