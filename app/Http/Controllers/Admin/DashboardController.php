<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use App\Models\Flat;
use App\Models\Payment;
use App\Models\Bill;
use App\Models\Expense;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_flats' => Flat::count(),
            'total_collection' => Payment::where('status', 'Success')->sum('amount'),
            'pending_dues' => Bill::where('status', 'Unpaid')->sum('total_amount'),
            'active_complaints' => Complaint::whereIn('status', ['Open', 'In Progress'])->count(),
        ];

        // 6-Month Income vs Expense Data
        $months = collect();
        $incomeData = collect();
        $expenseData = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::today()->startOfMonth()->subMonths($i);
            $monthName = $date->format('M Y');
            $months->push($monthName);

            // Income (Completed Payments) for this month
            $income = Payment::where('status', 'Success')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');
            
            // Expenses for this month
            $expense = Expense::whereYear('expense_date', $date->year)
                ->whereMonth('expense_date', $date->month)
                ->sum('amount');

            $incomeData->push($income);
            $expenseData->push($expense);
        }

        $chartData = [
            'labels' => $months,
            'income' => $incomeData,
            'expenses' => $expenseData,
        ];

        return view('admin.dashboard', compact('stats', 'chartData'));
    }
}
