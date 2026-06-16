@extends('layouts.admin')

@section('header_title', 'Edit Visitor Log')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Edit Visitor Log</h2>
            <p class="text-sm text-slate-400">Modify the registration details of the entry log.</p>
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
        <form action="{{ route('visitors.update', $visitor->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Visitor Name -->
            <div class="space-y-1.5">
                <label for="visitor_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Visitor Name</label>
                <input type="text" 
                       name="visitor_name" 
                       id="visitor_name" 
                       value="{{ old('visitor_name', $visitor->visitor_name) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('visitor_name') border-rose-500 @enderror">
                @error('visitor_name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mobile & Ticket Number -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mobile" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mobile Number</label>
                    <input type="text" 
                           name="mobile" 
                           id="mobile" 
                           value="{{ old('mobile', $visitor->mobile) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mobile') border-rose-500 @enderror">
                    @error('mobile')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="ticket_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ticket Number</label>
                    <input type="text" 
                           name="ticket_number" 
                           id="ticket_number" 
                           value="{{ old('ticket_number', $visitor->ticket_number) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('ticket_number') border-rose-500 @enderror">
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
                       value="{{ old('entry_date', $visitor->entry_date) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('entry_date') border-rose-500 @enderror">
                @error('entry_date')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="{{ route('visitors.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Update Log
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
