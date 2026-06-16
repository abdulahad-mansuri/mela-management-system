@extends('layouts.admin')

@section('header_title', 'Profile Settings')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <!-- Success Notifications -->
    @if(session('status') === 'profile-updated')
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="flex items-center justify-between rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Profile details updated successfully.</span>
            </div>
            <button @click="show = false" class="text-emerald-400/70 hover:text-emerald-400 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="flex items-center justify-between rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Password updated successfully.</span>
            </div>
            <button @click="show = false" class="text-emerald-400/70 hover:text-emerald-400 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Profile Information Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <div class="border-b border-slate-800 pb-4 mb-5">
            <h3 class="text-lg font-bold text-white">Profile Information</h3>
            <p class="text-sm text-slate-400">Update your account's profile name and email address.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PATCH')

            <!-- Name -->
            <div class="space-y-1.5">
                <label for="name" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Full Name</label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name', $user->name) }}" 
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('name') border-rose-500 @enderror">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label for="email" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email Address</label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       value="{{ old('email', $user->email) }}" 
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('email') border-rose-500 @enderror">
                @error('email')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Password Update Card -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
        <div class="border-b border-slate-800 pb-4 mb-5">
            <h3 class="text-lg font-bold text-white">Update Password</h3>
            <p class="text-sm text-slate-400">Ensure your account is using a long, random password to stay secure.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Current Password -->
            <div class="space-y-1.5">
                <label for="current_password" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Current Password</label>
                <input type="password" 
                       name="current_password" 
                       id="current_password" 
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('current_password', 'updatePassword') border-rose-500 @enderror">
                @error('current_password', 'updatePassword')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- New Password -->
            <div class="space-y-1.5">
                <label for="password" class="text-xs font-semibold uppercase tracking-wider text-slate-400">New Password</label>
                <input type="password" 
                       name="password" 
                       id="password" 
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('password', 'updatePassword') border-rose-500 @enderror">
                @error('password', 'updatePassword')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1.5">
                <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm Password</label>
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation" 
                       required
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" 
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                    Update Password
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Account Card -->
    <div class="rounded-2xl border border-red-500/20 bg-slate-900 p-6 shadow-xl" x-data="{ open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
        <div class="border-b border-slate-800 pb-4 mb-5">
            <h3 class="text-lg font-bold text-rose-400">Delete Account</h3>
            <p class="text-sm text-slate-400">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-xs text-slate-400 max-w-lg">Please proceed with caution. This operation is non-reversible and will invalidate your session.</p>
            <button type="button" 
                    @click="open = true"
                    class="rounded-xl bg-rose-500/10 hover:bg-rose-500/20 px-6 py-2.5 text-sm font-semibold text-rose-400 hover:text-rose-300 border border-rose-500/20 transition-all duration-200">
                Delete Account
            </button>
        </div>

        <!-- Delete Account Modal -->
        <div x-show="open" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
             style="display: none;">
            <div @click.outside="open = false" 
                 class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl space-y-4">
                <h4 class="text-lg font-bold text-white">Are you sure?</h4>
                <p class="text-xs text-slate-400">Once your account is deleted, all data is permanently lost. Please enter your password to confirm account deletion.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                    @csrf
                    @method('DELETE')

                    <div class="space-y-1.5">
                        <label for="delete_password" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm Password</label>
                        <input type="password" 
                               name="password" 
                               id="delete_password" 
                               required
                               placeholder="Enter your password"
                               class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('password', 'userDeletion') border-rose-500 @enderror">
                        @error('password', 'userDeletion')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" 
                                @click="open = false"
                                class="px-4 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="rounded-xl bg-red-600 hover:bg-red-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg transition-all duration-200">
                            Delete Permanently
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
