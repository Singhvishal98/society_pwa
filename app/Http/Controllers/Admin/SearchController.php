<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $members = collect();
        $complaints = collect();
        $visitors = collect();

        if ($q !== '') {
            $members = User::query()
                ->where('role', 'member')
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                })
                ->latest()
                ->limit(10)
                ->get();

            $complaints = Complaint::query()
                ->with('user')
                ->where(function ($query) use ($q) {
                    $query->where('subject', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                })
                ->latest()
                ->limit(10)
                ->get();

            $visitors = Visitor::query()
                ->with('flat.wing.society')
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('purpose', 'like', "%{$q}%")
                        ->orWhere('vehicle_no', 'like', "%{$q}%");
                })
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('admin.search.index', compact('q', 'members', 'complaints', 'visitors'));
    }
}
