@extends('layouts.frontend')

@section('content')
    <!-- Header area with premium neon title -->
    <div class="max-w-7xl mx-auto px-6 pt-24 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-6 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Supercharged Adventures & Thrill Attractions
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white mb-6 font-display">
            Premium Amusement <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Rides Catalog</span>
        </h1>
        <p class="max-w-2xl mx-auto text-sm sm:text-base text-slate-400 mb-12 leading-relaxed">
            Check real-time queue wait times, status logs, ticket rates, and categories for all ride attractions monitored under MelaFest ERP.
        </p>
    </div>

    <!-- RIDES SECTION (Dynamic Cards from Database, wait times, zoom and neon border glow) -->
    <section class="max-w-7xl mx-auto px-6 pb-24 border-t border-white/5">
        <div class="text-center max-w-2xl mx-auto mb-16 pt-16">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Thrill Attractions</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-display mb-4">Featured Fairground Attractions</h2>
            <p class="text-slate-400">All available family entertainment and extreme thriller rides currently operational across our active playgrounds.</p>
        </div>

        @if($allRides->isEmpty())
            <div class="glass-card p-12 rounded-3xl text-center max-w-xl mx-auto border border-white/5">
                <div class="h-16 w-16 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-3xl mx-auto mb-6">
                    <i class="fa-solid fa-spinner animate-spin"></i>
                </div>
                <h3 class="text-xl font-bold text-white font-display mb-3">No Attractions Found</h3>
                <p class="text-sm text-slate-400 leading-relaxed">We could not find any active rides registered in the system database. Check back soon!</p>
            </div>
        @else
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
                            <a href="{{ route('public.booking') }}" class="w-full inline-block py-3 rounded-xl bg-slate-900 border border-white/10 hover:border-purple-500/30 text-center font-bold text-xs text-slate-300 hover:text-white transition-all uppercase tracking-wider">
                                Book Ride Now
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
