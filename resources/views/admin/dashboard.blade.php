@extends('layouts.admin')

@section('header_title', 'ERP Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 to-indigo-950 p-6 border border-indigo-500/10 shadow-xl">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white md:text-3xl">Welcome Back, {{ Auth::user()->name }}!</h2>
                <p class="mt-1 text-sm text-slate-400 font-medium">ERP Status for {{ \App\Models\Setting::getValue('company_name', 'Mela ERP System') }}</p>
            </div>
            <div class="flex items-center gap-2.5 rounded-xl bg-slate-900/60 px-4 py-2 border border-slate-800 text-sm text-slate-300">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Active ERP Session ({{ ucfirst(Auth::user()->role) }})</span>
            </div>
        </div>
        <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl"></div>
    </div>

    <!-- 9 Stats Cards Grid -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        
        <!-- Total Melas -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Melas</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-indigo-400 transition-colors">{{ $totalMelas }}</h3>
                </div>
                <div class="rounded-xl bg-indigo-500/10 p-3 text-indigo-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-indigo-500 to-violet-600"></div>
        </div>

        <!-- Active Melas -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Melas</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-emerald-400 transition-colors">{{ $activeMelas }}</h3>
                </div>
                <div class="rounded-xl bg-emerald-500/10 p-3 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
        </div>

        <!-- Total Chakdoles -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Rides (Chakdole)</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-sky-400 transition-colors">{{ $totalChakdole }}</h3>
                </div>
                <div class="rounded-xl bg-sky-500/10 p-3 text-sky-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-sky-500 to-indigo-600"></div>
        </div>

        <!-- Total Shops -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Registered Shops</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-amber-400 transition-colors">{{ $totalShops }}</h3>
                </div>
                <div class="rounded-xl bg-amber-500/10 p-3 text-amber-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-amber-500 to-orange-600"></div>
        </div>

        <!-- Total Staff -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Staff</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-violet-400 transition-colors">{{ $totalStaff }}</h3>
                </div>
                <div class="rounded-xl bg-violet-500/10 p-3 text-violet-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-violet-500 to-purple-600"></div>
        </div>

        <!-- Total Visitors -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Visitors</p>
                    <h3 class="mt-2 text-3xl font-bold text-white group-hover:text-teal-400 transition-colors">{{ $totalVisitors }}</h3>
                </div>
                <div class="rounded-xl bg-teal-500/10 p-3 text-teal-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-teal-500 to-cyan-600"></div>
        </div>

        <!-- Total Income -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Income</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-400">{{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($totalIncome, 2) }}</h3>
                </div>
                <div class="rounded-xl bg-emerald-500/10 p-3 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-emerald-500 to-green-600"></div>
        </div>

        <!-- Total Expenses -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Expenses</p>
                    <h3 class="mt-2 text-3xl font-bold text-rose-400">{{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($totalExpenses, 2) }}</h3>
                </div>
                <div class="rounded-xl bg-rose-500/10 p-3 text-rose-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-rose-500 to-red-600"></div>
        </div>

        <!-- Net Profit -->
        <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Net Profit</p>
                    <h3 class="mt-2 text-3xl font-bold {{ $totalProfit >= 0 ? 'text-cyan-400' : 'text-rose-500' }}">
                        {{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($totalProfit, 2) }}
                    </h3>
                </div>
                <div class="rounded-xl {{ $totalProfit >= 0 ? 'bg-cyan-500/10 text-cyan-400' : 'bg-rose-500/10 text-rose-400' }} p-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r {{ $totalProfit >= 0 ? 'from-cyan-500 to-teal-500' : 'from-rose-500 to-red-600' }}"></div>
        </div>

    </div>

    <!-- Ticketing & Online Bookings Section -->
    <div class="space-y-4">
        <h3 class="text-lg font-bold text-white flex items-center gap-2">
            <i class="fa-solid fa-receipt text-indigo-400"></i>
            <span>Online Bookings & Payment Verifications</span>
        </h3>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Bookings -->
            <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Bookings</p>
                        <h3 class="mt-2 text-2xl font-bold text-white group-hover:text-indigo-400 transition-colors">{{ $totalBookings }}</h3>
                    </div>
                    <div class="rounded-xl bg-indigo-500/10 p-2.5 text-indigo-400">
                        <i class="fa-solid fa-receipt h-5 w-5 flex items-center justify-center"></i>
                    </div>
                </div>
                <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-indigo-500 to-blue-600"></div>
            </div>

            <!-- Pending Payments -->
            <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pending Payments</p>
                        <h3 class="mt-2 text-2xl font-bold text-indigo-400 group-hover:text-indigo-400 transition-colors">{{ $pendingBookings }}</h3>
                    </div>
                    <div class="rounded-xl bg-indigo-500/10 p-2.5 text-indigo-400">
                        <i class="fa-solid fa-circle-notch animate-spin h-5 w-5 flex items-center justify-center"></i>
                    </div>
                </div>
                <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
            </div>

            <!-- Approved Payments -->
            <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Approved Payments</p>
                        <h3 class="mt-2 text-2xl font-bold text-emerald-400 group-hover:text-emerald-400 transition-colors">{{ $approvedBookings }}</h3>
                    </div>
                    <div class="rounded-xl bg-emerald-500/10 p-2.5 text-emerald-400">
                        <i class="fa-solid fa-circle-check h-5 w-5 flex items-center justify-center"></i>
                    </div>
                </div>
                <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
            </div>

            <!-- Rejected Payments -->
            <div class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-slate-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rejected Payments</p>
                        <h3 class="mt-2 text-2xl font-bold text-rose-400 group-hover:text-rose-400 transition-colors">{{ $rejectedBookings }}</h3>
                    </div>
                    <div class="rounded-xl bg-rose-500/10 p-2.5 text-rose-400">
                        <i class="fa-solid fa-circle-xmark h-5 w-5 flex items-center justify-center"></i>
                    </div>
                </div>
                <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-rose-500 to-red-600"></div>
            </div>
        </div>
    </div>

    <!-- 4 Charts Grid -->
    <div class="grid gap-6 md:grid-cols-2">
        
        <!-- Monthly Income -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-white">Monthly Income</h3>
                <p class="text-xs text-slate-400">Visual trend of incoming resources</p>
            </div>
            <div class="h-64">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

        <!-- Monthly Expense -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-white">Monthly Expense</h3>
                <p class="text-xs text-slate-400">Visual trend of expenses (Kharcha)</p>
            </div>
            <div class="h-64">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>

        <!-- Profit Trend -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-white">Profit Trend</h3>
                <p class="text-xs text-slate-400">Net monthly profit margin</p>
            </div>
            <div class="h-64">
                <canvas id="profitChart"></canvas>
            </div>
        </div>

        <!-- Visitor Statistics -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-white">Visitor Statistics</h3>
                <p class="text-xs text-slate-400">Visitor count trends</p>
            </div>
            <div class="h-64">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Recent Logs Section -->
    <div class="grid gap-6 lg:grid-cols-2">
        
        <!-- Financial Activity Log -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl space-y-6">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Recent Financial Activity</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Latest registered incomes and expenses.</p>
            </div>

            <!-- Incomes List -->
            <div class="space-y-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Recent Incomes</h4>
                <div class="divide-y divide-slate-800/40">
                    @forelse($recentIncomes as $income)
                        <div class="py-2.5 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-white">{{ $income->title }}</p>
                                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($income->income_date)->format('M d, Y') }} • {{ $income->source }}</p>
                            </div>
                            <span class="font-semibold text-emerald-400">+{{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($income->amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500 text-center">No recent incomes recorded.</p>
                    @endforelse
                </div>
            </div>

            <!-- Expenses List -->
            <div class="space-y-3 pt-2 border-t border-slate-800/60">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Recent Expenses</h4>
                <div class="divide-y divide-slate-800/40">
                    @forelse($recentExpenses as $expense)
                        <div class="py-2.5 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-white">{{ $expense->title }}</p>
                                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }} • {{ $expense->category }}</p>
                            </div>
                            <span class="font-semibold text-rose-400">-{{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($expense->amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500 text-center">No recent expenses recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Operational Activity Log -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl space-y-6">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Recent Operations Log</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Latest updates on Melas and Shops.</p>
            </div>

            <!-- Melas List -->
            <div class="space-y-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Recent Melas</h4>
                <div class="divide-y divide-slate-800/40">
                    @forelse($recentMelas as $mela)
                        <div class="py-2.5 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-white">{{ $mela->mela_name }}</p>
                                <p class="text-xs text-slate-500">{{ $mela->location }} • {{ \Carbon\Carbon::parse($mela->start_date)->format('M d, Y') }}</p>
                            </div>
                            <span>
                                @if($mela->status)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 border border-emerald-500/20">Active</span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-medium text-slate-400 border border-slate-700">Inactive</span>
                                @endif
                            </span>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500 text-center">No recent Melas created.</p>
                    @endforelse
                </div>
            </div>

            <!-- Shops List -->
            <div class="space-y-3 pt-2 border-t border-slate-800/60">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Recent Shops</h4>
                <div class="divide-y divide-slate-800/40">
                    @forelse($recentShops as $shop)
                        <div class="py-2.5 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-medium text-white">{{ $shop->shop_name }}</p>
                                <p class="text-xs text-slate-500">Owner: {{ $shop->owner_name }} • Category: {{ $shop->category }}</p>
                            </div>
                            <span class="font-medium text-slate-300">{{ \App\Models\Setting::getValue('currency', 'INR') }} {{ number_format($shop->rent_amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500 text-center">No recent shops registered.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Chart JS script configuration -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxIncome = document.getElementById('incomeChart').getContext('2d');
    const ctxExpense = document.getElementById('expenseChart').getContext('2d');
    const ctxProfit = document.getElementById('profitChart').getContext('2d');
    const ctxVisitor = document.getElementById('visitorChart').getContext('2d');

    const labels = @json($chartLabels);

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: '#0f172a',
                titleColor: '#f8fafc',
                bodyColor: '#cbd5e1',
                borderColor: '#334155',
                borderWidth: 1,
                titleFont: {
                    family: 'Outfit'
                },
                bodyFont: {
                    family: 'Outfit'
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.04)',
                    drawBorder: false
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: {
                        family: 'Outfit',
                        size: 11
                    }
                }
            },
            y: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.04)',
                    drawBorder: false
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.5)',
                    font: {
                        family: 'Outfit',
                        size: 11
                    }
                }
            }
        }
    };

    // Income Chart
    const incGradient = ctxIncome.createLinearGradient(0, 0, 0, 250);
    incGradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
    incGradient.addColorStop(1, 'rgba(99, 102, 241, 0.02)');

    new Chart(ctxIncome, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Income',
                data: @json($incomeData),
                borderColor: 'rgb(129, 140, 248)',
                backgroundColor: incGradient,
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#0f172a',
                pointHoverRadius: 6
            }]
        },
        options: commonOptions
    });

    // Expense Chart
    const expGradient = ctxExpense.createLinearGradient(0, 0, 0, 250);
    expGradient.addColorStop(0, 'rgba(244, 63, 94, 0.4)');
    expGradient.addColorStop(1, 'rgba(244, 63, 94, 0.02)');

    new Chart(ctxExpense, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Expense',
                data: @json($expenseData),
                borderColor: 'rgb(251, 113, 133)',
                backgroundColor: expGradient,
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointBackgroundColor: 'rgb(244, 63, 94)',
                pointBorderColor: '#0f172a',
                pointHoverRadius: 6
            }]
        },
        options: commonOptions
    });

    // Profit Chart
    const profitGradient = ctxProfit.createLinearGradient(0, 0, 0, 250);
    profitGradient.addColorStop(0, 'rgba(34, 211, 238, 0.4)');
    profitGradient.addColorStop(1, 'rgba(34, 211, 238, 0.02)');

    new Chart(ctxProfit, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Profit',
                data: @json($profitData),
                borderColor: 'rgb(34, 211, 238)',
                backgroundColor: profitGradient,
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointBackgroundColor: 'rgb(34, 211, 238)',
                pointBorderColor: '#0f172a',
                pointHoverRadius: 6
            }]
        },
        options: commonOptions
    });

    // Visitor Chart
    const visitorGradient = ctxVisitor.createLinearGradient(0, 0, 0, 250);
    visitorGradient.addColorStop(0, 'rgba(20, 184, 166, 0.4)');
    visitorGradient.addColorStop(1, 'rgba(20, 184, 166, 0.02)');

    new Chart(ctxVisitor, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Visitors',
                data: @json($visitorData),
                borderColor: 'rgb(45, 212, 191)',
                backgroundColor: visitorGradient,
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointBackgroundColor: 'rgb(20, 184, 166)',
                pointBorderColor: '#0f172a',
                pointHoverRadius: 6
            }]
        },
        options: commonOptions
    });
});
</script>
@endsection