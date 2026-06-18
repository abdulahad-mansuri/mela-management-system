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
<body x-data="{ mobileMenuOpen: false }" class="bg-[#050816] text-slate-100 font-sans antialiased overflow-x-hidden selection:bg-purple-600/30 selection:text-purple-200 bg-grid-pattern">

    <!-- Background Decorations Container -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <!-- Ambient Glowing Lights -->
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[140px] animate-pulse-slow"></div>
        <div class="absolute top-1/4 right-1/4 w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[180px] animate-pulse-slow"></div>
        <div class="absolute bottom-1/3 left-1/3 w-[550px] h-[550px] bg-pink-600/5 rounded-full blur-[150px] animate-pulse-slow"></div>

        <!-- Floating Particles -->
        <div class="absolute inset-0 max-h-[140vh]">
            <div class="absolute top-[8%] left-[12%] w-1.5 h-1.5 bg-purple-500 rounded-full animate-float opacity-40"></div>
            <div class="absolute top-[22%] right-[18%] w-2 h-2 bg-cyan-400 rounded-full animate-float-reverse opacity-30"></div>
            <div class="absolute top-[48%] left-[30%] w-2.5 h-2.5 bg-blue-500 rounded-full animate-float opacity-50"></div>
        </div>
    </div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 w-full glass-nav">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Luxury Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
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
                <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Home</a>
                <a href="{{ route('public.carnivals') }}" class="{{ Request::routeIs('public.carnivals') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Carnivals</a>
                <a href="{{ route('public.booking') }}" class="{{ Request::routeIs('public.booking') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Ticket Booking</a>
                <a href="{{ route('public.rides') }}" class="{{ Request::routeIs('public.rides') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Attractions</a>
                <a href="{{ route('public.parking') }}" class="{{ Request::routeIs('public.parking') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Smart Parking</a>
                <a href="{{ route('public.analytics') }}" class="{{ Request::routeIs('public.analytics') ? 'text-cyan-400 font-bold' : 'hover:text-cyan-400' }} transition-all duration-200">Live Insights</a>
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
                <button class="md:hidden text-slate-400 hover:text-white focus:outline-none" @click="mobileMenuOpen = true">
                    <i class="fa-solid fa-bars-staggered text-2xl"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen" 
         class="fixed inset-0 z-[9999] md:hidden"
         style="display: none;"
         x-cloak>
         
         <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-md transition-opacity duration-300"
              x-show="mobileMenuOpen"
              x-transition:enter="ease-out duration-300"
              x-transition:enter-start="opacity-0"
              x-transition:enter-end="opacity-100"
              x-transition:leave="ease-in duration-200"
              x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0"
              @click="mobileMenuOpen = false"></div>

         <div class="fixed inset-y-0 right-0 max-w-xs w-full bg-[#050816] border-l border-white/10 p-6 shadow-[0_0_50px_rgba(0,0,0,0.9)] flex flex-col justify-between"
              x-show="mobileMenuOpen"
              x-transition:enter="transform transition ease-out duration-300"
              x-transition:enter-start="translate-x-full"
              x-transition:enter-end="translate-x-0"
              x-transition:leave="transform transition ease-in duration-200"
              x-transition:leave-start="translate-x-0"
              x-transition:leave-end="translate-x-full">
              
              <div>
                  <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-6">
                      <div class="flex items-center gap-2">
                          <svg class="h-6 w-6" viewBox="0 0 32 32" fill="none">
                              <circle cx="16" cy="14" r="8" stroke="url(#logo-grad)" stroke-width="2" stroke-dasharray="2, 2" class="animate-spin-slow origin-center"/>
                              <circle cx="16" cy="14" r="4" stroke="url(#logo-grad)" stroke-width="1.5"/>
                              <path d="M4 22 C4 22 8 22 8 24 C8 26 4 26 4 26 H28 C28 26 24 26 24 24 C24 22 28 22 28 22 V28 H4 V22 Z" fill="url(#logo-grad)" opacity="0.85"/>
                          </svg>
                          <span class="text-sm font-bold text-white uppercase tracking-wider font-display">MelaFest ERP</span>
                      </div>
                      <button @click="mobileMenuOpen = false" class="text-slate-400 hover:text-white text-lg focus:outline-none">
                          <i class="fa-solid fa-xmark"></i>
                      </button>
                  </div>

                  <nav class="flex flex-col gap-1.5">
                      <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::is('/') ? 'text-cyan-400 bg-white/5 font-bold' : '' }}">
                          <i class="fa-solid fa-house text-purple-400 w-5 text-center"></i> Home
                      </a>
                      <a href="{{ route('public.carnivals') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::routeIs('public.carnivals') ? 'text-cyan-400 bg-white/5 font-bold' : '' }}">
                          <i class="fa-solid fa-tent text-cyan-400 w-5 text-center"></i> Carnivals
                      </a>
                      <a href="{{ route('public.booking') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::routeIs('public.booking') ? 'text-cyan-400 bg-white/5 font-bold' : '' }}">
                          <i class="fa-solid fa-ticket text-purple-400 w-5 text-center"></i> Ticket Booking
                      </a>
                      <a href="{{ route('public.rides') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::routeIs('public.rides') ? 'text-cyan-400 bg-white/5' : '' }}">
                          <i class="fa-solid fa-calendar-days text-cyan-400 w-5 text-center"></i> Attractions
                      </a>
                      <a href="#" @click="mobileMenuOpen = false; setTimeout(() => { window.dispatchEvent(new CustomEvent('open-tracking-modal')); }, 150); return false;" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5">
                          <i class="fa-solid fa-magnifying-glass text-purple-400 w-5 text-center"></i> Track Ticket
                      </a>
                      <a href="{{ route('public.parking') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::routeIs('public.parking') ? 'text-cyan-400 bg-white/5' : '' }}">
                          <i class="fa-solid fa-square-parking text-cyan-400 w-5 text-center"></i> Smart Parking
                      </a>
                      <a href="{{ route('public.analytics') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold border border-transparent hover:border-white/5 {{ Request::routeIs('public.analytics') ? 'text-cyan-400 bg-white/5' : '' }}">
                          <i class="fa-solid fa-chart-line text-purple-400 w-5 text-center"></i> Live Insights
                      </a>
                  </nav>
              </div>

              <!-- Footer Operator Action -->
              <div class="pt-4 border-t border-white/10">
                  @auth
                      <a href="{{ route('dashboard') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-lg shadow-purple-600/25 transition-all">
                          <i class="fa-solid fa-gauge"></i> Portal Admin
                      </a>
                  @else
                      <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl text-sm font-bold text-slate-300 hover:text-white border border-purple-500/30 hover:border-purple-500/60 bg-purple-500/10 hover:bg-purple-500/20 transition-all shadow-[0_0_15px_rgba(139,92,246,0.15)] text-center">
                          <i class="fa-solid fa-right-to-bracket text-purple-400 mr-2"></i> Operator Login
                      </a>
                  @endauth
              </div>
         </div>
    </div>

    <!-- MAIN CONTENT YIELD -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 border-t border-white/5 py-16 text-slate-400 text-xs sm:text-sm relative z-10">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-12 gap-10">
            <!-- Left Info -->
            <div class="md:col-span-5 text-left space-y-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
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
                    <li><a href="{{ route('public.carnivals') }}" class="hover:text-purple-400 transition-colors">Carnival Explorer</a></li>
                    <li><a href="{{ route('public.booking') }}" class="hover:text-purple-400 transition-colors">Smart Ticket Booking</a></li>
                    <li><a href="{{ route('public.rides') }}" class="hover:text-purple-400 transition-colors">Attractions & Rides</a></li>
                    <li><a href="{{ route('public.parking') }}" class="hover:text-purple-400 transition-colors">ANPR Parking Estimate</a></li>
                    <li><a href="{{ route('public.analytics') }}" class="hover:text-purple-400 transition-colors">Real-time Insights</a></li>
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
         @open-tracking-modal.window="openModal()"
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
                 <p class="text-xs text-slate-400">Enter your Ticket Number, Booking ID, or registered Mobile Number to track your ticket details and payment verification status.</p>
                 <div class="space-y-1.5 text-left">
                     <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Search Query</label>
                     <input type="text" x-model="searchQuery" placeholder="Ticket Number (TKT-...), Booking ID (BKG-...), or Mobile" class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-cyan-500 focus:outline-none focus:ring-0">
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
                                 <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' + encodeURIComponent(resultDetails.entry_ticket || searchQuery)" class="w-24 h-24">
                             </div>
                             <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest mt-1" x-text="resultDetails.entry_ticket || searchQuery"></p>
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

    <!-- Alpine.js Ticket Tracking Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            // Ticket Tracking Component
            Alpine.data('ticketTracking', () => ({
                showModal: false,
                searchQuery: '',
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
                    this.searchQuery = '';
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
                    if (!this.searchQuery.trim()) {
                        Swal.fire('Error', 'Please enter your Ticket Number, Booking ID, or Mobile!', 'error');
                        return;
                    }

                    this.loading = true;

                    fetch(`{{ route('public.track-booking') }}?query=${encodeURIComponent(this.searchQuery)}`, {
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
                                this.statusMessage = 'Your payment verification has been rejected by the admin. Reason: ' + (data.booking_details.rejection_reason || 'Screenshot/receipt does not match UTR details.') + ' Please try again or contact support.';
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
                                <title>MelaFest Ticket - ${this.resultDetails.entry_ticket || this.searchQuery}</title>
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

    @stack('scripts')
</body>
</html>
