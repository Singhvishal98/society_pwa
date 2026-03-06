<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Expense;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Generate the overarching Society Balance Sheet.
     */
    public function balanceSheet(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', 'all');

        $paymentsQuery = Payment::where('status', 'Success')->whereYear('created_at', $year);
        $expensesQuery = Expense::whereYear('expense_date', $year);

        if ($month !== 'all') {
            $paymentsQuery->whereMonth('created_at', $month);
            $expensesQuery->whereMonth('expense_date', $month);
        }

        $totalIncome = $paymentsQuery->sum('amount');
        $totalExpense = $expensesQuery->sum('amount');
        
        $netBalance = $totalIncome - $totalExpense;

        // Breakdown Expenses by Category (using title as the category)
        $expensesByCategory = (clone $expensesQuery)
            ->selectRaw('title as category, SUM(amount) as total')
            ->groupBy('title')
            ->get();

        // For Income, we assume all comes from Maintenance collections right now.
        $incomeByCategory = [
            ['category' => 'Maintenance & Utility Bills', 'total' => $totalIncome]
        ];

        return view('admin.reports.balance_sheet', compact(
            'totalIncome', 
            'totalExpense', 
            'netBalance', 
            'expensesByCategory', 
            'incomeByCategory',
            'year',
            'month'
        ));
    }
}
