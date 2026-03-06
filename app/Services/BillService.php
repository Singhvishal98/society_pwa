<?php

namespace App\Services;

use App\Models\Flat;
use App\Models\Bill;
use App\Models\BillItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillService 
{
    /**
     * Generate monthly maintenance bills for all flats.
     */
    public function generateMonthlyBills($billingMonth, $dueDate, array $defaultItems, array $flatSpecificItems = [])
    {
        $billingMonth = Carbon::parse($billingMonth)->startOfMonth();
        $dueDate = Carbon::parse($dueDate);
        
        $flats = Flat::all();
        $generatedCount = 0;

        DB::transaction(function () use ($flats, $billingMonth, $dueDate, $defaultItems, $flatSpecificItems, &$generatedCount) {
            foreach ($flats as $flat) {
                // Check if bill already exists for this flat and month
                $existingBill = Bill::where('flat_id', $flat->id)
                    ->where('billing_month', clone $billingMonth)
                    ->first();

                if (!$existingBill) {
                    $totalAmount = 0;
                    $docPath = isset($flatSpecificItems[$flat->id]['document_path']) ? $flatSpecificItems[$flat->id]['document_path'] : null;
                    
                    $bill = Bill::create([
                        'flat_id' => $flat->id,
                        'billing_month' => $billingMonth,
                        'due_date' => $dueDate,
                        'status' => 'Unpaid',
                        'total_amount' => 0,
                        'late_fee_applied' => false,
                        'document_path' => $docPath,
                    ]);

                    foreach ($defaultItems as $item) {
                        if (isset($item['amount']) && $item['amount'] > 0) {
                            BillItem::create([
                                'bill_id' => $bill->id,
                                'item_name' => $item['name'],
                                'amount' => $item['amount']
                            ]);
                            $totalAmount += $item['amount'];
                        }
                    }

                    if (isset($flatSpecificItems[$flat->id]['charges'])) {
                        foreach ($flatSpecificItems[$flat->id]['charges'] as $specificItemName => $specificAmount) {
                            if ($specificAmount > 0) {
                                BillItem::create([
                                    'bill_id' => $bill->id,
                                    'item_name' => $specificItemName,
                                    'amount' => $specificAmount
                                ]);
                                $totalAmount += $specificAmount;
                            }
                        }
                    }

                    $bill->update(['total_amount' => $totalAmount]);
                    $generatedCount++;
                }
            }
        });

        return $generatedCount;
    }

    /**
     * Apply 2% late fee for unpaid past due bills.
     */
    public function applyLateFees()
    {
        $pastDueBills = Bill::where('status', 'Unpaid')
            ->where('late_fee_applied', false)
            ->where('due_date', '<', Carbon::now()->toDateString())
            ->get();

        $count = 0;
        
        DB::transaction(function () use ($pastDueBills, &$count) {
            foreach ($pastDueBills as $bill) {
                $lateFee = round($bill->total_amount * 0.02, 2); // 2% late fee

                if ($lateFee > 0) {
                    BillItem::create([
                        'bill_id' => $bill->id,
                        'item_name' => 'Late Fee (2%)',
                        'amount' => $lateFee
                    ]);

                    $bill->update([
                        'total_amount' => $bill->total_amount + $lateFee,
                        'late_fee_applied' => true
                    ]);
                    $count++;
                }
            }
        });

        return $count;
    }
}
