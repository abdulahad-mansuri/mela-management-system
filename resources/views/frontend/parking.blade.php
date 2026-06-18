@extends('layouts.frontend')

@section('content')
    <!-- Header area with premium neon title -->
    <div class="max-w-7xl mx-auto px-6 pt-24 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-purple-500/10 border border-purple-500/30 text-purple-300 mb-6 animate-float">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
            Smart ANPR Barrier Integrations
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white mb-6 font-display">
            AI Smart Parking <span class="bg-gradient-to-r from-purple-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent">Estimator</span>
        </h1>
        <p class="max-w-2xl mx-auto text-sm sm:text-base text-slate-400 mb-12 leading-relaxed">
            Estimate parking tariffs and view slot occupancy statistics dynamically. Managed under MelaFest ERP smart gate automation.
        </p>
    </div>

    <!-- Smart Parking Module -->
    <section id="parking-calculator" class="max-w-7xl mx-auto px-6 pb-24 border-t border-white/5">
        <div class="grid lg:grid-cols-12 gap-12 items-center mt-16">
            <!-- Left Info -->
            <div class="lg:col-span-5 text-left">
                <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-2">Gate Intelligence</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-display mb-6">AI Smart Parking Module</h2>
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
@endsection
