<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mela;
use App\Models\Chakdole;
use App\Models\Shop;
use App\Models\User;
use App\Models\Staff;
use App\Models\Setting;
use App\Models\Parking;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Banner;
use App\Models\Booking;

class MelaDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@melaerp.com'],
            [
                'name' => 'ERP Administrator',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        // 2. Set default system settings
        Setting::setValue('company_name', 'Mela ERP Systems');
        Setting::setValue('ticket_base_price', '50');
        Setting::setValue('parking_bike_price', '20');
        Setting::setValue('parking_car_price', '50');

        // 3. Seed Melas (Carnivals)
        $mela1 = Mela::updateOrCreate(
            ['mela_name' => 'Mumbai BKC Grand Carnival'],
            [
                'location' => 'MMRDA Grounds, BKC, Mumbai',
                'organizer_name' => 'Apex Events & Festivals',
                'contact_number' => '+91 98765 43210',
                'description' => 'Experience the biggest funfair of the season with giant wheels, mouth-watering street food stalls, thrilling games, and non-stop family entertainment.',
                'start_date' => now()->subDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(25)->format('Y-m-d'),
                'status' => true,
            ]
        );

        $mela2 = Mela::updateOrCreate(
            ['mela_name' => 'Pune Dussehra Utsav'],
            [
                'location' => 'SSPMS Ground, Shivajinagar, Pune',
                'organizer_name' => 'Maharashtra cultural trust',
                'contact_number' => '+91 91234 56789',
                'description' => 'A traditional and vibrant Dussehra celebration featuring local crafts, a massive amusement zone, and delicious food stalls.',
                'start_date' => now()->subDays(10)->format('Y-m-d'),
                'end_date' => now()->addDays(15)->format('Y-m-d'),
                'status' => true,
            ]
        );

        $mela3 = Mela::updateOrCreate(
            ['mela_name' => 'Delhi Winter Wonderland'],
            [
                'location' => 'Pragati Maidan, New Delhi',
                'organizer_name' => 'Capital Expo Association',
                'contact_number' => '+91 88888 77777',
                'description' => 'Delhi\'s premier winter fair showcasing global cultures, high-tech amusement rides, handicraft expos, and spectacular lighting events.',
                'start_date' => now()->addDays(30)->format('Y-m-d'),
                'end_date' => now()->addDays(60)->format('Y-m-d'),
                'status' => false, // Upcoming
            ]
        );

        // 4. Seed Rides (Chakdole) for Mumbai BKC
        Chakdole::updateOrCreate(
            ['ride_name' => 'Sky-High Giant Wheel', 'mela_id' => $mela1->id],
            [
                'image' => 'chakdole_ride.png',
                'owner_name' => 'Ramesh Sharma',
                'mobile' => '9822114433',
                'ride_type' => 'Ferris Wheel',
                'category' => 'Family Thrill',
                'total_seats' => 48,
                'ticket_price' => 80.00,
                'waiting_time' => '15 Min',
                'daily_rent' => 800.00,
                'electricity_charge' => 200.00,
                'setup_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => true,
                'description' => 'Enjoy breathtaking panoramic views from 150 feet high inside our modern safe cabins.',
            ]
        );

        Chakdole::updateOrCreate(
            ['ride_name' => 'Dragon Coaster Express', 'mela_id' => $mela1->id],
            [
                'image' => 'dragon_coaster.png',
                'owner_name' => 'Ramesh Sharma',
                'mobile' => '9822114433',
                'ride_type' => 'Roller Coaster',
                'category' => 'Extreme Thrill',
                'total_seats' => 24,
                'ticket_price' => 60.00,
                'waiting_time' => '25 Min',
                'daily_rent' => 600.00,
                'electricity_charge' => 150.00,
                'setup_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => true,
                'description' => 'High-speed dragon roller coaster with vertical drops and swift gravity-defying curves.',
            ]
        );

        Chakdole::updateOrCreate(
            ['ride_name' => 'Vortex Breakdance', 'mela_id' => $mela1->id],
            [
                'image' => 'pirate_ship.png',
                'owner_name' => 'Suresh Patil',
                'mobile' => '9566228833',
                'ride_type' => 'Spinning Ride',
                'category' => 'Thrill',
                'total_seats' => 32,
                'ticket_price' => 100.00,
                'waiting_time' => '10 Min',
                'daily_rent' => 1000.00,
                'electricity_charge' => 300.00,
                'setup_date' => now()->subDays(4)->format('Y-m-d'),
                'status' => true,
                'description' => 'Dynamic spinning carriages rotating on three independent axes for maximum fun.',
            ]
        );

        // Seed Rides for Pune
        Chakdole::updateOrCreate(
            ['ride_name' => 'Pune Colossal Wheel', 'mela_id' => $mela2->id],
            [
                'image' => 'chakdole_ride.png',
                'owner_name' => 'Anil Deshmukh',
                'mobile' => '9123456701',
                'ride_type' => 'Ferris Wheel',
                'category' => 'Family Thrill',
                'total_seats' => 40,
                'ticket_price' => 70.00,
                'waiting_time' => '8 Min',
                'daily_rent' => 700.00,
                'electricity_charge' => 180.00,
                'setup_date' => now()->subDays(10)->format('Y-m-d'),
                'status' => true,
                'description' => 'Historic colossal ferris wheel ride overlooking Pune s SSPMS festival arena.',
            ]
        );

        Chakdole::updateOrCreate(
            ['ride_name' => 'Caterpillar Kids Train', 'mela_id' => $mela2->id],
            [
                'image' => 'bumper_cars.png',
                'owner_name' => 'Karan Johar',
                'mobile' => '9988776655',
                'ride_type' => 'Kids Train',
                'category' => 'Kids',
                'total_seats' => 18,
                'ticket_price' => 40.00,
                'waiting_time' => '5 Min',
                'daily_rent' => 400.00,
                'electricity_charge' => 80.00,
                'setup_date' => now()->subDays(9)->format('Y-m-d'),
                'status' => true,
                'description' => 'Gentle caterpillar themed miniature train ride, completely safe and enjoyable for children.',
            ]
        );

        // Seed Shops (Stalls)
        // Mumbai
        Shop::updateOrCreate(
            ['shop_name' => 'Delhi Chaat House', 'mela_id' => $mela1->id],
            [
                'owner_name' => 'Harish Chandra',
                'mobile' => '9876543111',
                'address' => 'Stall 12, Food Zone A',
                'rent_amount' => 5000.00,
                'payment_status' => 'paid',
                'category' => 'Food & Beverage',
            ]
        );

        Shop::updateOrCreate(
            ['shop_name' => 'Rajasthani Crafts & Toys', 'mela_id' => $mela1->id],
            [
                'owner_name' => 'Mangal Singh',
                'mobile' => '9876543222',
                'address' => 'Stall 45, Shopping Area B',
                'rent_amount' => 3500.00,
                'payment_status' => 'partial',
                'category' => 'Toys & Handicrafts',
            ]
        );

        Shop::updateOrCreate(
            ['shop_name' => 'Balloon Shooting Challenge', 'mela_id' => $mela1->id],
            [
                'owner_name' => 'Vikram Rathore',
                'mobile' => '9876543333',
                'address' => 'Stall 8, Games Corner',
                'rent_amount' => 4000.00,
                'payment_status' => 'paid',
                'category' => 'Games Zone',
            ]
        );

        // Pune
        Shop::updateOrCreate(
            ['shop_name' => 'Puneri Misal Center', 'mela_id' => $mela2->id],
            [
                'owner_name' => 'Sudhir Joshi',
                'mobile' => '9443322110',
                'address' => 'Stall 2, Cultural Food Stalls',
                'rent_amount' => 4500.00,
                'payment_status' => 'paid',
                'category' => 'Food & Beverage',
            ]
        );

        Shop::updateOrCreate(
            ['shop_name' => 'Vrindavan Flutes & Jewelry', 'mela_id' => $mela2->id],
            [
                'owner_name' => 'Gopal Lal',
                'mobile' => '8877665544',
                'address' => 'Stall 19, Bazaar Section',
                'rent_amount' => 2500.00,
                'payment_status' => 'pending',
                'category' => 'Clothing & Accessories',
            ]
        );

        // 5. Seed Staff (Without mela_id and using designation / status=true)
        Staff::updateOrCreate(
            ['name' => 'Kamlesh Kumar'],
            [
                'mobile' => '9000011111',
                'address' => 'Mumbai, BKC',
                'designation' => 'Gate Supervisor',
                'salary' => 15000.00,
                'joining_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => true,
            ]
        );

        Staff::updateOrCreate(
            ['name' => 'Sunita Devi'],
            [
                'mobile' => '9000022222',
                'address' => 'Mumbai, Kurla',
                'designation' => 'Ticket Agent',
                'salary' => 12000.00,
                'joining_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => true,
            ]
        );

        // 6. Seed some mock parkings
        Parking::create([
            'vehicle_number' => 'MH-02-AB-1234',
            'vehicle_type' => 'Four Wheeler',
            'entry_time' => now()->subHours(2)->format('Y-m-d H:i:s'),
            'exit_time' => null,
            'fee' => 50.00,
        ]);

        Parking::create([
            'vehicle_number' => 'MH-12-XY-9876',
            'vehicle_type' => 'Two Wheeler',
            'entry_time' => now()->subHours(1)->format('Y-m-d H:i:s'),
            'exit_time' => null,
            'fee' => 20.00,
        ]);

        // 7. Seed some mock income/expenses for the dashboard chart to look good
        Income::create([
            'title' => 'Initial Shop Stall Bookings',
            'source' => 'Shop Rent',
            'amount' => 13500.00,
            'income_date' => now()->subDays(4)->format('Y-m-d'),
            'mela_id' => $mela1->id,
            'description' => 'Received advances from Delhi Chaat, Rajasthani Crafts and Balloons Stall.',
        ]);

        Expense::create([
            'title' => 'Promotional Banners & Lights',
            'category' => 'Advertising',
            'amount' => 4500.00,
            'expense_date' => now()->subDays(5)->format('Y-m-d'),
            'mela_id' => $mela1->id,
            'description' => 'Printing of 50 banners and decorative lights setup for BKC entry gates.',
        ]);

        // 8. Seed Banner Sliders
        Banner::updateOrCreate(
            ['image' => 'mela_hero_banner.png'],
            [
                'title' => 'Experience the Magic of Carnivals & Funfairs',
                'subtitle' => 'AI-powered carnival management with ticketing, rides, vendors, analytics and crowd control.',
                'status' => true,
                'sort_order' => 1
            ]
        );

        Banner::updateOrCreate(
            ['image' => 'dragon_coaster.png'],
            [
                'title' => 'Extreme Roller Coasters & Amusement Rides',
                'subtitle' => 'Explore dragon coasters, pirate ships, giant wheels and more under MelaFest ERP monitoring.',
                'status' => true,
                'sort_order' => 2
            ]
        );

        Banner::updateOrCreate(
            ['image' => 'shop_stall.png'],
            [
                'title' => 'Vibrant Food & Shopping Stall Bazaars',
                'subtitle' => 'Delight in local cuisines and purchase traditional handicrafts from verified POS vendor kiosks.',
                'status' => true,
                'sort_order' => 3
            ]
        );

        // 9. Seed Admin Mobile Number for Payments Notification
        Setting::setValue('admin_mobile_number', '9876543210');

        // 10. Seed Mock Payment Verifications (Bookings)
        Booking::updateOrCreate(
            ['booking_id' => 'BKG-20260617-A9B8'],
            [
                'mela_id' => $mela1->id,
                'visitor_name' => 'Mansuri Abdulahad',
                'mobile' => '9876543210',
                'booking_date' => now()->format('Y-m-d'),
                'total_amount' => 130.00,
                'transaction_id' => 'UTR998877665',
                'payment_screenshot' => 'mela_hero_banner.png', // reusing existing asset as preview
                'status' => 'pending',
                'payment_status' => 'pending',
                'booking_status' => 'pending',
                'ride_ids' => [1, 2], // Sky-High Giant Wheel, Dragon Coaster Express
            ]
        );

        Booking::updateOrCreate(
            ['booking_id' => 'BKG-20260617-C5D2'],
            [
                'mela_id' => $mela1->id,
                'visitor_name' => 'Rajesh Kumar',
                'mobile' => '9123456789',
                'booking_date' => now()->format('Y-m-d'),
                'total_amount' => 50.00,
                'transaction_id' => 'UTR112233445',
                'payment_screenshot' => 'dragon_coaster.png',
                'status' => 'approved',
                'payment_status' => 'paid',
                'booking_status' => 'approved',
                'ride_ids' => [],
                'ticket_number' => 'TKT-ENT-' . date('Ymd') . '-ABCDE',
            ]
        );

        Booking::updateOrCreate(
            ['booking_id' => 'BKG-20260617-F7R1'],
            [
                'mela_id' => $mela2->id,
                'visitor_name' => 'Amit Khanna',
                'mobile' => '8877665544',
                'booking_date' => now()->format('Y-m-d'),
                'total_amount' => 110.00,
                'transaction_id' => 'UTR556677889',
                'payment_screenshot' => 'shop_stall.png',
                'status' => 'rejected',
                'payment_status' => 'rejected',
                'booking_status' => 'rejected',
                'rejection_reason' => 'Screenshot does not match UTR reference details.',
                'ride_ids' => [4], // Pune Colossal Wheel
            ]
        );
    }
}
