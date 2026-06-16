@extends('layouts.admin')

@section('header_title', 'Record Income')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Record Income</h2>
            <p class="text-sm text-slate-400">Fill in the details to register a new revenue transaction.</p>
        </div>
        <a href="{{ route('incomes.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('incomes.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Income Title -->
            <div class="space-y-1.5">
                <label for="title" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Income Title</label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       value="{{ old('title') }}"
                       placeholder="e.g. Shop Rent Collection - Space 4B"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('title') border-rose-500 @enderror">
                @error('title')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Source & Amount -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="source" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Revenue Source</label>
                    <select name="source" 
                            id="source" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('source') border-rose-500 @enderror">
                        <option value="">Select a Source</option>
                        @foreach($sources as $src)
                            <option value="{{ $src }}" {{ old('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
                        @endforeach
                    </select>
                    @error('source')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="amount" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Amount Received</label>
                    <input type="number" 
                           step="0.01"
                           name="amount" 
                           id="amount" 
                           value="{{ old('amount') }}"
                           placeholder="e.g. 5000"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('amount') border-rose-500 @enderror">
                    @error('amount')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Date & Mela Association -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="income_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Income Date</label>
                    <input type="date" 
                           name="income_date" 
                           id="income_date" 
                           value="{{ old('income_date', date('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('income_date') border-rose-500 @enderror">
                    @error('income_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
            </div>

            <!-- Description (Optional) -->
            <div class="space-y-1.5">
                <label for="description" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description</label>
                <textarea name="description" 
                          id="description" 
                          rows="3"
                          placeholder="Provide details about the transaction..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <button type="reset" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Reset</button>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Save Income
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
