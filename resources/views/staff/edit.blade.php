@extends('layouts.admin')

@section('header_title', 'Edit Staff Member')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Edit Staff Details</h2>
            <p class="text-sm text-slate-400">Modify information or update the role of {{ $staff->name }}.</p>
        </div>
        <a href="{{ route('staffs.index') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('staffs.update', $staff->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name & Designation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Full Name</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', $staff->name) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="designation" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Designation / Role</label>
                    <input type="text" 
                           name="designation" 
                           id="designation" 
                           value="{{ old('designation', $staff->designation) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('designation') border-rose-500 @enderror">
                    @error('designation')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Mobile & Salary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mobile" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mobile Number</label>
                    <input type="text" 
                           name="mobile" 
                           id="mobile" 
                           value="{{ old('mobile', $staff->mobile) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('mobile') border-rose-500 @enderror">
                    @error('mobile')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="salary" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Salary</label>
                    <input type="number" 
                           step="0.01"
                           name="salary" 
                           id="salary" 
                           value="{{ old('salary', $staff->salary) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('salary') border-rose-500 @enderror">
                    @error('salary')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Joining Date & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="joining_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Joining Date</label>
                    <input type="date" 
                           name="joining_date" 
                           id="joining_date" 
                           value="{{ old('joining_date', $staff->joining_date) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('joining_date') border-rose-500 @enderror">
                    @error('joining_date')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</label>
                    <select name="status" 
                            id="status" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('status') border-rose-500 @enderror">
                        <option value="1" {{ old('status', $staff->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $staff->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Address (Optional) -->
            <div class="space-y-1.5">
                <label for="address" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Home Address</label>
                <textarea name="address" 
                          id="address" 
                          rows="2.5"
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('address') border-rose-500 @enderror">{{ old('address', $staff->address) }}</textarea>
                @error('address')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="{{ route('staffs.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Update Staff
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
