<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Flat;
use App\Models\Bill;
use App\Models\BillItem;
use Carbon\Carbon;

class GenerateMonthlyMaintenanceBills extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'bills:generate-monthly';

    /**
     * The console command description.
     */
    protected $description = 'Automatically iterates over all active flats and generates standard monthly maintenance bills.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Running Monthly Maintenance Bill Generation...");
        
        $flats = Flat::has('user')->with('user')->get();
        $billMonth = Carbon::now()->format('F Y');
        $dueDate = Carbon::now()->addDays(15);
        $count = 0;

        foreach ($flats as $flat) {
            // Check if bill for this month already exists to prevent duplicates
            $existingBill = Bill::where('flat_id', $flat->id)
                ->where('billing_month', $billMonth)
                ->exists();

            if (!$existingBill) {
                // Assuming standard 1500 maintenance fee for now. Can be dynamic later.
                $baseFee = 1500.00;

                $bill = Bill::create([
                    'flat_id' => $flat->id,
                    'billing_month' => $billMonth,
                    'due_date' => $dueDate,
                    'total_amount' => $baseFee,
                    'status' => 'Unpaid'
                ]);

                // Attach line item
                BillItem::create([
                    'bill_id' => $bill->id,
                    'item_name' => "Standard Maintenance - {$billMonth}",
                    'amount' => $baseFee
                ]);

                $count++;
            }
        }

        $this->info("Generated {$count} maintenance bills for {$billMonth}.");
    }
}
