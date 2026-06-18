@extends('layouts.admin')

@section('header_title', 'Edit Chakdole Ride')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Edit Chakdole Ride</h2>
            <p class="text-sm text-slate-400">Modify information or adjust rent rates for this ride.</p>
        </div>
        <a href="{{ route('chakdoles.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('chakdoles.update', $chakdole->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Ride & Owner Name -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="ride_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ride Name</label>
                    <input type="text" 
                           name="ride_name" 
                           id="ride_name" 
                           value="{{ old('ride_name', $chakdole->ride_name) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('ride_name') border-rose-500 @enderror">
                    @error('ride_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="owner_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Owner Name</label>
                    <input type="text" 
                           name="owner_name" 
                           id="owner_name" 
                           value="{{ old('owner_name', $chakdole->owner_name) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('owner_name') border-rose-500 @enderror">
                    @error('owner_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Ride Category & Waiting Time -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="category" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ride Category</label>
                    <input type="text" 
                           name="category" 
                           id="category" 
                           value="{{ old('category', $chakdole->category) }}"
                           placeholder="e.g. Extreme Thrill, Family, Kids"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-650 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('category') border-rose-500 @enderror">
                    @error('category')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="waiting_time" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Waiting Time</label>
                    <input type="text" 
                           name="waiting_time" 
                           id="waiting_time" 
                           value="{{ old('waiting_time', $chakdole->waiting_time) }}"
                           placeholder="e.g. 15 Min, 5-10 Min"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-650 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('waiting_time') border-rose-500 @enderror">
                    @error('waiting_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Mobile & Ride Type -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mobile" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Owner Mobile</label>
                    <input type="text" 
                           name="mobile" 
                           id="mobile" 
                           value="{{ old('mobile', $chakdole->mobile) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mobile') border-rose-500 @enderror">
                    @error('mobile')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="ride_type" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ride Type</label>
                    <input type="text" 
                           name="ride_type" 
                           id="ride_type" 
                           value="{{ old('ride_type', $chakdole->ride_type) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('ride_type') border-rose-500 @enderror">
                    @error('ride_type')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Total Seats & Ticket Price -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="total_seats" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Seats</label>
                    <input type="number" 
                           name="total_seats" 
                           id="total_seats" 
                           value="{{ old('total_seats', $chakdole->total_seats) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('total_seats') border-rose-500 @enderror">
                    @error('total_seats')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="ticket_price" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ticket Price</label>
                    <input type="number" 
                           step="0.01"
                           name="ticket_price" 
                           id="ticket_price" 
                           value="{{ old('ticket_price', $chakdole->ticket_price) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('ticket_price') border-rose-500 @enderror">
                    @error('ticket_price')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Daily Rent & Elec Charge -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="daily_rent" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Daily Rent Rate</label>
                    <input type="number" 
                           step="0.01"
                           name="daily_rent" 
                           id="daily_rent" 
                           value="{{ old('daily_rent', $chakdole->daily_rent) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('daily_rent') border-rose-500 @enderror">
                    @error('daily_rent')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="electricity_charge" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Electricity Charge (Daily)</label>
                    <input type="number" 
                           step="0.01"
                           name="electricity_charge" 
                           id="electricity_charge" 
                           value="{{ old('electricity_charge', $chakdole->electricity_charge) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('electricity_charge') border-rose-500 @enderror">
                    @error('electricity_charge')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Setup & Removal Dates -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="setup_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Setup Date</label>
                    <input type="date" 
                           name="setup_date" 
                           id="setup_date" 
                           value="{{ old('setup_date', $chakdole->setup_date) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('setup_date') border-rose-500 @enderror">
                    @error('setup_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="removal_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Removal Date</label>
                    <input type="date" 
                           name="removal_date" 
                           id="removal_date" 
                           value="{{ old('removal_date', $chakdole->removal_date) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('removal_date') border-rose-500 @enderror">
                    @error('removal_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Mela Association & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mela_id" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Assign to Mela</label>
                    <select name="mela_id" 
                            id="mela_id" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mela_id') border-rose-500 @enderror">
                        @foreach($melas as $mela)
                            <option value="{{ $mela->id }}" {{ old('mela_id', $chakdole->mela_id) == $mela->id ? 'selected' : '' }}>
                                {{ $mela->mela_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('mela_id')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</label>
                    <select name="status" 
                            id="status" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('status') border-rose-500 @enderror">
                        <option value="1" {{ old('status', $chakdole->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $chakdole->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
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
                          placeholder="Provide a brief description of the amusement ride..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-650 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('description') border-rose-500 @enderror">{{ old('description', $chakdole->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ride Image Upload -->
            <div class="space-y-1.5">
                <label for="image" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ride Image</label>
                
                @if($chakdole->image)
                    <div class="mb-3 flex items-center gap-3">
                        <div class="h-16 w-28 overflow-hidden rounded-xl border border-slate-850 bg-slate-950">
                            <img src="{{ asset($chakdole->image) }}" class="h-full w-full object-cover">
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-300">Current Ride Image</p>
                            <p class="text-[10px] text-slate-500">Will be replaced if a new file is uploaded</p>
                        </div>
                    </div>
                @endif

                <div class="relative group rounded-xl border border-dashed border-slate-700 bg-slate-950 p-4 transition-all hover:border-indigo-500/50 flex flex-col items-center justify-center text-center">
                    <input type="file" 
                           name="image" 
                           id="image" 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="space-y-1">
                        <svg class="mx-auto h-8 w-8 text-slate-500 group-hover:text-indigo-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                        <p class="text-xs font-semibold text-slate-300">Upload New Ride Image</p>
                        <p class="text-[10px] text-slate-500">PNG, JPG, JPEG up to 4MB (Optional)</p>
                    </div>
                </div>
                @error('image')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="{{ route('chakdoles.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Update Ride
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
