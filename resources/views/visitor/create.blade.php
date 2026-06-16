@extends('layouts.admin')

@section('header_title', 'Log Visitor Entry')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Log Visitor Entry</h2>
            <p class="text-sm text-slate-400">Fill in the visitor details to register an entry log manually.</p>
        </div>
        <a href="{{ route('visitors.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('visitors.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Visitor Name -->
            <div class="space-y-1.5">
                <label for="visitor_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Visitor Name</label>
                <input type="text" 
                       name="visitor_name" 
                       id="visitor_name" 
                       value="{{ old('visitor_name') }}"
                       placeholder="e.g. Guest Visitor"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('visitor_name') border-rose-500 @enderror">
                @error('visitor_name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mobile & Ticket Number -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mobile" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mobile Number (Optional)</label>
                    <input type="text" 
                           name="mobile" 
                           id="mobile" 
                           value="{{ old('mobile') }}"
                           placeholder="e.g. +8801XXXXXXXXX"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mobile') border-rose-500 @enderror">
                    @error('mobile')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="ticket_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ticket Number</label>
                    <input type="text" 
                           name="ticket_number" 
                           id="ticket_number" 
                           value="{{ old('ticket_number') }}"
                           placeholder="e.g. TKT-20260616-XXXXX"
                           class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('ticket_number') border-rose-500 @enderror">
                    @error('ticket_number')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Entry Date -->
            <div class="space-y-1.5">
                <label for="entry_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Entry Date</label>
                <input type="date" 
                       name="entry_date" 
                       id="entry_date" 
                       value="{{ old('entry_date', date('Y-m-d')) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('entry_date') border-rose-500 @enderror">
                @error('entry_date')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <button type="reset" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Reset</button>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Save Log
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
