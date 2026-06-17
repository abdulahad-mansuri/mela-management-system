@extends('layouts.admin')

@section('header_title', 'ERP Settings')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">

    <div>
        <h2 class="text-xl font-bold text-white">ERP Configuration Settings</h2>
        <p class="text-sm text-slate-400">Configure global parameters, currency formatting, and branding details.</p>
    </div>

    <!-- Form Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Company Name -->
            <div class="space-y-1.5">
                <label for="company_name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Company / Organization Name</label>
                <input type="text" 
                       name="company_name" 
                       id="company_name" 
                       value="{{ old('company_name', $settings['company_name']) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                @error('company_name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contact Number & Currency -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="contact_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Contact Hotline</label>
                    <input type="text" 
                           name="contact_number" 
                           id="contact_number" 
                           value="{{ old('contact_number', $settings['contact_number']) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('contact_number')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="currency" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Currency Symbol/Code</label>
                    <input type="text" 
                           name="currency" 
                           id="currency" 
                           value="{{ old('currency', $settings['currency']) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('currency')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="space-y-1.5">
                <label for="address" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Business Address</label>
                <textarea name="address" 
                          id="address" 
                          rows="2.5"
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('address', $settings['address']) }}</textarea>
                @error('address')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- UPI QR & Admin Notification Mobile -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="admin_upi_id" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Merchant UPI ID (For Ticket QR)</label>
                    <input type="text" 
                           name="admin_upi_id" 
                           id="admin_upi_id" 
                           value="{{ old('admin_upi_id', $settings['admin_upi_id']) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('admin_upi_id')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="admin_mobile_number" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin SMS Alert Mobile</label>
                    <input type="text" 
                           name="admin_mobile_number" 
                           id="admin_mobile_number" 
                           value="{{ old('admin_mobile_number', $settings['admin_mobile_number']) }}"
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('admin_mobile_number')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Logo Upload & Theme -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="logo" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Upload Logo</label>
                    <input type="file" 
                           name="logo" 
                           id="logo" 
                           class="w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-indigo-400 hover:file:bg-slate-700">
                    @error('logo')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="theme" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Default Panel Theme</label>
                    <select name="theme" 
                            id="theme" 
                            class="w-full rounded-xl border border-slate-700 bg-slate-955 px-4 py-3 text-sm text-white shadow-sm focus:border-indigo-500 focus:outline-none">
                        <option value="dark" {{ old('theme', $settings['theme']) === 'dark' ? 'selected' : '' }}>Dark Slate (Modern)</option>
                        <option value="light" {{ old('theme', $settings['theme']) === 'light' ? 'selected' : '' }}>Light Mint</option>
                    </select>
                    @error('theme')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-800 flex justify-end">
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Save System Config
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
