@extends('layouts.admin')

@section('header_title', 'Edit Parking Record')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Edit Parking Log</h2>
            <p class="text-sm text-slate-400">Modify entry/exit timestamps or parking fee settings.</p>
        </div>
        <a href="{{ route('parkings.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('parkings.update', $parking->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Vehicle Number -->
            <div class="space-y-1.5">
                <label for="vehicle_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Vehicle Number</label>
                <input type="text" 
                       name="vehicle_number" 
                       id="vehicle_number" 
                       value="{{ old('vehicle_number', $parking->vehicle_number) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('vehicle_number') border-rose-500 @enderror">
                @error('vehicle_number')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Vehicle Type & Entry Time -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="vehicle_type" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Vehicle Type</label>
                    <select name="vehicle_type" 
                            id="vehicle_type" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('vehicle_type') border-rose-500 @enderror">
                        <option value="Bike" {{ old('vehicle_type', $parking->vehicle_type) === 'Bike' ? 'selected' : '' }}>Bike</option>
                        <option value="Car" {{ old('vehicle_type', $parking->vehicle_type) === 'Car' ? 'selected' : '' }}>Car</option>
                        <option value="Bus" {{ old('vehicle_type', $parking->vehicle_type) === 'Bus' ? 'selected' : '' }}>Bus</option>
                    </select>
                    @error('vehicle_type')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="entry_time" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Entry Time</label>
                    <input type="datetime-local" 
                           name="entry_time" 
                           id="entry_time" 
                           value="{{ old('entry_time', \Carbon\Carbon::parse($parking->entry_time)->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('entry_time') border-rose-500 @enderror">
                    @error('entry_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Exit Time & Fee -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="exit_time" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Exit Time</label>
                    <input type="datetime-local" 
                           name="exit_time" 
                           id="exit_time" 
                           value="{{ old('exit_time', $parking->exit_time ? \Carbon\Carbon::parse($parking->exit_time)->format('Y-m-d\TH:i') : '') }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('exit_time') border-rose-500 @enderror">
                    @error('exit_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="fee" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Fee Charged</label>
                    <input type="number" 
                           step="0.01"
                           name="fee" 
                           id="fee" 
                           value="{{ old('fee', $parking->fee) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('fee') border-rose-500 @enderror">
                    @error('fee')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="{{ route('parkings.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Update Log
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
