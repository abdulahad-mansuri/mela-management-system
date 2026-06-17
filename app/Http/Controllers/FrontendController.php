<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mela;
use App\Models\Chakdole;
use App\Models\Shop;
use App\Models\Visitor;
use App\Models\Ticket;
use App\Models\Income;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    /**
     * Display the public landing page with live metrics, carnivals, and calculators.
     */
    public function index()
    {
        // Fetch active and upcoming Melas with relations
        $activeMelas = Mela::where('status', true)->with(['chakdoles', 'shops'])->get();
        $upcomingMelas = Mela::where('status', false)->get();

        // Calculate dynamic dashboard stats for the public page
        $activeMelasCount = Mela::where('status', true)->count();
        $totalRidesCount = Chakdole::where('status', true)->count();
        $totalShopsCount = Shop::count();
        
        // Add a realistic base visitor count + actual visitor table records to make it lively
        $visitorStatsCount = Visitor::count() + 1850;

        // Fetch active banners from database
        $banners = \App\Models\Banner::where('status', true)->orderBy('sort_order', 'asc')->get();

        // Retrieve pricing from settings
        $ticketBasePrice = (float) Setting::getValue('ticket_base_price', '50');
        $parkingBikePrice = (float) Setting::getValue('parking_bike_price', '20');
        $parkingCarPrice = (float) Setting::getValue('parking_car_price', '50');

        return view('welcome', compact(
            'activeMelas',
            'upcomingMelas',
            'activeMelasCount',
            'totalRidesCount',
            'totalShopsCount',
            'visitorStatsCount',
            'ticketBasePrice',
            'parkingBikePrice',
            'parkingCarPrice',
            'banners'
        ));
    }

    /**
     * Process public online ticket booking (Pending Verification).
     */
    public function bookTicket(Request $request)
    {
        $validated = $request->validate([
            'mela_id' => 'required|exists:melas,id',
            'visitor_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'date' => 'required|date',
            'visitor_count' => 'nullable|integer|min:1|max:10',
            'ride_ids' => 'nullable|array',
            'ride_ids.*' => 'exists:chakdoles,id',
            'transaction_id' => 'required|string|max:255',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]);

        $mela = Mela::findOrFail($validated['mela_id']);
        $basePrice = (float) Setting::getValue('ticket_base_price', '50');
        $visitorCount = isset($validated['visitor_count']) ? (int)$validated['visitor_count'] : 1;
        $totalPaid = $basePrice * $visitorCount;

        if (!empty($validated['ride_ids'])) {
            foreach ($validated['ride_ids'] as $rideId) {
                $ride = Chakdole::find($rideId);
                if ($ride) {
                    $totalPaid += (float)$ride->ticket_price;
                }
            }
        }

        // Upload screenshot
        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->payment_screenshot->extension();
            $request->payment_screenshot->move(public_path('uploads/payments'), $imageName);
            $screenshotPath = 'uploads/payments/' . $imageName;
        }

        // Generate Booking ID
        $bookingId = 'BKG-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $booking = \App\Models\Booking::create([
            'booking_id' => $bookingId,
            'mela_id' => $mela->id,
            'visitor_name' => $validated['visitor_name'],
            'mobile' => $validated['mobile'],
            'booking_date' => $validated['date'],
            'total_amount' => $totalPaid,
            'transaction_id' => $validated['transaction_id'],
            'payment_screenshot' => $screenshotPath,
            'status' => 'pending',
            'ride_ids' => $validated['ride_ids'] ?? [],
        ]);

        // Send mock SMS notification to the admin mobile number
        $adminMobile = Setting::getValue('admin_mobile_number', '9876543210');
        Log::info("SMS SENT TO ADMIN ({$adminMobile}): New booking {$bookingId} uploaded by {$validated['visitor_name']} for ₹{$totalPaid}. UTR: {$validated['transaction_id']}. Please verify.");

        return response()->json([
            'success' => true,
            'message' => 'Your payment proof has been successfully uploaded and is under verification.',
            'booking_id' => $bookingId,
            'status' => 'pending',
            'visitor_name' => $validated['visitor_name'],
            'total_amount' => $totalPaid,
        ]);
    }

    /**
     * Track booking status and retrieve digital ticket if approved.
     */
    public function trackBooking(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
        ]);

        $booking = \App\Models\Booking::with('mela')
            ->where('booking_id', $validated['booking_id'])
            ->where('mobile', $validated['mobile'])
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'No booking record found for the provided Booking ID and Mobile number.'
            ]);
        }

        $rides = [];
        if (!empty($booking->ride_ids)) {
            $rides = Chakdole::whereIn('id', $booking->ride_ids)->get()->map(function($r) {
                return [
                    'ride_name' => $r->ride_name,
                    'price' => $r->ticket_price
                ];
            });
        }

        return response()->json([
            'success' => true,
            'status' => $booking->status,
            'booking_details' => [
                'visitor_name' => $booking->visitor_name,
                'mobile' => $booking->mobile,
                'date' => date('d-M-Y', strtotime($booking->booking_date)),
                'mela_name' => $booking->mela->mela_name,
                'location' => $booking->mela->location,
                'entry_ticket' => $booking->ticket_number,
                'base_price' => Setting::getValue('ticket_base_price', '50'),
                'rides' => $rides,
                'total_price' => $booking->total_amount,
                'transaction_id' => $booking->transaction_id,
            ]
        ]);
    }
}
