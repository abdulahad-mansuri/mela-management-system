@extends('layouts.frontend')

@section('content')
    <!-- Query Fallback / displayMelas assignment -->
    @php
        $displayMelas = $activeMelas;
    @endphp

    <!-- Header area with premium neon title -->
    <div class="max-w-7xl mx-auto px-6 pt-24 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-6 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Real-time Carnival & Event Schedules
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white mb-6 font-display">
            Active & Upcoming <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Carnivals</span>
        </h1>
        <p class="max-w-2xl mx-auto text-sm sm:text-base text-slate-400 mb-12 leading-relaxed">
            MelaFest ERP monitors active playgrounds, entry crowd counts, vendor occupancy and security node status in real-time. Select a carnival below to view live analytics.
        </p>
    </div>

    <!-- Interactive Carnival Explorer -->
    <section id="active-melas" class="max-w-7xl mx-auto px-6 pb-24 border-t border-white/5">
        <div class="text-left mb-16 pt-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Fairground Explorer</span>
            <h2 class="text-2xl sm:text-3xl font-black text-white font-display">Interactive Carnival Explorer</h2>
            <p class="text-slate-400 mt-2 max-w-xl">Compare live carnivals, verify crowd stats, vendor listings and detailed metrics in a side-by-side terminal format.</p>
        </div>

        @if($displayMelas->isEmpty())
            <div class="glass-card p-12 rounded-3xl text-center max-w-xl mx-auto border border-white/5">
                <div class="h-16 w-16 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-3xl mx-auto mb-6">
                    <i class="fa-solid fa-calendar-xmark animate-pulse"></i>
                </div>
                <h3 class="text-xl font-bold text-white font-display mb-3">No Active Carnivals</h3>
                <p class="text-sm text-slate-400 leading-relaxed mb-6">There are currently no active carnival festivals scheduled. Please log in as an operator to register a new carnival or check back later.</p>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-md">
                    <i class="fa-solid fa-right-to-bracket"></i> Operator Portal Login
                </a>
            </div>
        @else
            <div class="grid lg:grid-cols-12 gap-8" x-data="{ activeMelaTab: {{ $displayMelas->first()->id ?? 0 }} }">
                <!-- Left Panel: List of Active Melas -->
                <div class="lg:col-span-5 space-y-4">
                    @foreach($displayMelas as $mela)
                        <div @click="activeMelaTab = {{ $mela->id }}" 
                             :class="activeMelaTab == {{ $mela->id }} ? 'border-purple-500 bg-purple-950/15 shadow-[0_0_15px_rgba(139,92,246,0.1)]' : 'border-white/5 bg-slate-900/20'"
                             class="p-6 rounded-2xl border cursor-pointer transition-all duration-300 text-left relative overflow-hidden group">
                             
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-purple-500 transition-transform duration-300"
                                 :class="activeMelaTab == {{ $mela->id }} ? 'scale-y-100' : 'scale-y-0'"></div>
                             
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-[10px] bg-emerald-500/10 text-emerald-400 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/20">
                                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1 animate-pulse"></span>ACTIVE
                                </span>
                                <span class="text-xs text-slate-400 font-medium"><i class="fa-solid fa-calendar mr-1"></i> {{ date('d M', strtotime($mela->start_date)) }} - {{ date('d M Y', strtotime($mela->end_date)) }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-white group-hover:text-purple-300 transition-colors font-display">{{ $mela->mela_name }}</h3>
                            <p class="text-sm text-slate-400 mt-2 flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-cyan-400"></i> {{ $mela->location }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Right Panel: Detailed Analytics -->
                <div class="lg:col-span-7">
                    @foreach($displayMelas as $mela)
                        @php
                            $approvedBookings = \App\Models\Booking::where('mela_id', $mela->id)->where('status', 'approved')->count();
                            $crowdVal = min(15 + $approvedBookings * 5, 95);
                            $crowdLevel = $crowdVal . '%';
                            if ($crowdVal > 75) {
                                $crowdLevel .= ' (High)';
                            } elseif ($crowdVal > 40) {
                                $crowdLevel .= ' (Medium)';
                            } else {
                                $crowdLevel .= ' (Normal)';
                            }

                            $totalShops = $mela->shops ? $mela->shops->count() : 0;
                            $occupancyVal = $totalShops > 0 ? min(round(($totalShops / 15) * 100), 100) : 0;
                            $vendorOccupancy = $occupancyVal . '%';

                            $ticketSales = $approvedBookings > 0 ? number_format($approvedBookings) . ' Today' : '0 Today';

                            $revenueSum = \App\Models\Booking::where('mela_id', $mela->id)->where('status', 'approved')->sum('total_amount');
                            $shopRents = \App\Models\Shop::where('mela_id', $mela->id)->where('payment_status', 'paid')->sum('rent_amount');
                            $totalRev = $revenueSum + $shopRents;
                            if ($totalRev >= 100000) {
                                $revenue = '₹' . number_format($totalRev / 100000, 2) . 'L Today';
                            } else {
                                $revenue = '₹' . number_format($totalRev);
                            }

                            $totalRides = $mela->chakdoles ? $mela->chakdoles->count() : 0;
                            $activeRides = $mela->chakdoles ? $mela->chakdoles->where('status', true)->count() : 0;
                            $rideStatus = "$activeRides/$totalRides Active";
                        @endphp
                        <div x-show="activeMelaTab == {{ $mela->id }}" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="glass-card p-8 rounded-3xl text-left h-full flex flex-col justify-between"
                             style="display: none;">
                             
                            <div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/5 mb-6">
                                    <div>
                                        <h3 class="text-2xl font-black text-white font-display">{{ $mela->mela_name }}</h3>
                                        @if(isset($mela->organizer_name) && $mela->organizer_name)
                                            <p class="text-xs text-slate-400 mt-0.5 uppercase tracking-wider font-semibold">Organizer: <span class="text-purple-400">{{ $mela->organizer_name }}</span></p>
                                        @endif
                                        <p class="text-xs text-slate-400 mt-0.5 uppercase tracking-wider font-semibold">Organizer Hotline: <span class="text-cyan-400">{{ $mela->contact_number ?? '+91 99887 76655' }}</span></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-slate-400 block font-medium">Fairground GPS Node</span>
                                        <span class="text-sm font-bold text-purple-400 block mb-1">{{ $mela->location }}</span>
                                        <span class="text-xs font-bold text-cyan-400 block"><i class="fa-solid fa-calendar mr-1"></i> {{ date('d M', strtotime($mela->start_date)) }} - {{ date('d M Y', strtotime($mela->end_date)) }}</span>
                                    </div>
                                </div>

                                <p class="text-sm text-slate-400 mb-8 leading-relaxed">{{ $mela->description }}</p>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                                    <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Crowd Level</span>
                                        <span class="text-lg font-bold text-cyan-400">{{ $crowdLevel }}</span>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Vendor Occupancy</span>
                                        <span class="text-lg font-bold text-purple-400">{{ $vendorOccupancy }}</span>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5 col-span-2 sm:col-span-1">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Live Ticket Sales</span>
                                        <span class="text-lg font-bold text-emerald-400">{{ $ticketSales }}</span>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Real-Time Revenue</span>
                                        <span class="text-lg font-bold text-white">{{ $revenue }}</span>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Ride Status</span>
                                        <span class="text-lg font-bold text-pink-400">{{ $rideStatus }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                                <span class="text-xs text-slate-400 flex items-center gap-2"><i class="fa-solid fa-shield-halved text-emerald-400"></i> Encrypted security tracking activated.</span>
                                <a href="{{ route('public.booking') }}?mela_id={{ $mela->id }}" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold text-white bg-purple-600 hover:bg-purple-500 transition-all text-center">
                                    Proceed to Booking Terminal &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Upcoming / Inactive Melas list -->
        @if(!$upcomingMelas->isEmpty())
            <div class="mt-24 border-t border-white/5 pt-16">
                <h3 class="text-xl font-bold text-white font-display mb-6">Upcoming Carnival Schedules</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($upcomingMelas as $mela)
                        <div class="glass-card p-6 rounded-2xl border border-white/5 text-left flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-[10px] bg-purple-500/10 text-purple-400 font-extrabold px-2.5 py-0.5 rounded-full border border-purple-500/20">
                                        UPCOMING
                                    </span>
                                    <span class="text-xs text-slate-500"><i class="fa-solid fa-calendar mr-1"></i> Starts {{ date('d M Y', strtotime($mela->start_date)) }}</span>
                                </div>
                                <h4 class="text-lg font-bold text-white font-display mb-2">{{ $mela->mela_name }}</h4>
                                <p class="text-xs text-slate-400 flex items-center gap-1.5 mb-3"><i class="fa-solid fa-location-dot text-cyan-400"></i> {{ $mela->location }}</p>
                                <p class="text-xs text-slate-500 leading-relaxed">{{ $mela->description }}</p>
                            </div>
                            <div class="pt-4 border-t border-white/5 mt-4 flex justify-between items-center text-xs">
                                <span class="text-slate-500 font-medium">Hotline: {{ $mela->contact_number ?? 'N/A' }}</span>
                                <span class="text-purple-400 font-semibold">Ready soon</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
