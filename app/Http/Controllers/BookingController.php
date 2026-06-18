<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\Visitor;
use App\Models\Income;
use App\Models\Chakdole;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    /**
     * Display a listing of the bookings for verification.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $bookings = Booking::where('status', $status)
            ->with('mela')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get counts for badges
        $pendingCount = Booking::where('status', 'pending')->count();
        $approvedCount = Booking::where('status', 'approved')->count();
        $rejectedCount = Booking::where('status', 'rejected')->count();

        return view('bookings.index', compact(
            'bookings',
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Approve the payment and generate final tickets and incomes.
     */
    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index', ['status' => $booking->status])
                ->with('error', 'Booking has already been processed.');
        }

        // 1. Generate Entry Ticket
        $dateStr = date('Ymd', strtotime($booking->booking_date));
        $entryTicketNumber = 'TKT-ENT-' . $dateStr . '-' . strtoupper(Str::random(5));
        
        $basePrice = Setting::getValue('ticket_base_price', '50');

        Ticket::create([
            'ticket_number' => $entryTicketNumber,
            'visitor_name' => $booking->visitor_name,
            'price' => $basePrice,
            'mela_id' => $booking->mela_id,
            'date' => $booking->booking_date,
        ]);

        // 2. Log Visitor Entry
        Visitor::create([
            'visitor_name' => $booking->visitor_name,
            'mobile' => $booking->mobile,
            'ticket_number' => $entryTicketNumber,
            'entry_date' => $booking->booking_date,
        ]);

        // 3. Log Entry Ticket Income
        Income::create([
            'title' => 'Entrance Sale (Approved) - ' . $entryTicketNumber,
            'source' => 'Online Ticket Booking',
            'amount' => $basePrice,
            'income_date' => $booking->booking_date,
            'mela_id' => $booking->mela_id,
            'description' => 'Online payment verified entrance ticket for ' . $booking->visitor_name,
        ]);

        // 4. Log Ride Tickets and Incomes (if selected)
        $rideIds = $booking->ride_ids;
        if (!empty($rideIds)) {
            foreach ($rideIds as $rideId) {
                $ride = Chakdole::find($rideId);
                if ($ride) {
                    $rideTicketNumber = 'TKT-RID-' . $dateStr . '-' . strtoupper(Str::random(5));

                    Ticket::create([
                        'ticket_number' => $rideTicketNumber,
                        'visitor_name' => $booking->visitor_name . ' (' . $ride->ride_name . ')',
                        'price' => $ride->ticket_price,
                        'mela_id' => $booking->mela_id,
                        'date' => $booking->booking_date,
                    ]);

                    Income::create([
                        'title' => 'Ride Sale (Approved) - ' . $ride->ride_name . ' (' . $rideTicketNumber . ')',
                        'source' => 'Ride Tickets',
                        'amount' => $ride->ticket_price,
                        'income_date' => $booking->booking_date,
                        'mela_id' => $booking->mela_id,
                        'description' => 'Online payment verified ride booking for: ' . $ride->ride_name . ' by ' . $booking->visitor_name,
                    ]);
                }
            }
        }

        // 5. Update Booking Status
        $booking->update([
            'status' => 'approved',
            'booking_status' => 'approved',
            'payment_status' => 'paid',
            'ticket_number' => $entryTicketNumber
        ]);

        // Trigger SMS notification to user (mock log)
        Log::info("SMS SENT TO VISITOR ({$booking->mobile}): Your payment of ₹{$booking->total_amount} is verified! Your Booking ID {$booking->booking_id} is approved. Download your digital ticket at: https://melaerp.rf.gd/");

        return redirect()->route('bookings.index', ['status' => 'pending'])
            ->with('success', 'Booking approved successfully! Digital tickets and revenue entries have been generated.');
    }

    /**
     * Reject the payment.
     */
    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.index', ['status' => $booking->status])
                ->with('error', 'Booking has already been processed.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        // Update Booking Status to rejected
        $booking->update([
            'status' => 'rejected',
            'booking_status' => 'rejected',
            'payment_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason']
        ]);

        // Trigger SMS notification to user (mock log)
        Log::info("SMS SENT TO VISITOR ({$booking->mobile}): Your payment of ₹{$booking->total_amount} for Booking ID {$booking->booking_id} failed verification. Reason: {$validated['rejection_reason']}. Please contact support.");

        return redirect()->route('bookings.index', ['status' => 'pending'])
            ->with('success', 'Booking rejected successfully.');
    }

    /**
     * Remove the booking record from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index', ['status' => 'pending'])
            ->with('success', 'Booking deleted successfully.');
    }
}
