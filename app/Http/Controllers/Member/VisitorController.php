<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Visitor;

class VisitorController extends Controller
{
    public function updateStatus(Request $request, Visitor $visitor)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $userFlatIds = $request->user()->flats()->pluck('flats.id')->toArray();

        if (!in_array($visitor->flat_id, $userFlatIds)) {
            abort(403, 'Unauthorized access.');
        }

        $visitor->update([
            'status' => $validated['status'],
        ]);

        $message = $validated['status'] === 'approved' ? 'Visitor entry approved!' : 'Visitor entry denied.';

        return back()->with('success', $message);
    }
}
