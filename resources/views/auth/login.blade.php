<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-3 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email Address</label>
            <div class="relative">
                <input type="email" 
                       name="email" 
                       id="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       placeholder="admin@melaerp.com"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('email') border-rose-500 @enderror">
            </div>
            @error('email')
                <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <label for="password" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Password</label>
            <input type="password" 
                   name="password" 
                   id="password" 
                   required 
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('password') border-rose-500 @enderror">
            @error('password')
                <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" 
                       type="checkbox" 
                       name="remember"
                       class="rounded border-slate-700 bg-slate-950 text-indigo-500 shadow-sm focus:ring-indigo-500 focus:ring-offset-slate-900 focus:ring-offset-2">
                <span class="ms-2 text-sm text-slate-400 font-medium hover:text-slate-300 transition-colors">Remember me</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
                Sign In
            </button>
        </div>
    </form>
</x-guest-layout>
