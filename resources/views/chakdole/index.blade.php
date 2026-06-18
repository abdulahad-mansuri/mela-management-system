@extends('layouts.admin')

@section('header_title', 'Chakdole (Rides) Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Chakdole Ride Registry</h2>
            <p class="text-sm text-slate-400">Track ride contracts, daily rents, and ticket pricing.</p>
        </div>
        <a href="{{ route('chakdoles.create') }}" 
           class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Register Ride</span>
        </a>
    </div>

    <!-- Search & Filters -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-4 shadow-md">
        <form action="{{ route('chakdoles.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search ride or owner name..."
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <select name="mela_id" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Melas</option>
                    @foreach($melas as $mela)
                        <option value="{{ $mela->id }}" {{ request('mela_id') == $mela->id ? 'selected' : '' }}>
                            {{ $mela->mela_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" 
                        class="flex-1 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white transition-colors">
                    Filter
                </button>
                <a href="{{ route('chakdoles.index') }}" 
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
                        <th class="px-6 py-4">Ride Name</th>
                        <th class="px-6 py-4">Owner Info</th>
                        <th class="px-6 py-4">Mela</th>
                        <th class="px-6 py-4">Rent & Charges</th>
                        <th class="px-6 py-4">Ticket Price</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($chakdoles as $ride)
                        <tr class="hover:bg-slate-800/20 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-16 shrink-0 overflow-hidden rounded-lg border border-slate-800 bg-slate-950">
                                        @if($ride->image)
                                            <img src="{{ asset($ride->image) }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] text-slate-650 font-bold bg-slate-900">NO IMG</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $ride->ride_name }}</div>
                                        <div class="text-[11px] text-slate-450">
                                            Type: {{ $ride->ride_type }} | Category: {{ $ride->category ?? 'N/A' }}
                                        </div>
                                        <div class="text-[11px] text-slate-450">
                                            Wait: {{ $ride->waiting_time ?? 'N/A' }} | Seats: {{ $ride->total_seats }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-200">{{ $ride->owner_name }}</div>
                                <div class="text-xs text-slate-500">Mob: {{ $ride->mobile }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $ride->mela->mela_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <div>Rent: {{ number_format($ride->daily_rent, 2) }} / day</div>
                                <div class="text-xs text-amber-400">Elec: {{ number_format($ride->electricity_charge, 2) }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-white">{{ number_format($ride->ticket_price, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($ride->status)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-medium text-slate-400 border border-slate-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('chakdoles.edit', $ride->id) }}" 
                                       class="inline-flex items-center gap-1 rounded-lg bg-slate-800 hover:bg-slate-700 px-2.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('chakdoles.destroy', $ride->id) }}" 
                                          method="POST" 
                                          class="inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this ride?');">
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
                                No rides registered.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $chakdoles->links() }}
    </div>

</div>
@endsection
