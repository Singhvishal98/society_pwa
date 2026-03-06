<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Bill;
use App\Models\BillItem;
use Carbon\Carbon;

class ApplyLatePaymentPenalties extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'bills:apply-penalties';

    /**
     * The console command description.
     */
    protected $description = 'Applies a late payment penalty to all Unpaid bills past their due date.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting penalty scan...');

        // Find all unpaid bills where due_date has securely passed
        $overdueBills = Bill::where('status', 'Unpaid')
            ->where('due_date', '<', Carbon::today())
            ->get();

        $count = 0;

        foreach ($overdueBills as $bill) {
            // Check if this bill ALREADY has a penalty applied this cycle to prevent stacking
            $hasPenalty = $bill->items()->where('description', 'Late Payment Penalty')->exists();

            if (!$hasPenalty) {
                // Fixed Penalty amount
                $penaltyAmount = 100.00;

                // Create the penalty item
                $bill->items()->create([
                    'description' => 'Late Payment Penalty',
                    'amount' => $penaltyAmount,
                ]);

                // Update the single bill's total
                $bill->increment('total_amount', $penaltyAmount);
                $count++;
            }
        }

        $this->info("Successfully applied late penalties to {$count} bills.");
    }
}
