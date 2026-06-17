<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MelaFest ERP - Next-Gen Carnival & Fairground SaaS</title>
    <!-- Minimal app icon vector favicon representing a Ferris Wheel 🎡 + Ticket 🎟️ with neon purple and cyan glow -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cdefs%3E%3ClinearGradient id='grad' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%238B5CF6'/%3E%3Cstop offset='100%25' stop-color='%2306B6D4'/%3E%3C/linearGradient%3E%3C/defs%3E%3Ccircle cx='16' cy='12' r='8' fill='none' stroke='url(%23grad)' stroke-width='2'/%3E%3Ccircle cx='16' cy='12' r='2' fill='url(%23grad)'/%3E%3Cpath d='M16 12 L10 18 M16 12 L22 18 M16 12 L16 22' stroke='url(%23grad)' stroke-width='1.5'/%3E%3Cpath d='M6 22 H26 V28 H6 Z' fill='none' stroke='url(%23grad)' stroke-width='2'/%3E%3Ccircle cx='6' cy='25' r='2' fill='%23050816'/%3E%3Ccircle cx='26' cy='25' r='2' fill='%23050816'/%3E%3C/svg%3E">

    <!-- Premium Fonts: Poppins (luxury headings) & Inter (clean layout text) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- ApexCharts for modern animated dashboard graphs -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Tailwind Custom Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#050816',
                            purple: '#8B5CF6',
                            cyan: '#06B6D4',
                            pink: '#ec4899',
                            emerald: '#10b981',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 8s ease-in-out infinite',
                        'float-reverse': 'floatReverse 10s ease-in-out infinite',
                        'spin-slow': 'spin 30s linear infinite',
                        'ken-burns': 'kenBurns 20s ease-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0) scale(1)' },
                            '50%': { transform: 'translateY(-12px) scale(1.01)' },
                        },
                        floatReverse: {
                            '0%, 100%': { transform: 'translateY(0) scale(1)' },
                            '50%': { transform: 'translateY(12px) scale(0.99)' },
                        },
                        kenBurns: {
                            '0%': { transform: 'scale(1) translateY(0)' },
                            '50%': { transform: 'scale(1.06) translateY(-5px)' },
                            '100%': { transform: 'scale(1) translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .glass-card {
            background: rgba(11, 19, 43, 0.45);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.55);
        }
        .glass-nav {
            background: rgba(5, 8, 22, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-b: 1px solid rgba(255, 255, 255, 0.04);
        }
        .neon-glow-cyan {
            box-shadow: 0 0 25px rgba(6, 182, 212, 0.2);
        }
        .neon-glow-purple {
            box-shadow: 0 0 25px rgba(139, 92, 246, 0.2);
        }
        .ticket-cutout {
            position: relative;
        }
        .ticket-cutout::before, .ticket-cutout::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: #050816; /* Matches brand-navy */
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        .ticket-cutout::before { left: -10px; }
        .ticket-cutout::after { right: -10px; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #050816;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 246, 0.3);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 92, 246, 0.6);
        }
        
        /* Grid background pattern */
        .bg-grid-pattern {
            background-size: 50px 50px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-[#050816] text-slate-100 font-sans antialiased overflow-x-hidden selection:bg-purple-600/30 selection:text-purple-200 bg-grid-pattern">

    <!-- Ambient Glowing Lights -->
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[140px] pointer-events-none animate-pulse-slow"></div>
    <div class="absolute top-1/4 right-1/4 w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[180px] pointer-events-none animate-pulse-slow"></div>
    <div class="absolute bottom-1/3 left-1/3 w-[550px] h-[550px] bg-pink-600/5 rounded-full blur-[150px] pointer-events-none animate-pulse-slow"></div>

    <!-- Floating Particles -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden max-h-[140vh]">
        <div class="absolute top-[8%] left-[12%] w-1.5 h-1.5 bg-purple-500 rounded-full animate-float opacity-40"></div>
        <div class="absolute top-[22%] right-[18%] w-2 h-2 bg-cyan-400 rounded-full animate-float-reverse opacity-30"></div>
        <div class="absolute top-[48%] left-[30%] w-2.5 h-2.5 bg-blue-500 rounded-full animate-float opacity-50"></div>
    </div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 w-full glass-nav">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Luxury Logo -->
            <a href="#" class="flex items-center gap-2 group">
                <svg class="h-8 w-8 mr-1.5" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="logo-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#8B5CF6" />
                            <stop offset="100%" stop-color="#06B6D4" />
                        </linearGradient>
                    </defs>
                    <circle cx="16" cy="14" r="8" stroke="url(#logo-grad)" stroke-width="2" stroke-dasharray="2, 2" class="animate-spin-slow origin-center"/>
                    <circle cx="16" cy="14" r="4" stroke="url(#logo-grad)" stroke-width="1.5"/>
                    <path d="M4 22 C4 22 8 22 8 24 C8 26 4 26 4 26 H28 C28 26 24 26 24 24 C24 22 28 22 28 22 V28 H4 V22 Z" fill="url(#logo-grad)" opacity="0.85"/>
                    <path d="M16 4 L17 7 L20 8 L17 9 L16 12 L15 9 L12 8 L15 7 Z" fill="#06B6D4" class="animate-pulse"/>
                </svg>
                <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-white via-slate-100 to-purple-300 bg-clip-text text-transparent font-display">
                    MelaFest <span class="text-cyan-400 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-cyan-500/10 border border-cyan-500/20 ml-1 uppercase tracking-widest">ERP</span>
                </span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-300">
                <a href="#active-melas" class="hover:text-cyan-400 transition-all duration-200">Live Events</a>
                <a href="#active-melas" class="hover:text-purple-400 transition-all duration-200">Carnivals</a>
                <a href="#booking-terminal" class="hover:text-cyan-400 transition-all duration-200">Ticket Booking</a>
                <a href="#parking-calculator" class="hover:text-purple-400 transition-all duration-200">Parking</a>
                <a href="#analytics-section" class="hover:text-cyan-400 transition-all duration-200">Analytics</a>
                <a href="#testimonials" class="hover:text-purple-400 transition-all duration-200">Reviews</a>
                <a href="#faq" class="hover:text-cyan-400 transition-all duration-200">FAQ</a>
            </nav>

            <!-- Action buttons -->
            <div class="flex items-center gap-4">
                <button @click="$dispatch('open-tracking-modal')" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-300 hover:text-white border border-white/10 hover:border-white/20 bg-white/5 hover:bg-white/10 transition-all">
                    <i class="fa-solid fa-magnifying-glass text-cyan-400"></i> Track Ticket
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-lg shadow-purple-600/25 transition-all">
                        <i class="fa-solid fa-gauge"></i> Portal Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2.5 px-6 py-2.5 rounded-xl text-sm font-bold text-slate-300 hover:text-white border border-purple-500/30 hover:border-purple-500/60 bg-purple-500/10 hover:bg-purple-500/20 transition-all shadow-[0_0_15px_rgba(139,92,246,0.15)]">
                        <i class="fa-solid fa-right-to-bracket text-purple-400 mr-1.5"></i> Operator Login
                    </a>
                @endauth
 
                <!-- Mobile Navigation Menu Toggle -->
                <button class="md:hidden text-slate-400 hover:text-white" @click="Swal.fire({
                    title: 'Portal Menu',
                    html: `<div class='flex flex-col gap-4 text-left p-4'>
                        <a href='#active-melas' class='text-lg font-semibold text-cyan-400'><i class='fa-solid fa-calendar-days mr-2'></i> Live Events</a>
                        <a href='#booking-terminal' class='text-lg font-semibold text-purple-400'><i class='fa-solid fa-ticket mr-2'></i> Ticket Booking</a>
                        <a href='#' onclick='Swal.close(); window.dispatchEvent(new CustomEvent(&quot;open-tracking-modal&quot;)); return false;' class='text-lg font-semibold text-cyan-400'><i class='fa-solid fa-magnifying-glass mr-2'></i> Track Ticket</a>
                        <a href='#parking-calculator' class='text-lg font-semibold text-purple-400'><i class='fa-solid fa-square-parking mr-2'></i> Smart Parking</a>
                        <a href='#analytics-section' class='text-lg font-semibold text-cyan-400'><i class='fa-solid fa-chart-line mr-2'></i> Apex Analytics</a>
                        <a href='#testimonials' class='text-lg font-semibold text-purple-400'><i class='fa-solid fa-quote-left mr-2'></i> Testimonials</a>
                        <a href='#faq' class='text-lg font-semibold text-cyan-400'><i class='fa-solid fa-circle-question mr-2'></i> FAQ</a>
                        <a href='{{ route('login') }}' class='text-lg font-semibold text-emerald-400 border-t border-white/10 pt-3 mt-2'><i class='fa-solid fa-right-to-bracket mr-2'></i> Operator Login</a>
                    </div>`,
                    showConfirmButton: false,
                    background: '#0b1329',
                    color: '#f8fafc',
                })">
                    <i class="fa-solid fa-bars-staggered text-2xl"></i>
                </button>
            </div>
        </div>
    </header>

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
            <a href="#booking-terminal" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4.5 rounded-2xl text-base font-bold text-white bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 shadow-xl shadow-purple-600/30 hover:scale-[1.02] active:scale-[0.98] transition-all">
                <i class="fa-solid fa-ticket text-lg"></i> Book Tickets Now
            </a>
            <a href="#active-melas" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4.5 rounded-2xl text-base font-bold text-slate-300 hover:text-white border border-white/10 hover:border-white/20 bg-white/5 hover:bg-white/10 transition-all">
                Explore Carnivals <i class="fa-solid fa-arrow-right-long text-purple-400"></i>
            </a>
        </div>

        <!-- DYNAMIC CAROUSEL SLIDER (Enterprise-Level, 550px-650px) -->
        <div class="mt-20 relative rounded-[24px] overflow-hidden border border-white/10 shadow-2xl shadow-purple-500/5 max-w-5xl mx-auto group glass-card"
             x-data="{ 
                activeSlide: 0, 
                slidesCount: {{ $displayBanners->count() }},
                autoplayInterval: null,
                scrollY: 0,
                startAutoplay() {
                    this.autoplayInterval = setInterval(() => {
                        this.next();
                    }, 5000);
                    window.addEventListener('scroll', () => {
                        this.scrollY = window.scrollY;
                    });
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
                         class="absolute inset-0 w-full h-full">
                        
                        <!-- Ken Burns Zoom + Scroll Parallax Image Effect -->
                        <img src="{{ (strpos($banner->image, 'http') === 0 || strpos($banner->image, 'uploads') === 0) ? asset($banner->image) : asset($banner->image) }}" 
                             alt="{{ $banner->title }}" 
                             class="absolute w-full h-[130%] object-cover transform transition-transform duration-[5000ms] ease-out"
                             :style="'top: calc(-15% + ' + (scrollY * 0.15) + 'px)'"
                             :class="activeSlide === {{ $index }} ? 'scale-105' : 'scale-100'">
                        
                        <!-- Dark overlay + gradient overlay (55% opacity) -->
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

            <!-- Previous Control Button -->
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-slate-900/60 hover:bg-slate-900 border border-white/10 hover:border-purple-500/50 flex items-center justify-center text-slate-300 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
            </button>

            <!-- Next Control Button -->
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

    <!-- Fallback / Query Logic to populate activeMelas variables if DB is empty -->
    @php
        $displayMelas = $activeMelas->isEmpty() ? collect([
            (object)[
                'id' => 1,
                'mela_name' => 'Mumbai BKC Grand Carnival',
                'location' => 'MMRDA Grounds, BKC, Mumbai',
                'start_date' => date('Y-m-d'),
                'end_date' => date('Y-m-d', strtotime('+20 days')),
                'organizer_phone' => '+91 99887 76655',
                'description' => 'Experience the biggest funfair of the season with giant wheels, mouth-watering street food stalls, exciting games and live DJ events.',
                'chakdoles' => collect([
                    (object)['id' => 101, 'ride_name' => 'Sky-High Giant Wheel', 'image' => 'chakdole_ride.png', 'ticket_price' => 80.00, 'waiting_time' => '15 Min', 'status' => 1, 'category' => 'Family Thrill', 'description' => 'Enjoy breathtaking panoramic views from 150 feet high inside our modern safe cabins.'],
                    (object)['id' => 102, 'ride_name' => 'Dragon Coaster Express', 'image' => 'dragon_coaster.png', 'ticket_price' => 60.00, 'waiting_time' => '25 Min', 'status' => 1, 'category' => 'Extreme Thrill', 'description' => 'High-speed dragon roller coaster with vertical drops and swift gravity-defying curves.'],
                    (object)['id' => 103, 'ride_name' => 'Vortex Breakdance', 'image' => 'pirate_ship.png', 'ticket_price' => 100.00, 'waiting_time' => '10 Min', 'status' => 1, 'category' => 'Thrill', 'description' => 'Dynamic spinning carriages rotating on three independent axes for maximum fun.'],
                ]),
                'shops' => collect([
                    (object)['shop_name' => 'Delhi Chaat House', 'shop_type' => 'Food Stall', 'vendor_name' => 'Rajesh Gupta'],
                    (object)['shop_name' => 'Balloon Shooting Challenge', 'shop_type' => 'Game Stall', 'vendor_name' => 'Vikram Singh'],
                ]),
                'crowd_level' => '85%',
                'vendor_occupancy' => '95%',
                'ticket_sales' => '1,420 Today',
                'revenue' => '₹1.15 Lakhs',
                'ride_status' => '5/5 Active'
            ],
            (object)[
                'id' => 2,
                'mela_name' => 'Pune Dussehra Utsav',
                'location' => 'SSPMS Ground, Shivajinagar, Pune',
                'start_date' => date('Y-m-d'),
                'end_date' => date('Y-m-d', strtotime('+10 days')),
                'organizer_phone' => '+91 88776 65544',
                'description' => 'A traditional and vibrant Dussehra celebration featuring Maharashtrian cultural expos, large rides arena, and food bazaars.',
                'chakdoles' => collect([
                    (object)['id' => 201, 'ride_name' => 'Pune Colossal Wheel', 'image' => 'chakdole_ride.png', 'ticket_price' => 70.00, 'waiting_time' => '8 Min', 'status' => 1, 'category' => 'Family Thrill', 'description' => 'Historic colossal ferris wheel ride overlooking Pune s SSPMS festival arena.'],
                    (object)['id' => 202, 'ride_name' => 'Caterpillar Kids Train', 'image' => 'bumper_cars.png', 'ticket_price' => 40.00, 'waiting_time' => '5 Min', 'status' => 1, 'category' => 'Kids', 'description' => 'Gentle caterpillar themed miniature train ride, completely safe and enjoyable for children.'],
                ]),
                'shops' => collect([
                    (object)['shop_name' => 'Puneri Misal Center', 'shop_type' => 'Food Stall', 'vendor_name' => 'Sudhir Joshi'],
                ]),
                'crowd_level' => '62%',
                'vendor_occupancy' => '88%',
                'ticket_sales' => '940 Today',
                'revenue' => '₹65,000 Today',
                'ride_status' => '4/5 Active'
            ],
            (object)[
                'id' => 3,
                'mela_name' => 'Delhi Winter Wonderland',
                'location' => 'Pragati Maidan, New Delhi',
                'start_date' => date('Y-m-d', strtotime('+5 days')),
                'end_date' => date('Y-m-d', strtotime('+40 days')),
                'organizer_phone' => '+91 77665 54433',
                'description' => 'Magical winter fairground with winter handicrafts expo, laser sound and lights shows, snow theme bumper cars and kids rides.',
                'chakdoles' => collect([
                    (object)['id' => 301, 'ride_name' => 'Bumper Cars', 'image' => 'bumper_cars.png', 'ticket_price' => 80.00, 'waiting_time' => '5 Min', 'status' => 1, 'category' => 'Kids', 'description' => 'Gentle caterpillar themed miniature train ride, completely safe and enjoyable for children.'],
                    (object)['id' => 302, 'ride_name' => 'Haunted House', 'image' => 'haunted_house.png', 'ticket_price' => 100.00, 'waiting_time' => '20 Min', 'status' => 1, 'category' => 'Spooky', 'description' => 'A dark walkthrough attraction featuring holographic ghosts and jump scares.'],
                ]),
                'shops' => collect([
                    (object)['shop_name' => 'Winter Crafts Bazaar', 'shop_type' => 'Shopping Stall', 'vendor_name' => 'Amit Khanna'],
                ]),
                'crowd_level' => '15% (Early)',
                'vendor_occupancy' => '78%',
                'ticket_sales' => 'Pre-booked 450',
                'revenue' => '₹45,000 Booking',
                'ride_status' => '2/5 Setup'
            ]
        ]) : $activeMelas;
    @endphp

    <!-- INTERACTIVE CARNIVAL EXPLORER -->
    <section id="active-melas" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-left mb-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Fairground Explorer</span>
            <h2 class="text-3xl sm:text-4xl font-black text-white font-display">Interactive Carnival Explorer</h2>
            <p class="text-slate-400 mt-2 max-w-xl">Compare live carnivals, verify crowd stats, vendor listings and detailed metrics in a side-by-side terminal format.</p>
        </div>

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
                    <div x-show="activeMelaTab == {{ $mela->id }}" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="glass-card p-8 rounded-3xl text-left h-full flex flex-col justify-between">
                        
                        <div>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/5 mb-6">
                                <div>
                                    <h3 class="text-2xl font-black text-white font-display">{{ $mela->mela_name }}</h3>
                                    <p class="text-xs text-slate-400 mt-1 uppercase tracking-wider font-semibold">Organizer Hotline: <span class="text-cyan-400">{{ $mela->organizer_phone ?? '+91 99887 76655' }}</span></p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-slate-400 block font-medium">Fairground GPS Node</span>
                                    <span class="text-sm font-bold text-purple-400">{{ $mela->location }}</span>
                                </div>
                            </div>

                            <p class="text-sm text-slate-400 mb-8 leading-relaxed">{{ $mela->description }}</p>

                            <!-- Detailed ERP Metrics -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                                <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Crowd Level</span>
                                    <span class="text-lg font-bold text-cyan-400">{{ $mela->crowd_level ?? '85%' }}</span>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Vendor Occupancy</span>
                                    <span class="text-lg font-bold text-purple-400">{{ $mela->vendor_occupancy ?? '95%' }}</span>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5 col-span-2 sm:col-span-1">
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Live Ticket Sales</span>
                                    <span class="text-lg font-bold text-emerald-400">{{ $mela->ticket_sales ?? '1,420 Today' }}</span>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Real-Time Revenue</span>
                                    <span class="text-lg font-bold text-white">{{ $mela->revenue ?? '₹1.15L Today' }}</span>
                                </div>
                                <div class="p-4 rounded-xl bg-slate-900/30 border border-white/5">
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block font-semibold">Ride Status</span>
                                    <span class="text-lg font-bold text-pink-400">{{ $mela->ride_status ?? '5/5 Running' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <span class="text-xs text-slate-400 flex items-center gap-2"><i class="fa-solid fa-shield-halved text-emerald-400"></i> Encrypted security tracking activated.</span>
                            <a href="#booking-terminal" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold text-white bg-purple-600 hover:bg-purple-500 transition-all text-center">
                                Select in Booking Terminal &rarr;
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SMART TICKET BOOKING TERMINAL -->
    <section id="booking-terminal" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5 bg-slate-950/20">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Gate Pass Issuance</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">Smart Ticket Booking Terminal</h2>
            <p class="text-slate-400">Book entry passes, select adventure rides, customize visitor count and generate digital ticket passes in real-time.</p>
        </div>

        <div class="max-w-4xl mx-auto glass-card rounded-3xl p-6 sm:p-10 relative overflow-hidden" x-data="ticketBooking">
            <div class="absolute -right-32 -bottom-32 w-64 h-64 bg-purple-600/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="grid md:grid-cols-12 gap-8 text-left">
                <!-- Left: Forms (Step 1) -->
                <div class="md:col-span-7 space-y-6" x-show="step === 1">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">1. Select Carnival Fairground</label>
                        <select x-model="bookingMelaId" @change="selectedRides = []" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                            @foreach($displayMelas as $mela)
                                <option value="{{ $mela->id }}">{{ $mela->mela_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">2. Booking Date</label>
                            <input type="date" x-model="bookingDate" min="{{ date('Y-m-d') }}" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">3. Mobile Number</label>
                            <input type="tel" x-model="visitorMobile" placeholder="e.g. 9876543210" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">4. Full Name of Visitor</label>
                            <input type="text" x-model="visitorName" placeholder="Rajesh Kumar" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Visitors Count</label>
                            <input type="number" x-model.number="visitorCount" min="1" max="10" class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">5. Customize Ride Tickets (Optional)</label>
                        <div class="space-y-2 max-h-[160px] overflow-y-auto pr-2">
                            <template x-if="melaRides.length === 0">
                                <p class="text-xs text-slate-500 italic py-2">No special ride tickets registered for this carnival.</p>
                            </template>
                            
                            <template x-for="ride in melaRides" :key="ride.id">
                                <label class="flex items-center justify-between p-3 rounded-xl bg-[#050816] border border-white/5 hover:border-purple-500/20 cursor-pointer transition-colors">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" :value="ride.id" x-model="selectedRides" class="h-4.5 w-4.5 rounded border-white/10 text-purple-600 focus:ring-purple-500/20 focus:ring-offset-[#050816] bg-[#050816]">
                                        <span class="text-sm font-bold text-white" x-text="ride.ride_name"></span>
                                    </div>
                                    <span class="text-xs font-bold text-cyan-400">₹<span x-text="parseFloat(ride.ticket_price).toFixed(2)"></span></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Left: UPI Payment Verification (Step 2) -->
                <div class="md:col-span-7 space-y-6" x-show="step === 2" x-cloak>
                    <div class="pb-3 border-b border-white/10">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-qrcode text-purple-400"></i> UPI Payment Verification
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">Please scan the QR code to make payment, then upload your transaction receipt details.</p>
                    </div>

                    <!-- UPI QR Card -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 p-5 rounded-2xl bg-slate-950 border border-white/5">
                        <div class="p-2.5 bg-white rounded-xl shadow-md border border-white/10">
                            <!-- Dynamic QR Code pointing to UPI payment link -->
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent('upi://pay?pa=' + adminUpiId + '&pn=MelaFest%20ERP&am=' + calculatedTotal + '&cu=INR')" class="w-32 h-32" alt="UPI QR Code">
                        </div>
                        <div class="space-y-2 text-left flex-1">
                            <p class="text-xs font-bold text-white uppercase tracking-widest">Payable Total: <span class="text-emerald-400 text-sm font-extrabold" x-text="'₹' + parseFloat(calculatedTotal).toFixed(2)"></span></p>
                            <p class="text-xs text-slate-300">Scan using GPay, PhonePe, Paytm or any UPI application.</p>
                            <div class="pt-2">
                                <span class="text-[10px] text-slate-500 uppercase font-semibold block">Merchant UPI ID</span>
                                <span class="text-xs font-mono text-purple-300 font-bold" x-text="adminUpiId"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment inputs -->
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5 text-left">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Transaction UTR / ID</label>
                            <input type="text" x-model="transactionId" placeholder="12-digit UTR ID e.g. 6172..." class="w-full bg-[#050816] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        <div class="space-y-1.5 text-left">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Screenshot Proof</label>
                            <input type="file" id="payment_screenshot_input" @change="handleFileChange" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-purple-400 hover:file:bg-slate-700 cursor-pointer">
                        </div>
                    </div>

                    <!-- Screenshot Preview -->
                    <template x-if="paymentScreenshotPreview">
                        <div class="p-3 rounded-2xl bg-slate-950 border border-white/5 flex items-center gap-4 text-left">
                            <div class="h-16 w-24 overflow-hidden rounded-lg border border-white/10 bg-slate-900">
                                <img :src="paymentScreenshotPreview" class="h-full w-full object-cover">
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-bold text-white">Receipt Preview</p>
                                <p class="text-[10px] text-slate-500 mt-0.5" x-text="paymentScreenshot ? paymentScreenshot.name : ''"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Right: Billing & Submission -->
                <div class="md:col-span-5 flex flex-col justify-between bg-slate-900/40 border border-white/5 rounded-2xl p-6">
                    <div>
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-white/5">
                            <i class="fa-solid fa-receipt text-purple-400"></i>
                            <h3 class="text-xs font-bold text-white uppercase tracking-widest">Pricing Summary</h3>
                        </div>

                        <div class="space-y-3 text-xs text-slate-300">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Entry Ticket (x<span x-text="visitorCount"></span>)</span>
                                <span class="font-bold text-white">₹<span x-text="parseFloat(basePrice * visitorCount).toFixed(2)"></span></span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-slate-400">Ride Addon Tickets</span>
                                <span class="font-bold text-cyan-400">+₹<span x-text="parseFloat(calculatedTotal - (basePrice * visitorCount)).toFixed(2)"></span></span>
                            </div>

                            <div class="border-t border-white/5 my-2"></div>
                            
                            <div class="flex justify-between text-base font-extrabold text-white">
                                <span>Total Billing</span>
                                <span class="text-emerald-400">₹<span x-text="parseFloat(calculatedTotal).toFixed(2)"></span></span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <!-- Step 1 Button: Proceed to Payment -->
                        <button x-show="step === 1" @click="goToPayment" class="w-full py-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 shadow-lg shadow-purple-600/10 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-credit-card text-base"></i>
                            <span>Proceed to Payment</span>
                        </button>

                        <!-- Step 2 Buttons: Submit / Go Back -->
                        <div x-show="step === 2" class="space-y-3" x-cloak>
                            <button @click="submitBooking" :disabled="submitLoading" class="w-full py-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/10 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                                <template x-if="submitLoading">
                                    <i class="fa-solid fa-circle-notch animate-spin text-base"></i>
                                </template>
                                <template x-if="!submitLoading">
                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                </template>
                                <span x-text="submitLoading ? 'Submitting payment proof...' : 'Confirm Payment & Book'"></span>
                            </button>
                            
                            <button @click="goBack" class="w-full py-3 rounded-xl text-xs font-bold text-slate-400 hover:text-white bg-slate-950 border border-white/5 hover:border-white/10 transition-colors">
                                <i class="fa-solid fa-arrow-left mr-1.5"></i> Edit Booking Details
                            </button>
                        </div>

                        <p class="text-[10px] text-slate-500 text-center">Standard T&C apply. Digital tickets feature custom encrypted QR barcodes verification at gates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Query Fallback for Rides Section -->
    @php
        $allRides = $displayMelas->flatMap(function($mela) {
            return $mela->chakdoles;
        });

        // Ensure unique rides in display list
        $allRides = $allRides->unique('ride_name');
    @endphp

    <!-- RIDES SECTION (Dynamic Cards from Database, wait times, zoom and neon border glow) -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Thrill Attractions</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">Premium Amusement Rides</h2>
            <p class="text-slate-400">Check queue timings, operation schedules and ticket pricing details for the top rides spinning under MelaFest ERP monitoring.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($allRides as $ride)
                <div class="glass-card rounded-[24px] overflow-hidden hover:border-purple-500/30 transition-all duration-300 group text-left relative flex flex-col justify-between">
                    <div>
                        <!-- Large Premium Image with Hover Zoom -->
                        <div class="h-[240px] overflow-hidden relative">
                            <img src="{{ (strpos($ride->image, 'http') === 0 || strpos($ride->image, 'uploads') === 0) ? asset($ride->image) : asset($ride->image) }}" 
                                 alt="{{ $ride->ride_name }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            
                            <!-- Live Status Badge -->
                            <span class="absolute top-4 right-4 text-[10px] font-bold bg-purple-600 text-white px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1 animate-pulse"></span>
                                {{ $ride->status ? 'SPINNING' : 'MAINTENANCE' }}
                            </span>

                            <!-- Category Badge -->
                            <span class="absolute bottom-4 left-4 text-[10px] font-bold bg-slate-950/80 text-cyan-400 px-3 py-1.5 rounded-full uppercase tracking-wider border border-cyan-500/20 shadow-md">
                                {{ $ride->category ?? $ride->ride_type ?? 'Thrill Attraction' }}
                            </span>
                        </div>

                        <!-- Card details -->
                        <div class="p-6 space-y-3">
                            <h3 class="text-xl font-bold text-white font-display">{{ $ride->ride_name }}</h3>
                            <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed min-h-[32px]">{{ $ride->description ?? 'Enjoy premium thrill and family entertainment ride supervised under MelaFest ERP.' }}</p>
                            
                            <div class="grid grid-cols-2 gap-4 border-y border-white/5 py-4 my-2">
                                <div>
                                    <span class="text-[10px] text-slate-500 uppercase block font-semibold">Queue time</span>
                                    <span class="text-sm font-bold text-slate-300">
                                        <i class="fa-regular fa-clock text-purple-400 mr-1"></i> 
                                        {{ $ride->waiting_time ?? '10 Min' }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-500 uppercase block font-semibold">Ticket rate</span>
                                    <span class="text-sm font-bold text-emerald-400">₹{{ number_format($ride->ticket_price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Book Button with neon-style hover glow -->
                    <div class="px-6 pb-6 pt-2">
                        <a href="#booking-terminal" class="w-full inline-block py-3 rounded-xl bg-slate-900 border border-white/10 hover:border-purple-500/30 text-center font-bold text-xs text-slate-300 hover:text-white transition-all uppercase tracking-wider">
                            Book Ride Now
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- PARKING MODULE -->
    <section id="parking-calculator" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-5 text-left">
                <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Gate Intelligence</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-6">AI Smart Parking Module</h2>
                <p class="text-slate-400 mb-8 leading-relaxed font-medium">
                    State-of-the-art smart parking estimator. We support ANPR (Automatic Number Plate Recognition) logs, dynamic vehicle load calculators and barrier API logs.
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-sm"><i class="fa-solid fa-microchip"></i></div>
                        <span class="text-sm text-slate-300 font-semibold">ANPR scanner node compatibility</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-sm"><i class="fa-solid fa-qrcode"></i></div>
                        <span class="text-sm text-slate-300 font-semibold">Smart exit check QR system</span>
                    </div>
                </div>
            </div>

            <!-- Right Calculator with Neon UI -->
            <div class="lg:col-span-7 glass-card rounded-3xl p-8" x-data="{
                vehicleType: 'bike',
                hours: 2,
                bikeRate: {{ $parkingBikePrice }},
                carRate: {{ $parkingCarPrice }},
                heavyRate: 100,
                spotsAvailable: 42,
                get currentRate() {
                    if (this.vehicleType === 'bike') return this.bikeRate;
                    if (this.vehicleType === 'car') return this.carRate;
                    return this.heavyRate;
                },
                get totalCost() {
                    return this.currentRate * this.hours;
                }
            }">
                <div class="flex items-center justify-between pb-6 border-b border-white/5 mb-6">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2 font-display">
                        <i class="fa-solid fa-square-parking text-purple-400"></i> Rate Estimator
                    </h3>
                    <span class="text-xs bg-emerald-500/10 text-emerald-400 font-bold px-3.5 py-1 rounded-full border border-emerald-500/20 flex items-center gap-1.5 animate-pulse">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span x-text="spotsAvailable"></span> Slots Available
                    </span>
                </div>

                <div class="space-y-6 text-left">
                    <!-- Vehicle Selectors -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Choose Vehicle Type</label>
                        <div class="grid grid-cols-3 gap-3">
                            <button @click="vehicleType = 'bike'" :class="vehicleType === 'bike' ? 'border-purple-500 bg-purple-950/15 text-purple-400 shadow-[0_0_15px_rgba(139,92,246,0.15)]' : 'border-white/5 text-slate-300 bg-slate-900/20'" class="p-4 rounded-xl border text-center font-bold text-sm transition-all flex flex-col items-center justify-center gap-2">
                                <i class="fa-solid fa-motorcycle text-xl"></i>
                                <span>Two Wheeler</span>
                            </button>
                            <button @click="vehicleType = 'car'" :class="vehicleType === 'car' ? 'border-purple-500 bg-purple-950/15 text-purple-400 shadow-[0_0_15px_rgba(139,92,246,0.15)]' : 'border-white/5 text-slate-300 bg-slate-900/20'" class="p-4 rounded-xl border text-center font-bold text-sm transition-all flex flex-col items-center justify-center gap-2">
                                <i class="fa-solid fa-car text-xl"></i>
                                <span>Four Wheeler</span>
                            </button>
                            <button @click="vehicleType = 'heavy'" :class="vehicleType === 'heavy' ? 'border-purple-500 bg-purple-950/15 text-purple-400 shadow-[0_0_15px_rgba(139,92,246,0.15)]' : 'border-white/5 text-slate-300 bg-slate-900/20'" class="p-4 rounded-xl border text-center font-bold text-sm transition-all flex flex-col items-center justify-center gap-2">
                                <i class="fa-solid fa-bus text-xl"></i>
                                <span>Heavy Vehicle</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hours Slider -->
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">
                            <span>Parking Duration</span>
                            <span class="text-purple-400 font-extrabold"><span x-text="hours"></span> Hours</span>
                        </div>
                        <input type="range" x-model="hours" min="1" max="24" class="w-full h-1.5 bg-[#050816] rounded-lg appearance-none cursor-pointer accent-purple-500">
                    </div>

                    <!-- Summary Display -->
                    <div class="p-5 rounded-2xl bg-slate-900/40 border border-white/5 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">Hourly Base Rate</span>
                            <span class="text-sm font-bold text-white">₹<span x-text="currentRate"></span> / hour</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-400 block font-medium">Estimated cost</span>
                            <span class="text-2xl font-black text-emerald-400">₹<span x-text="totalCost.toFixed(2)"></span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ANALYTICS SECTION -->
    <section id="analytics-section" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5 bg-slate-950/10">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Live Cloud Monitoring</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">MelaFest ERP Live Analytics</h2>
            <p class="text-slate-400 font-medium">Monitor real-time revenue velocity, visitor statistics, crowd density graphs, and peak hour predictions.</p>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Left Chart -->
            <div class="lg:col-span-8 glass-card p-6 sm:p-8 rounded-3xl text-left">
                <div class="flex items-center justify-between pb-4 border-b border-white/5 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-white font-display"><i class="fa-solid fa-chart-area text-purple-400 mr-2"></i>Ticketing Revenue trends</h3>
                        <p class="text-xs text-slate-400">Sales aggregated in real-time across POS entry gates and ride kiosks</p>
                    </div>
                    <span class="text-xs bg-purple-500/10 text-purple-400 font-bold px-2.5 py-1 rounded-full border border-purple-500/20">Live Sync</span>
                </div>
                <!-- ApexChart Container -->
                <div id="apexRevenueChart" class="w-full"></div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-6">
                <!-- Radial Bar Chart for Crowd Occupancy -->
                <div class="glass-card p-6 rounded-3xl text-left flex-1">
                    <h3 class="text-base font-bold text-white mb-4 font-display"><i class="fa-solid fa-users-rays text-cyan-400 mr-2"></i>Live Crowd Density</h3>
                    <div id="apexCrowdRadialChart" class="w-full"></div>
                </div>

                <!-- KPI checklist -->
                <div class="glass-card p-6 rounded-3xl text-left space-y-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-hourglass-half text-purple-400 mr-1.5"></i>Avg Ride Queue</span>
                        <span class="font-bold text-white">12 Mins</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-clock text-cyan-400 mr-1.5"></i>Peak Hours Prediction</span>
                        <span class="font-bold text-white">06:00 PM - 10:00 PM</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400"><i class="fa-solid fa-cash-register text-pink-400 mr-1.5"></i>POS Active Node Ticker</span>
                        <span class="font-bold text-emerald-400">98% Active</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Testimonials</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display mb-4">Trusted by Industry Experts</h2>
            <p class="text-slate-400 font-medium">Feedback from leading festival coordinators, stall owners, and visitors.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Review 1 -->
            <div class="glass-card p-8 rounded-3xl text-left flex flex-col justify-between hover:border-purple-500/20 transition-all duration-300">
                <p class="text-sm text-slate-300 leading-relaxed italic">
                    "MelaFest transformed how we manage ticketing and vendor stalls at the Dussehra Carnival. The real-time visitor logs and dashboard made gates management incredibly smooth."
                </p>
                <div class="mt-8 flex items-center gap-3 pt-6 border-t border-white/5">
                    <div class="h-10 w-10 rounded-full bg-purple-500/10 text-purple-400 flex items-center justify-center text-sm font-bold border border-purple-500/20">
                        SB
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white font-display">Sanjay Bhandari</h4>
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Chief Fair Coordinator</span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="glass-card p-8 rounded-3xl text-left flex flex-col justify-between hover:border-cyan-500/20 transition-all duration-300">
                <p class="text-sm text-slate-300 leading-relaxed italic">
                    "Online ride booking wizard is amazing! We booked ride tickets and entry passes for BKC Grand Carnival within seconds. Vintage-styled barcode ticket pass printable feature is super cool!"
                </p>
                <div class="mt-8 flex items-center gap-3 pt-6 border-t border-white/5">
                    <div class="h-10 w-10 rounded-full bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-sm font-bold border border-cyan-500/20">
                        AS
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white font-display">Ananya Sharma</h4>
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Verified Visitor</span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="glass-card p-8 rounded-3xl text-left flex flex-col justify-between hover:border-pink-500/20 transition-all duration-300">
                <p class="text-sm text-slate-300 leading-relaxed italic">
                    "Being a food stall vendor at local carnivals used to be chaotic. The POS transaction logs and vendor dashboard provided by Mela ERP let us manage daily payouts with absolute ease."
                </p>
                <div class="mt-8 flex items-center gap-3 pt-6 border-t border-white/5">
                    <div class="h-10 w-10 rounded-full bg-pink-500/10 text-pink-400 flex items-center justify-center text-sm font-bold border border-pink-500/20">
                        RP
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white font-display">Ramesh Patel</h4>
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Stall Owner & Vendor</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="max-w-4xl mx-auto px-6 py-24 border-t border-white/5">
        <div class="text-center mb-16">
            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest block mb-2">Gate Guidelines</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-display">Frequently Asked Questions</h2>
        </div>

        <div class="space-y-4 text-left" x-data="{ activeFaq: null }">
            <!-- FAQ 1 -->
            <div class="glass-card rounded-2xl overflow-hidden transition-all" :class="activeFaq === 1 ? 'border-purple-500/20' : 'border-white/5'">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-6 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-white text-sm sm:text-base">How does the digital ticket verification check work at the gates?</span>
                    <i class="fa-solid fa-chevron-down text-purple-400 transition-transform duration-300" :class="activeFaq === 1 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 1" x-collapse class="px-6 pb-6 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-white/5 pt-4">
                    Once you confirm your online booking, a digital ticket containing a secure, transaction-specific QR barcode will generate. Gate operators will scan this barcode via their mobile POS scanner at the entry terminal to verify authorization instantly.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="glass-card rounded-2xl overflow-hidden transition-all" :class="activeFaq === 2 ? 'border-purple-500/20' : 'border-white/5'">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-6 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-white text-sm sm:text-base">Are ticket bookings refundable in case of rains or schedules updates?</span>
                    <i class="fa-solid fa-chevron-down text-purple-400 transition-transform duration-300" :class="activeFaq === 2 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="activeFaq === 2" x-collapse class="px-6 pb-6 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-white/5 pt-4">
                    Yes. Ticket holders will receive full automatic refunds if the organizers cancel or update timings due to extreme weather condition. If you wish to reschedule voluntarily, you can process it through our support desk using your digital receipt transaction ID.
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

    <!-- FOOTER -->
    <footer class="bg-slate-950 border-t border-white/5 py-16 text-slate-400 text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-12 gap-10">
            <!-- Left Info -->
            <div class="md:col-span-5 text-left space-y-4">
                <a href="#" class="flex items-center gap-2">
                    <svg class="h-8 w-8 mr-1.5" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="16" cy="14" r="8" stroke="url(#logo-grad)" stroke-width="2" stroke-dasharray="2, 2" class="animate-spin-slow origin-center"/>
                        <circle cx="16" cy="14" r="4" stroke="url(#logo-grad)" stroke-width="1.5"/>
                        <path d="M4 22 C4 22 8 22 8 24 C8 26 4 26 4 26 H28 C28 26 24 26 24 24 C24 22 28 22 28 22 V28 H4 V22 Z" fill="url(#logo-grad)" opacity="0.85"/>
                    </svg>
                    <span class="text-xl font-bold tracking-tight text-white font-display">MelaFest ERP</span>
                </a>
                <p class="max-w-sm text-slate-500 mt-2">
                    Advanced Operations Management & Ticketing platform tailored for modern carnival organizers, local fairs, and amusement parks.
                </p>
                <div class="flex gap-4 pt-2">
                    <a href="https://github.com/abdulahad-mansuri" target="_blank" class="h-9 w-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-300 hover:text-purple-400 transition-colors"><i class="fa-brands fa-github text-base"></i></a>
                    <a href="https://linkedin.com/in/abdulahad-mansuri" target="_blank" class="h-9 w-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-300 hover:text-purple-400 transition-colors"><i class="fa-brands fa-linkedin-in text-base"></i></a>
                </div>
            </div>

            <!-- Middle Links -->
            <div class="md:col-span-3 text-left space-y-3">
                <h4 class="text-xs font-bold text-white uppercase tracking-wider">Features</h4>
                <ul class="space-y-2 text-slate-500 font-medium">
                    <li><a href="#active-melas" class="hover:text-purple-400 transition-colors">Carnival Schedules</a></li>
                    <li><a href="#booking-terminal" class="hover:text-purple-400 transition-colors">QR Ticket Booking</a></li>
                    <li><a href="#parking-calculator" class="hover:text-purple-400 transition-colors">Parking Calculator</a></li>
                    <li><a href="#analytics-section" class="hover:text-purple-400 transition-colors">Apex Live Insights</a></li>
                </ul>
            </div>

            <!-- Newsletter Signup -->
            <div class="md:col-span-4 text-left space-y-4">
                <h4 class="text-xs font-bold text-white uppercase tracking-wider">Join Newsletter</h4>
                <p class="text-slate-500">Subscribe for early alerts on upcoming city carnivals, vendor discounts and gate policy updates.</p>
                <form @submit.prevent="Swal.fire('Subscribed!', 'Thank you for joining our newsletter list.', 'success')" class="flex gap-2">
                    <input type="email" placeholder="e.g. rajesh@gmail.com" required class="flex-1 bg-[#050816] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-purple-500 transition-colors">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold transition-all text-xs">Join</button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-12 mt-12 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-4 text-slate-600 text-xs">
            <div>
                <p>&copy; {{ date('Y') }} Mela ERP. All Rights Reserved.</p>
                <p class="mt-1">Developed by <a href="https://abdulahad-mansuri.github.io/abdulahad-portfolio/" target="_blank" class="hover:text-cyan-400 transition-colors font-medium">Abdulahad Mansuri</a></p>
            </div>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-400 transition-colors">Privacy Policy</a>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-800 self-center"></span>
                <a href="#" class="hover:text-slate-400 transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- Alpine.js Ticket Tracking Modal -->
    <div x-data="ticketTracking" 
         x-show="showModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
         x-transition
         style="display: none;"
         x-cloak>
         
         <div class="relative max-w-lg w-full glass-card rounded-3xl overflow-hidden shadow-2xl p-6 border border-white/10" @click.away="closeModal()">
             <!-- Header -->
             <div class="flex items-center justify-between pb-3 border-b border-white/10 mb-5">
                 <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                     <i class="fa-solid fa-magnifying-glass text-cyan-400"></i> Track Ticket Verification
                 </h3>
                 <button @click="closeModal()" class="text-slate-400 hover:text-white text-lg">
                     <i class="fa-solid fa-xmark"></i>
                 </button>
             </div>

             <!-- Search Fields -->
             <div class="space-y-4" x-show="!resultDetails">
                 <p class="text-xs text-slate-400">Enter your Booking ID and the registered mobile number to check the verification status of your payment proof.</p>
                 <div class="space-y-1.5 text-left">
                     <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Booking ID</label>
                     <input type="text" x-model="searchBookingId" placeholder="e.g. BKG-20260617-XXXX" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none focus:ring-0">
                 </div>
                 <div class="space-y-1.5 text-left">
                     <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Mobile Number</label>
                     <input type="tel" x-model="searchMobile" placeholder="e.g. 9876543210" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none focus:ring-0">
                 </div>
                 <button @click="trackBooking()" :disabled="loading" class="w-full py-3 mt-2 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 shadow-lg shadow-cyan-500/10 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                     <template x-if="loading">
                         <i class="fa-solid fa-circle-notch animate-spin text-base"></i>
                     </template>
                     <span x-text="loading ? 'Searching...' : 'Track Ticket'"></span>
                 </button>
             </div>

             <!-- Results view -->
             <div class="space-y-4 text-left" x-show="resultDetails" x-cloak>
                 <!-- Status Banner -->
                 <div class="p-4 rounded-xl border flex items-start gap-3"
                      :class="{
                          'bg-indigo-500/10 border-indigo-500/20 text-indigo-400': status === 'pending',
                          'bg-emerald-500/10 border-emerald-500/20 text-emerald-400': status === 'approved',
                          'bg-rose-500/10 border-rose-500/20 text-rose-400': status === 'rejected'
                      }">
                      <div class="mt-0.5">
                          <template x-if="status === 'pending'">
                              <i class="fa-solid fa-circle-notch animate-spin text-lg"></i>
                          </template>
                          <template x-if="status === 'approved'">
                              <i class="fa-solid fa-circle-check text-lg"></i>
                          </template>
                          <template x-if="status === 'rejected'">
                              <i class="fa-solid fa-circle-xmark text-lg"></i>
                          </template>
                      </div>
                      <div>
                          <h4 class="font-bold text-sm uppercase tracking-wider" x-text="'Verification: ' + status.toUpperCase()"></h4>
                          <p class="text-xs text-slate-300 mt-1 leading-relaxed" x-text="statusMessage"></p>
                      </div>
                 </div>

                 <!-- Approved Digital Ticket Layout -->
                 <template x-if="status === 'approved' && resultDetails">
                     <div id="digital-ticket-container" class="ticket-cutout relative bg-[#0b1329] border border-white/10 p-5 rounded-xl shadow-inner mb-4 overflow-hidden">
                         <div class="text-center border-b border-dashed border-white/10 pb-3 mb-3">
                             <p class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold">MelaFest Digital Entry Ticket</p>
                             <p class="text-sm font-bold text-cyan-400 mt-0.5" x-text="resultDetails.mela_name"></p>
                         </div>

                         <div class="space-y-2.5 text-xs text-slate-300">
                             <div class="flex justify-between">
                                 <span class="text-slate-500">Visitor Name</span>
                                 <span class="font-bold text-white" x-text="resultDetails.visitor_name"></span>
                             </div>
                             <div class="flex justify-between">
                                 <span class="text-slate-500">Ticket Number</span>
                                 <span class="font-mono font-bold text-purple-300" x-text="resultDetails.entry_ticket"></span>
                             </div>
                             <div class="flex justify-between">
                                 <span class="text-slate-500">Booking Date</span>
                                 <span class="font-semibold text-white" x-text="resultDetails.date"></span>
                             </div>
                             <div class="flex justify-between">
                                 <span class="text-slate-500">Mobile Line</span>
                                 <span class="font-semibold" x-text="resultDetails.mobile"></span>
                             </div>
                             <div class="flex justify-between">
                                 <span class="text-slate-500">Transaction UTR</span>
                                 <span class="font-mono text-slate-400" x-text="resultDetails.transaction_id"></span>
                             </div>
                         </div>

                         <div class="my-4 border-t border-dashed border-white/10"></div>

                         <div class="space-y-1.5">
                             <h4 class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider mb-2">Billing Summary</h4>
                             <div class="flex justify-between text-xs text-slate-300 py-1 border-b border-white/5">
                                 <span>Entry Ticket Base</span>
                                 <span class="font-semibold">₹<span x-text="parseFloat(resultDetails.base_price).toFixed(2)"></span></span>
                             </div>
                             
                             <template x-for="ride in resultDetails.rides">
                                 <div class="flex justify-between text-xs text-slate-300 py-1 border-b border-white/5">
                                     <span x-text="ride.ride_name + ' Ticket'"></span>
                                     <span class="font-semibold" x-text="'₹' + parseFloat(ride.price).toFixed(2)"></span>
                                 </div>
                             </template>

                             <div class="flex justify-between text-sm font-extrabold text-emerald-400 pt-2.5">
                                 <span>Total Paid</span>
                                 <span x-text="'₹' + parseFloat(resultDetails.total_price).toFixed(2)"></span>
                             </div>
                         </div>

                         <div class="mt-6 flex flex-col items-center justify-center gap-1 opacity-75">
                             <div class="p-2 bg-white rounded-lg inline-block">
                                 <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' + encodeURIComponent('https://melaerp.rf.gd/track-booking?booking_id=' + searchBookingId + '&mobile=' + searchMobile)" class="w-24 h-24">
                             </div>
                             <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest mt-1" x-text="searchBookingId"></p>
                         </div>
                     </div>
                 </template>

                 <!-- Action buttons inside modal -->
                 <div class="flex gap-3 text-xs mt-4">
                     <template x-if="status === 'approved'">
                         <button @click="printTicket()" class="flex-1 py-2.5 rounded-lg bg-slate-950 text-slate-300 font-bold border border-white/10 hover:bg-slate-900 transition-colors"><i class="fa-solid fa-print mr-1.5"></i> Print Ticket</button>
                     </template>
                     <button @click="resetTracker()" class="flex-1 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold transition-all">Back to Search</button>
                 </div>
             </div>
         </div>
    </div>

    <!-- Alpine.js Ticket Booking & Tracking Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            // Ticket Booking Component
            Alpine.data('ticketBooking', () => ({
                step: 1,
                bookingMelaId: '{{ $displayMelas->first()->id ?? '' }}',
                bookingDate: '{{ date('Y-m-d') }}',
                visitorName: '',
                visitorMobile: '',
                visitorCount: 1,
                selectedRides: [],
                basePrice: {{ $ticketBasePrice }},
                submitLoading: false,
                transactionId: '',
                paymentScreenshot: null,
                paymentScreenshotPreview: null,
                adminUpiId: '{{ \App\Models\Setting::getValue('admin_upi_id', 'melafest@upi') }}',

                get melaRides() {
                    const melaList = @json($displayMelas);
                    const selected = melaList.find(m => m.id == this.bookingMelaId);
                    return selected ? selected.chakdoles : [];
                },

                get calculatedTotal() {
                    let total = this.basePrice * this.visitorCount;
                    this.selectedRides.forEach(rideId => {
                        const rideObj = this.melaRides.find(r => r.id == rideId);
                        if (rideObj) {
                            total += parseFloat(rideObj.ticket_price);
                        }
                    });
                    return total;
                },

                goToPayment() {
                    if (!this.bookingMelaId) {
                        Swal.fire('Error', 'Please select a mela!', 'error');
                        return;
                    }
                    if (!this.visitorName.trim()) {
                        Swal.fire('Error', 'Please enter visitor name!', 'error');
                        return;
                    }
                    if (!this.visitorMobile.trim()) {
                        Swal.fire('Error', 'Please enter mobile number!', 'error');
                        return;
                    }
                    if (this.visitorCount < 1) {
                        Swal.fire('Error', 'Visitor count must be at least 1!', 'error');
                        return;
                    }
                    this.step = 2;
                },

                goBack() {
                    this.step = 1;
                },

                handleFileChange(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.paymentScreenshot = file;
                        const reader = new FileReader();
                        reader.onload = (event) => {
                            this.paymentScreenshotPreview = event.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },

                resetForm() {
                    this.visitorName = '';
                    this.visitorMobile = '';
                    this.visitorCount = 1;
                    this.selectedRides = [];
                    this.transactionId = '';
                    this.paymentScreenshot = null;
                    this.paymentScreenshotPreview = null;
                    this.step = 1;
                    const fileInput = document.getElementById('payment_screenshot_input');
                    if (fileInput) fileInput.value = '';
                },

                submitBooking() {
                    if (!this.transactionId.trim()) {
                        Swal.fire('Error', 'Please enter UPI Transaction ID (UTR)!', 'error');
                        return;
                    }
                    if (!this.paymentScreenshot) {
                        Swal.fire('Error', 'Please upload a payment proof screenshot!', 'error');
                        return;
                    }

                    this.submitLoading = true;
                    
                    const formData = new FormData();
                    formData.append('mela_id', this.bookingMelaId);
                    formData.append('visitor_name', this.visitorName);
                    formData.append('mobile', this.visitorMobile);
                    formData.append('date', this.bookingDate);
                    formData.append('visitor_count', this.visitorCount);
                    formData.append('transaction_id', this.transactionId);
                    formData.append('payment_screenshot', this.paymentScreenshot);
                    
                    this.selectedRides.forEach((id, index) => {
                        formData.append(`ride_ids[${index}]`, id);
                    });

                    fetch('{{ route('public.book-ticket') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                        },
                        body: formData
                    })
                    .then(res => {
                        if (!res.ok) {
                            return res.json().then(err => { throw err; });
                        }
                        return res.json();
                    })
                    .then(data => {
                        this.submitLoading = false;
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Booking Submitted!',
                                html: `
                                    <div class='text-left p-1 space-y-3 text-sm'>
                                        <p class='text-slate-300'>Your payment proof has been successfully uploaded and is under verification.</p>
                                        <div class='bg-slate-950 p-4 rounded-xl border border-white/10 text-center font-mono'>
                                            <p class='text-xs text-slate-500 uppercase tracking-wider'>Your Booking ID</p>
                                            <p class='text-xl font-bold text-cyan-400 mt-1'>${data.booking_id}</p>
                                        </div>
                                        <p class='text-xs text-slate-400 leading-relaxed'><i class='fa-solid fa-circle-info text-purple-400 mr-1'></i> Keep this Booking ID safe. You can check the approval status anytime using the <strong>Track Ticket</strong> tool in the navigation menu. Once approved, you can print/download your digital ticket.</p>
                                    </div>
                                `,
                                showConfirmButton: true,
                                confirmButtonText: 'Done',
                                confirmButtonColor: '#8B5CF6',
                                background: '#050816',
                                color: '#f8fafc',
                                padding: '1.25rem',
                                border: '1px solid rgba(255,255,255,0.08)'
                            });
                            this.resetForm();
                        } else {
                            Swal.fire('Booking Failed', 'There was a validation or server error.', 'error');
                        }
                    })
                    .catch(err => {
                        this.submitLoading = false;
                        console.error(err);
                        let msg = 'An error occurred while booking. Please try again.';
                        if (err.errors) {
                            msg = Object.values(err.errors).flat().join('\n');
                        } else if (err.message) {
                            msg = err.message;
                        }
                        Swal.fire('Booking Failed', msg, 'error');
                    });
                }
            }));

            // Ticket Tracking Component
            Alpine.data('ticketTracking', () => ({
                showModal: false,
                searchBookingId: '',
                searchMobile: '',
                loading: false,
                status: '',
                statusMessage: '',
                resultDetails: null,

                init() {
                    window.addEventListener('open-tracking-modal', () => {
                        this.openModal();
                    });
                },

                openModal() {
                    this.showModal = true;
                    this.resetTracker();
                    this.searchBookingId = '';
                    this.searchMobile = '';
                },

                closeModal() {
                    this.showModal = false;
                },

                resetTracker() {
                    this.resultDetails = null;
                    this.status = '';
                    this.statusMessage = '';
                },

                trackBooking() {
                    if (!this.searchBookingId.trim()) {
                        Swal.fire('Error', 'Please enter Booking ID!', 'error');
                        return;
                    }
                    if (!this.searchMobile.trim()) {
                        Swal.fire('Error', 'Please enter Mobile Number!', 'error');
                        return;
                    }

                    this.loading = true;

                    fetch(`{{ route('public.track-booking') }}?booking_id=${encodeURIComponent(this.searchBookingId)}&mobile=${encodeURIComponent(this.searchMobile)}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            this.status = data.status;
                            this.resultDetails = data.booking_details;
                            
                            if (this.status === 'pending') {
                                this.statusMessage = `Your payment proof of ₹${parseFloat(data.booking_details.total_price).toFixed(2)} is under verification. We will generate the ticket as soon as the admin verifies your payment. Please check back later.`;
                            } else if (this.status === 'rejected') {
                                this.statusMessage = 'Your payment verification has been rejected by the admin. Please verify your transaction ID / receipt proof and try again or contact support.';
                            } else if (this.status === 'approved') {
                                this.statusMessage = 'Your payment has been successfully verified! Your digital entrance ticket and selected ride passes are ready. Print or download your ticket below.';
                            }
                        } else {
                            Swal.fire('Not Found', data.message || 'No booking record found.', 'warning');
                        }
                    })
                    .catch(err => {
                        this.loading = false;
                        console.error(err);
                        Swal.fire('Error', 'An error occurred while tracking. Please try again.', 'error');
                    });
                },

                printTicket() {
                    if (!this.resultDetails) return;
                    const printContent = document.getElementById('digital-ticket-container').innerHTML;
                    
                    const printWindow = window.open('', '_blank');
                    printWindow.document.write(`
                        <html>
                            <head>
                                <title>MelaFest Ticket - ${this.searchBookingId}</title>
                                <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                                <style>
                                    body { background-color: white; color: black; font-family: monospace; padding: 20px; }
                                    .ticket-cutout { border: 2px dashed #000; padding: 20px; border-radius: 10px; max-width: 400px; margin: 0 auto; }
                                    .text-white { color: black !important; }
                                    .text-slate-300, .text-slate-400, .text-slate-500 { color: #333 !important; }
                                    .bg-[#0b1329] { background: white !important; }
                                    .border-white\\/10 { border-color: #ccc !important; }
                                    .text-cyan-400, .text-purple-300, .text-emerald-400 { color: black !important; font-weight: bold; }
                                    @media print {
                                        body { margin: 0; }
                                    }
                                </style>
                            </head>
                            <body>
                                <div class="ticket-cutout">
                                    ${printContent}
                                </div>
                                <script>
                                    window.onload = function() {
                                        window.print();
                                        setTimeout(function() { window.close(); }, 500);
                                    };
                                <\/script>
                            </body>
                        </html>
                    `);
                    printWindow.document.close();
                }
            }));
        });
    </script>

    <!-- ApexCharts Live Configurations -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const themeColors = ['#8B5CF6', '#06B6D4', '#ec4899', '#3b82f6'];

            // 1. Apex Ticketing Revenue Trend Area Chart
            const revenueOptions = {
                chart: {
                    type: 'area',
                    height: 300,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    background: 'transparent'
                },
                colors: [themeColors[0], themeColors[1]],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.25,
                        opacityTo: 0.02,
                        stops: [0, 90, 100]
                    }
                },
                series: [{
                    name: 'Entrance Tickets (₹)',
                    data: [12000, 19000, 15000, 25000, 32000, 58000, 64000]
                }, {
                    name: 'Ride Kiosk Bookings (₹)',
                    data: [8000, 14000, 11000, 18000, 24000, 42000, 49000]
                }],
                grid: {
                    borderColor: 'rgba(255, 255, 255, 0.03)',
                    xaxis: { lines: { show: true } },
                    yaxis: { lines: { show: true } }
                },
                xaxis: {
                    categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    labels: { style: { colors: '#94a3b8' } }
                },
                yaxis: {
                    labels: { style: { colors: '#94a3b8' } }
                },
                tooltip: {
                    theme: 'dark'
                },
                legend: {
                    labels: { colors: '#94a3b8' }
                }
            };
            const revenueChart = new ApexCharts(document.querySelector("#apexRevenueChart"), revenueOptions);
            revenueChart.render();

            // 2. Apex Live Crowd Density Radial Bar Chart
            const radialOptions = {
                chart: {
                    type: 'radialBar',
                    height: 200,
                    fontFamily: 'Inter, sans-serif',
                },
                colors: [themeColors[0], themeColors[1]],
                series: [85, 95], // Rides area, Food court
                plotOptions: {
                    radialBar: {
                        dataLabels: {
                            name: {
                                fontSize: '14px',
                                color: '#94a3b8'
                            },
                            value: {
                                fontSize: '16px',
                                color: '#fff',
                                formatter: function (val) {
                                    return val + "%"
                                }
                            },
                            total: {
                                show: true,
                                label: 'Density',
                                color: '#94a3b8',
                                formatter: function (w) {
                                    return '85%'
                                }
                            }
                        },
                        track: {
                            background: 'rgba(255, 255, 255, 0.02)'
                        }
                    }
                },
                labels: ['Rides Area', 'Food Court'],
                stroke: { lineCap: 'round' }
            };
            const crowdChart = new ApexCharts(document.querySelector("#apexCrowdRadialChart"), radialOptions);
            crowdChart.render();
        });
    </script>
</body>
</html>
