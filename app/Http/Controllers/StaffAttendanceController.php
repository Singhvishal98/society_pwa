<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;

class StaffAttendanceController extends Controller
{
    /**
     * Admin: Display attendance history for a specific staff member.
     */
    public function index(Staff $staff)
    {
        $attendances = $staff->attendances()->orderBy('date', 'desc')->paginate(30);
        return view('admin.staff.attendance', compact('staff', 'attendances'));
    }
}
