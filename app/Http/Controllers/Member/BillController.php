<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill; // Added this use statement

class BillController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $flats = $user->flats()->pluck('id');
        
        $bills = Bill::whereIn('flat_id', $flats)
                    ->with('flat.wing')
                    ->latest()
                    ->paginate(15);
                    
        return view('member.bills.index', compact('bills'));
    }

    public function show(Request $request, Bill $bill)
    {
        // Add rudimentary authorization check to ensure bill belongs to the member
        if ($bill->flat->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $bill->load(['flat.wing.society', 'billItems', 'payments']);
        return view('member.bills.show', compact('bill'));
    }
}
