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

        if ($validated['date'] < $mela->start_date || $validated['date'] > $mela->end_date) {
            return response()->json([
                'success' => false,
                'message' => "The selected booking date is outside the active range of this carnival ({$mela->start_date} to {$mela->end_date})."
            ], 422);
        }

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
            'payment_status' => 'pending',
            'booking_status' => 'pending',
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
            'query' => 'required|string|max:255',
        ]);

        $searchVal = trim($validated['query']);
        $cleanSearchVal = preg_replace('/[^A-Za-z0-9\-]/', '', $searchVal);
        $digitsOnly = preg_replace('/\D/', '', $searchVal);

        $booking = \App\Models\Booking::with('mela')
            ->where(function($q) use ($searchVal, $cleanSearchVal, $digitsOnly) {
                $q->whereRaw('LOWER(booking_id) = ?', [strtolower($searchVal)])
                  ->orWhereRaw('LOWER(booking_id) = ?', [strtolower($cleanSearchVal)])
                  ->orWhereRaw('LOWER(ticket_number) = ?', [strtolower($searchVal)])
                  ->orWhereRaw('LOWER(ticket_number) = ?', [strtolower($cleanSearchVal)])
                  ->orWhere('mobile', $searchVal);
                
                if (!empty($digitsOnly)) {
                    $q->orWhere('mobile', 'like', '%' . $digitsOnly . '%');
                    
                    if (strlen($digitsOnly) >= 8) {
                        $last8 = substr($digitsOnly, -8);
                        $q->orWhere('mobile', 'like', '%' . $last8);
                    }
                }
            })
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'No booking record found for the provided Booking ID, Mobile, or Ticket number.'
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
                'rejection_reason' => $booking->rejection_reason,
            ]
        ]);
    }

    /**
     * Display the Carnivals Explorer page.
     */
    public function carnivals()
    {
        $activeMelas = Mela::where('status', true)->with(['chakdoles', 'shops'])->get();
        $upcomingMelas = Mela::where('status', false)->get();
        return view('frontend.carnivals', compact('activeMelas', 'upcomingMelas'));
    }

    /**
     * Display the Booking page.
     */
    public function booking()
    {
        $activeMelas = Mela::where('status', true)->with(['chakdoles', 'shops'])->get();
        $ticketBasePrice = (float) Setting::getValue('ticket_base_price', '50');
        $adminUpiId = Setting::getValue('admin_upi_id', 'melafest@upi');
        return view('frontend.booking', compact('activeMelas', 'ticketBasePrice', 'adminUpiId'));
    }

    /**
     * Display the Attractions/Rides status catalog.
     */
    public function rides()
    {
        $activeMelas = Mela::where('status', true)->with(['chakdoles'])->get();
        $allRides = Chakdole::where('status', true)->get();
        return view('frontend.rides', compact('activeMelas', 'allRides'));
    }

    /**
     * Display the Smart Parking Estimator page.
     */
    public function parking()
    {
        $parkingBikePrice = (float) Setting::getValue('parking_bike_price', '20');
        $parkingCarPrice = (float) Setting::getValue('parking_car_price', '50');
        return view('frontend.parking', compact('parkingBikePrice', 'parkingCarPrice'));
    }

    /**
     * Display the Live Analytics page.
     */
    public function analytics()
    {
        return view('frontend.analytics');
    }
}

