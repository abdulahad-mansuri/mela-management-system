@extends('layouts.admin')

@section('header_title', 'Income Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Income Tracker</h2>
            <p class="text-sm text-slate-400">Log incoming revenue like ticket sales, rents, and sponsorships.</p>
        </div>
        <a href="{{ route('incomes.create') }}" 
           class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200 hover:-translate-y-0.5">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Record Income</span>
        </a>
    </div>

    <!-- Summary Statistics -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Filtered Income</p>
            <h3 class="mt-2 text-3xl font-bold text-emerald-500">{{ number_format($totalIncome, 2) }}</h3>
        </div>
        <div class="rounded-xl bg-emerald-500/10 p-3.5 text-emerald-500">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-4 shadow-md">
        <form action="{{ route('incomes.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search title/description..."
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <select name="source" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Sources</option>
                    @foreach($sources as $src)
                        <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="mela_id" 
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Melas</option>
                    @foreach($melas as $mela)
                        <option value="{{ $mela->id }}" {{ request('mela_id') == $mela->id ? 'selected' : '' }}>
                            {{ $mela->mela_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" 
                        class="flex-1 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white transition-colors">
                    Filter
                </button>
                <a href="{{ route('incomes.index') }}" 
                   class="rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="border-b border-slate-800 bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Source</th>
                        <th class="px-6 py-4">Mela</th>
                        <th class="px-6 py-4">Income Date</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($incomes as $inc)
                        <tr class="hover:bg-slate-800/20 transition-all">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $inc->title }}</div>
                                <div class="text-xs text-slate-500">{{ $inc->description }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-medium text-slate-300 border border-slate-700">
                                    {{ $inc->source }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $inc->mela->mela_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-slate-400">{{ \Carbon\Carbon::parse($inc->income_date)->format('M d, Y') }}</td>
                            <td class="px-6 py-4 font-bold text-emerald-400">{{ number_format($inc->amount, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('incomes.edit', $inc->id) }}" 
                                       class="inline-flex items-center gap-1 rounded-lg bg-slate-800 hover:bg-slate-700 px-2.5 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('incomes.destroy', $inc->id) }}" 
                                          method="POST" 
                                          class="inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this income record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center gap-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 px-2.5 py-1.5 text-xs font-semibold text-rose-400 hover:text-rose-300 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                No incomes logged in this range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $incomes->links() }}
    </div>

</div>
@endsection
