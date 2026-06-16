@extends('layouts.admin')

@section('header_title', 'Parking Management')

@section('content')
<div class="space-y-6" x-data="{ checkoutModalOpen: false, checkoutAction: '', vehicleNumber: '', entryTime: '', exitTime: '{{ date('Y-m-d\TH:i') }}', checkoutFee: 0 }">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Parking Log Directory</h2>
            <p class="text-sm text-slate-400">Log vehicle check-ins, record exit times, and track collected fees.</p>
        </div>
        <a href="{{ route('parkings.create') }}" 
           class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Log Vehicle Entry</span>
        </a>
    </div>

    <!-- Search & Filters -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-4 shadow-md">
        <form action="{{ route('parkings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search vehicle number..."
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <select name="status" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="parked" {{ request('status') === 'parked' ? 'selected' : '' }}>Currently Parked</option>
                    <option value="exited" {{ request('status') === 'exited' ? 'selected' : '' }}>Checked Out (Exited)</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" 
                        class="flex-1 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white transition-colors">
                    Filter
                </button>
                <a href="{{ route('parkings.index') }}" 
                   class="rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="border-b border-slate-800 bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Vehicle Number</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Entry Time</th>
                        <th class="px-6 py-4">Exit Time</th>
                        <th class="px-6 py-4">Fee Charged</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($parkings as $park)
                        <tr class="hover:bg-slate-800/20 transition-all">
                            <td class="px-6 py-4 font-bold text-white uppercase tracking-wider">{{ $park->vehicle_number }}</td>
                            <td class="px-6 py-4 text-slate-300">{{ $park->vehicle_type }}</td>
                            <td class="px-6 py-4 text-slate-450">{{ \Carbon\Carbon::parse($park->entry_time)->format('M d, Y h:i A') }}</td>
                            <td class="px-6 py-4 text-slate-450">
                                @if($park->exit_time)
                                    {{ \Carbon\Carbon::parse($park->exit_time)->format('M d, Y h:i A') }}
                                @else
                                    <span class="text-slate-600">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-400">
                                {{ number_format($park->fee, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                @if($park->exit_time)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-medium text-slate-400 border border-slate-700">
                                        Checked Out
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-400 border border-indigo-500/20 animate-pulse">
                                        Parked
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(!$park->exit_time)
                                        <button type="button" 
                                                @click="checkoutAction = '{{ route('parkings.update', $park->id) }}'; vehicleNumber = '{{ $park->vehicle_number }}'; entryTime = '{{ \Carbon\Carbon::parse($park->entry_time)->format('M d, Y h:i A') }}'; checkoutModalOpen = true;"
                                                class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-2.5 py-1.5 text-xs font-semibold text-white transition-colors">
                                            Checkout & Pay
                                        </button>
                                    @endif

                                    <a href="{{ route('parkings.edit', $park->id) }}" 
                                       class="inline-flex items-center gap-1 rounded-lg bg-slate-800 hover:bg-slate-700 px-2.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('parkings.destroy', $park->id) }}" 
                                          method="POST" 
                                          class="inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this parking record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center gap-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 px-2.5 py-1.5 text-xs font-semibold text-rose-400 hover:text-rose-300 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                No vehicles parked/logged.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $parkings->links() }}
    </div>

    <!-- Alpine Checkout Modal -->
    <div x-show="checkoutModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4" 
         x-cloak
         style="display: none;">
        <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl space-y-4" @click.outside="checkoutModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Vehicle Checkout</h3>
                <button @click="checkoutModalOpen = false" class="text-slate-400 hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="text-sm space-y-2 bg-slate-950 p-3.5 rounded-xl border border-slate-800">
                <div class="flex justify-between"><span class="text-slate-500">Vehicle Number:</span> <span class="font-bold text-white uppercase" x-text="vehicleNumber"></span></div>
                <div class="flex justify-between"><span class="text-slate-500">Check-In Time:</span> <span class="text-slate-350" x-text="entryTime"></span></div>
            </div>

            <form :action="checkoutAction" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="register_exit" value="1">

                <div class="space-y-1.5">
                    <label for="exit_time" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Exit Date & Time</label>
                    <input type="datetime-local" 
                           name="exit_time" 
                           id="exit_time" 
                           x-model="exitTime"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="space-y-1.5">
                    <label for="fee" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Fee Collected</label>
                    <input type="number" 
                           step="0.01"
                           name="fee" 
                           id="fee" 
                           x-model="checkoutFee"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end gap-2">
                    <button type="button" @click="checkoutModalOpen = false" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white">Cancel</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg">Confirm Checkout</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
