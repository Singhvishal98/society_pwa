<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Payment;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function initiate(Request $request, Bill $bill)
    {
        // Check authorization
        if ($bill->flat->user_id !== $request->user()->id || $bill->status == 'Paid') {
            abort(403, 'Unauthorized action or bill already paid.');
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        // Amount must be in paise (multiply by 100)
        $amountInPaise = (int) ($bill->total_amount * 100);

        try {
            $order = $api->order->create([
                'receipt'         => 'bill_' . $bill->id,
                'amount'          => $amountInPaise,
                'currency'        => 'INR',
                'payment_capture' => 1 // auto capture
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount'   => $amountInPaise,
                'key'      => env('RAZORPAY_KEY'),
                'name'     => env('APP_NAME'),
                'description' => 'Maintenance Bill #'.$bill->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to create payment order. Please try again later.'], 500);
        }
    }

    public function callback(Request $request, Bill $bill)
    {
        $payload = $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $attributes = [
                'razorpay_order_id' => $payload['razorpay_order_id'],
                'razorpay_payment_id' => $payload['razorpay_payment_id'],
                'razorpay_signature' => $payload['razorpay_signature']
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Payment is successful, record it in database
            Payment::create([
                'bill_id' => $bill->id,
                'user_id' => $request->user()->id,
                'transaction_id' => $payload['razorpay_payment_id'],
                'amount' => $bill->total_amount,
                'payment_method' => 'Razorpay Gateway',
                'status' => 'Completed',
            ]);

            // Update bill status
            $bill->update([
                'status' => 'Paid'
            ]);

            return redirect()->route('member.bills.show', $bill)->with('success', 'Payment successful. Thank you for paying your maintenance bill!');
        } catch (\Exception $e) {
            Log::error('Razorpay signature verification failed: ' . $e->getMessage());
            return redirect()->route('member.bills.show', $bill)->with('error', 'Payment verification failed. If money was deducted, please contact the admin.');
        }
    }
}
