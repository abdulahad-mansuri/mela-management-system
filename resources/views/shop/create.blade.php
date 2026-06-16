@extends('layouts.admin')

@section('header_title', 'Allocate Shop')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Allocate Shop Space</h2>
            <p class="text-sm text-slate-400">Fill in the details to register a shop allocation inside a Mela.</p>
        </div>
        <a href="{{ route('shops.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('shops.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Shop & Owner Name -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="shop_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Shop Name</label>
                    <input type="text" 
                           name="shop_name" 
                           id="shop_name" 
                           value="{{ old('shop_name') }}"
                            placeholder="e.g. Delhi Food Corner"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('shop_name') border-rose-500 @enderror">
                    @error('shop_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="owner_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Owner Name</label>
                    <input type="text" 
                           name="owner_name" 
                           id="owner_name" 
                           value="{{ old('owner_name') }}"
                           placeholder="e.g. Ramesh Kumar"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('owner_name') border-rose-500 @enderror">
                    @error('owner_name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Mobile & Category -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mobile" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mobile Number</label>
                    <input type="text" 
                           name="mobile" 
                           id="mobile" 
                           value="{{ old('mobile') }}"
                           placeholder="e.g. +91 98765 43210"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mobile') border-rose-500 @enderror">
                    @error('mobile')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="category" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Shop Category</label>
                    <input type="text" 
                           name="category" 
                           id="category" 
                           value="{{ old('category') }}"
                           placeholder="e.g. Food, Clothing, Toys, Handicraft"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('category') border-rose-500 @enderror">
                    @error('category')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Rent Amount & Payment Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="rent_amount" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rent Amount</label>
                    <input type="number" 
                           step="0.01"
                           name="rent_amount" 
                           id="rent_amount" 
                           value="{{ old('rent_amount') }}"
                           placeholder="e.g. 5000"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('rent_amount') border-rose-500 @enderror">
                    @error('rent_amount')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="payment_status" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Payment Status</label>
                    <select name="payment_status" 
                            id="payment_status" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('payment_status') border-rose-500 @enderror">
                        <option value="pending" {{ old('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="partial" {{ old('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ old('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('payment_status')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Address (Optional) -->
            <div class="space-y-1.5">
                <label for="address" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Owner Address</label>
                <textarea name="address" 
                          id="address" 
                          rows="2"
                          placeholder="Owner full address..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('address') border-rose-500 @enderror">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mela Association -->
            <div class="space-y-1.5">
                <label for="mela_id" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Assign to Mela</label>
                <select name="mela_id" 
                        id="mela_id" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mela_id') border-rose-500 @enderror">
                    <option value="">Select a Mela</option>
                    @foreach($melas as $mela)
                        <option value="{{ $mela->id }}" {{ old('mela_id') == $mela->id ? 'selected' : '' }}>
                            {{ $mela->mela_name }}
                        </option>
                    @endforeach
                </select>
                @error('mela_id')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <button type="reset" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Reset</button>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Allocate Shop
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
