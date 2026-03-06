<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController
{
    public function index(Request $request)
    {
        $user = $request->user();
        $flats = $user->flats()->with('wing.society')->get();
        
        $flatIds = $flats->pluck('id');
        
        $currentBills = \App\Models\Bill::whereIn('flat_id', $flatIds)
                            ->where('status', '!=', 'Paid')
                            ->get();
                            
        $totalOutstanding = $currentBills->sum('total_amount');
        
        $recentPayments = \App\Models\Payment::where('user_id', $user->id)
                            ->latest()
                            ->take(5)
                            ->get();

        $upcomingMeetings = collect();
        if ($flats->isNotEmpty()) {
            $societyId = $flats->first()->wing->society_id;
            $upcomingMeetings = \App\Models\Meeting::where('society_id', $societyId)
                ->where('status', 'scheduled')
                ->where('meeting_date', '>=', now())
                ->orderBy('meeting_date', 'asc')
                ->take(3)
                ->get();
        }

        $pendingVisitors = \App\Models\Visitor::whereIn('flat_id', $flatIds)
                                            ->where('status', 'pending')
                                            ->get();

        return view('member.dashboard', compact('flats', 'currentBills', 'totalOutstanding', 'recentPayments', 'upcomingMeetings', 'pendingVisitors'));
    }
}
