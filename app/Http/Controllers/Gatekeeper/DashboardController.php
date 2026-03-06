<?php

namespace App\Http\Controllers\Gatekeeper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        
        $totalVisitorsToday = \App\Models\Visitor::where('created_at', '>=', $today)->count();
        $pendingApprovals = \App\Models\Visitor::where('status', 'pending')->count();
        $currentlyInside = \App\Models\Visitor::where('status', 'approved')->whereNull('out_time')->count();

        return view('gatekeeper.dashboard', compact('totalVisitorsToday', 'pendingApprovals', 'currentlyInside'));
    }
}
