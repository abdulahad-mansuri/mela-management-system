<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MelaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChakdoleController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BookingController;

Route::get('/debug-paths', function() {
    return [
        'public_path' => public_path(),
        'base_path' => base_path(),
        'public_path_uploads' => public_path('uploads'),
        'open_basedir' => ini_get('open_basedir'),
        'melas' => \Illuminate\Support\Facades\DB::table('melas')->get(),
    ];
});





Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/carnivals', [FrontendController::class, 'carnivals'])->name('public.carnivals');
Route::get('/booking', [FrontendController::class, 'booking'])->name('public.booking');
Route::get('/rides', [FrontendController::class, 'rides'])->name('public.rides');
Route::get('/parking', [FrontendController::class, 'parking'])->name('public.parking');
Route::get('/analytics', [FrontendController::class, 'analytics'])->name('public.analytics');
Route::post('/book-ticket', [FrontendController::class, 'bookTicket'])->name('public.book-ticket');
Route::get('/track-booking', [FrontendController::class, 'trackBooking'])->name('public.track-booking');

Route::get('/admin', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        // Collect metrics
        $totalMelas = \App\Models\Mela::count();
        $activeMelas = \App\Models\Mela::where('status', true)->count();
        $totalChakdole = \App\Models\Chakdole::count();
        $totalShops = \App\Models\Shop::count();
        $totalStaff = \App\Models\Staff::count();
        $totalVisitors = \App\Models\Visitor::count();
        
        $totalExpenses = \App\Models\Expense::sum('amount');
        $totalIncome = \App\Models\Income::sum('amount');
        $totalProfit = $totalIncome - $totalExpenses;

        // Booking stats
        $totalBookings = \App\Models\Booking::count();
        $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
        $approvedBookings = \App\Models\Booking::where('status', 'approved')->count();
        $rejectedBookings = \App\Models\Booking::where('status', 'rejected')->count();
        
        // Recents
        $recentMelas = \App\Models\Mela::orderBy('id', 'desc')->take(5)->get();
        $recentExpenses = \App\Models\Expense::orderBy('id', 'desc')->take(5)->get();
        $recentIncomes = \App\Models\Income::orderBy('id', 'desc')->take(5)->get();
        $recentShops = \App\Models\Shop::orderBy('id', 'desc')->take(5)->get();

        // Chart Data (Last 6 Months)
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        
        $monthlyIncomes = \App\Models\Income::where('income_date', '>=', $sixMonthsAgo->toDateString())
            ->get()
            ->groupBy(function($item) {
                return \Carbon\Carbon::parse($item->income_date)->format('Y-m');
            })
            ->map(function($group) {
                return $group->sum('amount');
            });

        $monthlyExpenses = \App\Models\Expense::where('expense_date', '>=', $sixMonthsAgo->toDateString())
            ->get()
            ->groupBy(function($item) {
                return \Carbon\Carbon::parse($item->expense_date)->format('Y-m');
            })
            ->map(function($group) {
                return $group->sum('amount');
            });

        $monthlyVisitors = \App\Models\Visitor::where('entry_date', '>=', $sixMonthsAgo->toDateString())
            ->get()
            ->groupBy(function($item) {
                return \Carbon\Carbon::parse($item->entry_date)->format('Y-m');
            })
            ->map(function($group) {
                return $group->count();
            });

        $chartLabels = [];
        $incomeData = [];
        $expenseData = [];
        $profitData = [];
        $visitorData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $chartLabels[] = $month->format('M Y');
            
            $inc = (float)$monthlyIncomes->get($monthKey, 0);
            $exp = (float)$monthlyExpenses->get($monthKey, 0);
            
            $incomeData[] = $inc;
            $expenseData[] = $exp;
            $profitData[] = $inc - $exp;
            $visitorData[] = (int)$monthlyVisitors->get($monthKey, 0);
        }

        return view('admin.dashboard', compact(
            'totalMelas',
            'activeMelas',
            'totalChakdole',
            'totalShops',
            'totalStaff',
            'totalVisitors',
            'totalExpenses',
            'totalIncome',
            'totalProfit',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'rejectedBookings',
            'recentMelas',
            'recentExpenses',
            'recentIncomes',
            'recentShops',
            'chartLabels',
            'incomeData',
            'expenseData',
            'profitData',
            'visitorData'
        ));
    })->name('dashboard');

    Route::resource('mela', MelaController::class);
    Route::resource('users', UserController::class);
    Route::resource('chakdoles', ChakdoleController::class);
    Route::resource('shops', ShopController::class);
    Route::resource('expenses', ExpenseController::class);
    Route::resource('incomes', IncomeController::class);
    Route::resource('staffs', StaffController::class);
    Route::resource('visitors', VisitorController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('parkings', ParkingController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('bookings', BookingController::class);
    Route::post('/bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');

    // Reports routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Settings routes
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

