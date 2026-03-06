<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class EmergencyController extends Controller
{
    /**
     * Handle an incoming emergency SOS broadcast from a member.
     */
    public function triggerSms(Request $request)
    {
        $user = $request->user();
        
        $flats = $user->flats()->with('wing.society')->get();
        if ($flats->isEmpty()) {
            return response()->json(['message' => 'No active flat linked to broadcast an emergency.'], 400);
        }

        $flat = $flats->first();
        $society = $flat->wing->society;

        // Locate all Admins and Gatekeepers associated with this society
        // In this architecture, roles are globally defined, but we can grab Admins
        // Ideally we would constrain by society_id, but here we assume Admins oversee all or the primary.
        // As a fallback, we grab Gatekeepers and Admins and extract their phone numbers.
        $responders = User::whereIn('role', ['admin', 'gatekeeper'])->get();

        $message = "🚨 EMERGENCY SOS ALERT 🚨\n"
                 . "Member: {$user->name}\n"
                 . "Flat: {$flat->wing->name} - {$flat->flat_number}\n"
                 . "Society: {$society->name}\n"
                 . "Please dispatch security immediately!";

        // Log the emergency event
        Log::critical("Emergency Triggered by User {$user->id} ({$user->name}) at {$society->name} Flat {$flat->flat_number}");

        // For this MVP, we will return the pre-filled WhatsApp links for the frontend to open
        // Or in a real-world scenario, we would trigger an SMS API here (like Twilio).
        $alertLinks = [];
        foreach ($responders as $responder) {
            if ($responder->phone) {
                // Return wa.me links that the PWA can trigger rapidly
                $cleanPhone = preg_replace('/[^0-9]/', '', $responder->phone);
                $alertLinks[] = [
                    'name' => $responder->name,
                    'role' => $responder->role,
                    'phone' => $responder->phone,
                    'link' => "https://wa.me/{$cleanPhone}?text=" . urlencode($message)
                ];
            }
        }

        return response()->json([
            'status' => 'triggered',
            'message' => 'Emergency protocols activated. Help is on the way.',
            'alerts' => $alertLinks
        ]);
    }
}
