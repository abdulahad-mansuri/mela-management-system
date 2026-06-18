@extends('layouts.frontend')

@section('content')
    <!-- Query Fallbacks for DB records -->
    @php
        $displayBanners = (!isset($banners) || $banners->isEmpty()) ? collect([
            (object)[
                'id' => 1,
                'title' => 'Experience the Magic of Carnivals & Funfairs',
                'subtitle' => 'AI-powered carnival management with ticketing, rides, vendors, analytics and crowd control.',
                'image' => 'mela_hero_banner.png'
            ],
            (object)[
                'id' => 2,
                'title' => 'Extreme Roller Coasters & Amusement Rides',
                'subtitle' => 'Explore dragon coasters, pirate ships, giant wheels and more under MelaFest ERP monitoring.',
                'image' => 'dragon_coaster.png'
            ],
            (object)[
                'id' => 3,
                'title' => 'Vibrant Food & Shopping Stall Bazaars',
                'subtitle' => 'Delight in local cuisines and purchase traditional handicrafts from verified POS vendor kiosks.',
                'image' => 'shop_stall.png'
            ]
        ]) : $banners;
    @endphp

    <!-- HERO SECTION -->
    <section class="relative max-w-7xl mx-auto px-6 pt-24 pb-28 text-center">
        <!-- Floating tag -->
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-8 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Enterprise Carnival & Fairgrounds Operations ERP
        </span>

        <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-white mb-8 leading-none font-display">
            Experience the Magic of <br class="hidden md:inline">
            <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Carnivals & Funfairs</span>
        </h1>

        <p class="max-w-3xl mx-auto text-base sm:text-xl text-slate-400 mb-12 leading-relaxed">
            AI-powered carnival management with ticketing, rides, vendors, analytics and crowd control. Built for large scale city carnivals, Dussehra Melas and amusement parks.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-5 max-w-md mx-auto sm:max-w-none">
            <a href="{{ route('public.booking') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4.5 rounded-2xl text-base font-bold text-white bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 shadow-xl shadow-purple-600/30 hover:scale-[1.02] active:scale-[0.98] transition-all">
                <i class="fa-solid fa-ticket text-lg"></i> Book Tickets Now
            </a>
            <a href="{{ route('public.carnivals') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4.5 rounded-2xl text-base font-bold text-slate-300 hover:text-white border border-white/10 hover:border-white/20 bg-white/5 hover:bg-white/10 transition-all">
                Explore Carnivals <i class="fa-solid fa-arrow-right-long text-purple-400"></i>
            </a>
        </div>

        <!-- DYNAMIC CAROUSEL SLIDER (Enterprise-Level) -->
        <div class="mt-20 relative rounded-[24px] overflow-hidden border border-white/10 shadow-2xl shadow-purple-500/5 max-w-5xl mx-auto group glass-card"
             x-data="{ 
                activeSlide: 0, 
                slidesCount: {{ $displayBanners->count() }},
                autoplayInterval: null,
                startAutoplay() {
                    this.autoplayInterval = setInterval(() => {
                        this.next();
                    }, 5000);
                },
                stopAutoplay() {
                    clearInterval(this.autoplayInterval);
                },
                next() {
                    this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
                },
                prev() {
                    this.activeSlide = (this.activeSlide - 1 + this.slidesCount) % this.slidesCount;
                }
             }"
             x-init="startAutoplay()"
             @mouseenter="stopAutoplay()"
             @mouseleave="startAutoplay()">
            
            <!-- Slides Container -->
            <div class="relative h-[380px] sm:h-[520px] md:h-[580px] w-full overflow-hidden">
                @foreach($displayBanners as $index => $banner)
                    <div x-show="activeSlide === {{ $index }}"
                          x-transition:enter="transition ease-out duration-1000"
                          x-transition:enter-start="opacity-0 scale-105"
                          x-transition:enter-end="opacity-100 scale-100"
                          x-transition:leave="transition ease-in duration-1000"
                          x-transition:leave-start="opacity-100 scale-100"
                          x-transition:leave-end="opacity-0 scale-95"
                          class="absolute inset-0 w-full h-full"
                          style="display: none;">
                        
                        <!-- Ken Burns Zoom Image Effect -->
                        <img src="{{ (strpos($banner->image, 'http') === 0 || strpos($banner->image, 'uploads') === 0) ? asset($banner->image) : asset($banner->image) }}" 
                             alt="{{ $banner->title }}" 
                             class="absolute inset-0 w-full h-full object-cover transform transition-transform duration-[5000ms] ease-out"
                             :class="activeSlide === {{ $index }} ? 'scale-105' : 'scale-100'">
                        
                        <!-- Dark overlay + gradient overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#050816] via-[#050816]/55 to-transparent z-10"></div>
                        
                        <!-- Slide Content -->
                        <div class="absolute bottom-10 left-6 sm:bottom-16 sm:left-12 z-20 text-left max-w-2xl">
                            <span class="text-[10px] bg-gradient-to-r from-purple-600 to-cyan-500 text-white font-bold px-3.5 py-1 rounded-full uppercase tracking-widest shadow-md shadow-purple-600/20">Featured</span>
                            <h3 class="text-xl sm:text-3xl md:text-4xl font-black text-white mt-3.5 leading-tight font-display tracking-tight">{{ $banner->title }}</h3>
                            <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed font-medium">{{ $banner->subtitle }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Controls -->
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-slate-900/60 hover:bg-slate-900 border border-white/10 hover:border-purple-500/50 flex items-center justify-center text-slate-300 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-30 h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-slate-900/60 hover:bg-slate-900 border border-white/10 hover:border-purple-500/50 flex items-center justify-center text-slate-300 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
            </button>

            <!-- Indicator Dots -->
            <div class="absolute bottom-4 right-6 sm:right-12 z-30 flex gap-1.5">
                @foreach($displayBanners as $index => $banner)
                    <button @click="activeSlide = {{ $index }}" 
                            :class="activeSlide === {{ $index }} ? 'w-6 bg-purple-500' : 'w-1.5 bg-slate-600 hover:bg-slate-400'"
                            class="h-1.5 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- LIVE DASHBOARD SECTION (KPIs) -->
    <section class="max-w-7xl mx-auto px-6 pb-24">
        <div class="text-center mb-12">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Live Cloud Monitoring</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-display">Active Playground KPI Metrics</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-6 gap-5">
            <!-- KPI 1 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-purple-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-map-location"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ $activeMelasCount }}</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Playgrounds</p>
            </div>

            <!-- KPI 2 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-cyan-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-ticket-simple"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ rand(120, 290) }}+</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Online Tickets</p>
            </div>

            <!-- KPI 3 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-pink-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-pink-500/10 text-pink-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-shop text-sm"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ $totalShopsCount }}</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Stall Vendors</p>
            </div>

            <!-- KPI 4 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-emerald-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight animate-pulse">{{ $visitorStatsCount }}</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Visitors Today</p>
            </div>

            <!-- KPI 5 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-purple-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight">₹{{ rand(85, 160) }}K</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Gross Revenue</p>
            </div>

            <!-- KPI 6 -->
            <div class="glass-card p-5 rounded-2xl text-left border border-white/5 hover:border-cyan-500/30 transition-all group">
                <div class="h-10 w-10 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-lg mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-square-parking"></i>
                </div>
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ rand(70, 85) }}%</h3>
                <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mt-1">Parking Usage</p>
            </div>
        </div>
    </section>

    <!-- PREMIUM FEATURES SHOWCASE GRID -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Fairground Operations</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">Complete Fairground Suite</h2>
            <p class="text-slate-400">Navigate to dedicated operational panels to view schedules, book entry slots, track parkings, or view real-time business telemetry.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card 1: Carnivals Explorer -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-purple-500/30 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-tent"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Carnival Explorer</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Compare schedules, view hotline numbers, organizer contact, GPS locations, and active status reports of city fairgrounds.</p>
                </div>
                <a href="{{ route('public.carnivals') }}" class="inline-flex items-center gap-2 text-xs font-bold text-purple-400 hover:text-purple-300 transition-colors">
                    Open Explorer <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 2: Smart Booking Terminal -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-pink-500/30 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-pink-500/10 text-pink-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Smart Booking</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Customize entry tickets, select spinning addon rides, upload UPI proof receipts, and instantly verify passes.</p>
                </div>
                <a href="{{ route('public.booking') }}" class="inline-flex items-center gap-2 text-xs font-bold text-pink-400 hover:text-pink-300 transition-colors">
                    Open Booking Terminal <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 3: Amusement Attractions -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-cyan-500/30 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-ferris-wheel"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Attractions & Rides</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Browse high-fidelity amusement catalogs, check operational status (spinning/maintenance), wait times, and ticket rates.</p>
                </div>
                <a href="{{ route('public.rides') }}" class="inline-flex items-center gap-2 text-xs font-bold text-cyan-400 hover:text-cyan-300 transition-colors">
                    View Attractions <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 4: AI Smart Parking -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-emerald-500/30 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-square-parking"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">AI Smart Parking</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Simulate parking tariffs dynamically based on bike/car vehicle type and hourly durations with ANPR interface logs.</p>
                </div>
                <a href="{{ route('public.parking') }}" class="inline-flex items-center gap-2 text-xs font-bold text-emerald-400 hover:text-emerald-300 transition-colors">
                    Open Estimator <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 5: Real-time Analytics -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-purple-500/30 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Live Telemetry</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Check live ticketing revenue trendlines, crowd density graphs, and peak hours forecast computed via ApexCharts.</p>
                </div>
                <a href="{{ route('public.analytics') }}" class="inline-flex items-center gap-2 text-xs font-bold text-purple-400 hover:text-purple-300 transition-colors">
                    View Live Analytics <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Card 6: Operator Portal -->
            <div class="glass-card p-8 rounded-3xl text-left hover:border-pink-500/30 transition-all duration-300 flex flex-col justify-between group bg-gradient-to-br from-purple-900/15 via-transparent to-pink-900/15 border-purple-500/20">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-purple-500/20 text-pink-400 flex items-center justify-center text-xl mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Operator Admin</h3>
                    <p class="text-sm text-slate-400 leading-relaxed mb-6">Authorize payments, check visitor rosters, manage ride status, edit setting base rates and manage slider banners.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-pink-400 hover:text-pink-300 transition-colors">
                    Admin Portal Login <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Reviews</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display">What Visitors & Vendors Say</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Review 1 -->
            <div class="glass-card p-6 sm:p-8 rounded-3xl text-left border border-white/5 hover:border-purple-500/15 transition-all">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-full bg-purple-600/25 border border-purple-500/30 flex items-center justify-center text-purple-400 font-bold text-lg">RK</div>
                    <div>
                        <h4 class="font-bold text-white text-sm sm:text-base font-display">Rajesh Kumar</h4>
                        <p class="text-xs text-slate-500">BKC Carnival Visitor</p>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-medium">"Booking tickets online saved us from standing in a 2-hour queue at BKC MMRDA grounds. Verification took just 10 minutes, and the print PDF ticket allowed instant barcode entry!"</p>
                <div class="flex gap-1 mt-6 text-purple-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="glass-card p-6 sm:p-8 rounded-3xl text-left border border-white/5 hover:border-cyan-500/15 transition-all">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-full bg-cyan-600/25 border border-cyan-500/30 flex items-center justify-center text-cyan-400 font-bold text-lg">AS</div>
                    <div>
                        <h4 class="font-bold text-white text-sm sm:text-base font-display">Anita Sharma</h4>
                        <p class="text-xs text-slate-500">Stall Vendor Kiosk 04</p>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-medium">"Managing our handicraft shop rent payments and tracking daily sales has become so simple. The operator dashboard gives complete transparency on electricity fees and stall bookings."</p>
                <div class="flex gap-1 mt-6 text-cyan-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="glass-card p-6 sm:p-8 rounded-3xl text-left border border-white/5 hover:border-pink-500/15 transition-all">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-full bg-pink-600/25 border border-pink-500/30 flex items-center justify-center text-pink-400 font-bold text-lg">VM</div>
                    <div>
                        <h4 class="font-bold text-white text-sm sm:text-base font-display">Vikram Malhotra</h4>
                        <p class="text-xs text-slate-500">Adventure Ride Contractor</p>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-medium">"Queue management is excellent. We can report maintenance shutdowns directly via operator login to update wait-time tickers for visitors instantly. Excellent design!"</p>
                <div class="flex gap-1 mt-6 text-pink-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="max-w-4xl mx-auto px-6 py-24 border-t border-white/5" x-data="{ activeFaq: null }">
        <div class="text-center mb-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">FAQ</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">Frequently Asked Questions</h2>
            <p class="text-slate-400 font-medium">Common queries regarding gate ticketing passes, payment verification, parking slots and general security policy.</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="glass-card rounded-2xl overflow-hidden transition-all" :class="activeFaq === 1 ? 'border-purple-500/20' : 'border-white/5'">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-6 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-white text-sm sm:text-base">How does UPI payment verification work for online booking?</span>
                    <i class="fa-solid fa-chevron-down text-purple-400 transition-transform duration-300" :class="activeFaq === 1 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 1" x-collapse class="px-6 pb-6 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-white/5 pt-4">
                    Once you submit your UPI transaction UTR ID and upload the screenshot proof, our administrator validates the receipt against incoming bank ledger items. The verification process is usually completed within 5-15 minutes, after which your ticket changes from pending to approved.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="glass-card rounded-2xl overflow-hidden transition-all" :class="activeFaq === 2 ? 'border-purple-500/20' : 'border-white/5'">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-6 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-white text-sm sm:text-base">What should I do if my booking status remains pending?</span>
                    <i class="fa-solid fa-chevron-down text-purple-400 transition-transform duration-300" :class="activeFaq === 2 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 2" x-collapse class="px-6 pb-6 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-white/5 pt-4">
                    If verification is taking longer than usual, please keep your Booking ID safe. You can check the status at any time using the "Track Ticket" button on the navbar. If there is an issue, our administrators will contact you on the mobile number you provided during booking.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="glass-card rounded-2xl overflow-hidden transition-all" :class="activeFaq === 3 ? 'border-purple-500/20' : 'border-white/5'">
                <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-6 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-white text-sm sm:text-base">How are parking charges calculated for bikes and cars?</span>
                    <i class="fa-solid fa-chevron-down text-purple-400 transition-transform duration-300" :class="activeFaq === 3 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 3" x-collapse class="px-6 pb-6 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-white/5 pt-4">
                    Two wheelers (motorcycles) are billed at ₹{{ number_format($parkingBikePrice, 0) }} per hour, and four wheelers (cars) at ₹{{ number_format($parkingCarPrice, 0) }} per hour. Spot barrier integration logs your entrance timestamp automatically to calculate precise duration values.
                </div>
            </div>
        </div>
    </section>
@endsection
