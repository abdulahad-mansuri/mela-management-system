@extends('layouts.admin')

@section('header_title', 'Register Mela')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Register Mela</h2>
            <p class="text-sm text-slate-400">Fill in the details to create a new Mela event record.</p>
        </div>
        <a href="{{ route('mela.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('mela.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Name & Location Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mela_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mela Name</label>
                    <input type="text" 
                           name="mela_name" 
                           id="mela_name" 
                           value="{{ old('mela_name') }}"
                           placeholder="e.g. Winter Carnival"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mela_name') border-rose-500 @enderror">
                    @error('mela_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="location" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Location</label>
                    <input type="text" 
                           name="location" 
                           id="location" 
                           value="{{ old('location') }}"
                           placeholder="e.g. Town Hall Ground"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('location') border-rose-500 @enderror">
                    @error('location')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Organizer Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="organizer_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Organizer Name</label>
                    <input type="text" 
                           name="organizer_name" 
                           id="organizer_name" 
                           value="{{ old('organizer_name') }}"
                           placeholder="e.g. John Smith"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('organizer_name') border-rose-500 @enderror">
                    @error('organizer_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="contact_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Contact Number</label>
                    <input type="text" 
                           name="contact_number" 
                           id="contact_number" 
                           value="{{ old('contact_number') }}"
                           placeholder="e.g. +88017XXXXXXXX"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('contact_number') border-rose-500 @enderror">
                    @error('contact_number')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Dates Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="start_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Start Date</label>
                    <input type="date" 
                           name="start_date" 
                           id="start_date" 
                           value="{{ old('start_date') }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('start_date') border-rose-500 @enderror">
                    @error('start_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="end_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">End Date</label>
                    <input type="date" 
                           name="end_date" 
                           id="end_date" 
                           value="{{ old('end_date') }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('end_date') border-rose-500 @enderror">
                    @error('end_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label for="description" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description</label>
                <textarea name="description" 
                          id="description" 
                          rows="3"
                          placeholder="Event description..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="space-y-1.5">
                <label for="status" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</label>
                <select name="status" 
                        id="status" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('status') border-rose-500 @enderror">
                    <option value="1" {{ old('status') === '1' || old('status') === null ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <button type="reset" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Reset</button>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Save Record
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
