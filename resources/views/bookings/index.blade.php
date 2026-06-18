@extends('layouts.admin')

@section('header_title', 'Payment Verification Module')

@section('content')
<div class="space-y-6" x-data="{ screenshotModal: false, activeScreenshot: '', rejectModal: false, rejectActionUrl: '' }">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Payment Verifications</h2>
            <p class="text-sm text-slate-400">Review visitor payment screenshots and transaction IDs before generating official entry passes.</p>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex border-b border-slate-800 gap-6 text-sm">
        <a href="{{ route('bookings.index', ['status' => 'pending']) }}" 
           class="pb-4 font-semibold transition-all relative {{ $status === 'pending' ? 'text-indigo-400 border-b-2 border-indigo-500' : 'text-slate-400 hover:text-slate-200' }}">
            Pending Verification
            <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">{{ $pendingCount }}</span>
        </a>
        <a href="{{ route('bookings.index', ['status' => 'approved']) }}" 
           class="pb-4 font-semibold transition-all relative {{ $status === 'approved' ? 'text-emerald-400 border-b-2 border-emerald-500' : 'text-slate-400 hover:text-slate-200' }}">
            Approved Payments
            <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">{{ $approvedCount }}</span>
        </a>
        <a href="{{ route('bookings.index', ['status' => 'rejected']) }}" 
           class="pb-4 font-semibold transition-all relative {{ $status === 'rejected' ? 'text-rose-400 border-b-2 border-rose-500' : 'text-slate-400 hover:text-slate-200' }}">
            Rejected Payments
            <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">{{ $rejectedCount }}</span>
        </a>
    </div>

    <!-- Bookings Table Card -->
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="border-b border-slate-800 bg-slate-900/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Booking ID</th>
                        <th class="px-6 py-4">Visitor</th>
                        <th class="px-6 py-4">Mobile Number</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Screenshot</th>
                        <th class="px-6 py-4">Transaction UTR</th>
                        <th class="px-6 py-4">Booking Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-800/20 transition-all">
                            <!-- Booking ID -->
                            <td class="px-6 py-4 font-mono font-bold text-indigo-400">{{ $booking->booking_id }}</td>
                            
                            <!-- Visitor -->
                            <td class="px-6 py-4 font-medium text-white">{{ $booking->visitor_name }}</td>
                            
                            <!-- Mobile Number -->
                            <td class="px-6 py-4 text-slate-300">{{ $booking->mobile }}</td>
                            
                            <!-- Amount -->
                            <td class="px-6 py-4 font-bold text-emerald-400">₹{{ number_format($booking->total_amount, 2) }}</td>
                            
                            <!-- Screenshot -->
                            <td class="px-6 py-4">
                                @if($booking->payment_screenshot)
                                    <button @click="activeScreenshot = '{{ asset($booking->payment_screenshot) }}'; screenshotModal = true" 
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-950/80 p-1 pr-2 hover:border-indigo-500/50 hover:bg-slate-800 transition-all group">
                                        <div class="h-8 w-12 overflow-hidden rounded">
                                            <img src="{{ asset($booking->payment_screenshot) }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform">
                                        </div>
                                        <span class="text-xs font-semibold text-slate-400 group-hover:text-indigo-400">View</span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-500 italic">No Screenshot</span>
                                @endif
                            </td>
                            
                            <!-- Transaction UTR -->
                            <td class="px-6 py-4 font-mono text-slate-300">{{ $booking->transaction_id }}</td>
                            
                            <!-- Booking Date -->
                            <td class="px-6 py-4 text-slate-400">{{ date('d M Y', strtotime($booking->booking_date)) }}</td>
                            
                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if($booking->status === 'pending')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-400 border border-indigo-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                                        Pending
                                    </span>
                                @elseif($booking->status === 'approved')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/10 px-2.5 py-0.5 text-xs font-medium text-rose-400 border border-rose-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        Rejected
                                    </span>
                                    @if($booking->rejection_reason)
                                        <div class="text-[10px] text-slate-400 mt-1 max-w-[155px] truncate" title="{{ $booking->rejection_reason }}">
                                            Reason: {{ $booking->rejection_reason }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($booking->status === 'pending')
                                        <!-- Approve Form -->
                                        <form action="{{ route('bookings.approve', $booking->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 px-2.5 py-1.5 text-xs font-bold text-white transition-all hover:-translate-y-0.5">
                                                <i class="fa-solid fa-check"></i>
                                                <span>Approve</span>
                                            </button>
                                        </form>

                                        <!-- Reject Button Trigger -->
                                        <button type="button" 
                                                @click="rejectActionUrl = '{{ route('bookings.reject', $booking->id) }}'; rejectModal = true"
                                                class="inline-flex items-center gap-1 rounded-lg bg-rose-600 hover:bg-rose-500 px-2.5 py-1.5 text-xs font-bold text-white transition-all hover:-translate-y-0.5">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>Reject</span>
                                        </button>
                                    @else
                                        <!-- Delete Record -->
                                        <form action="{{ route('bookings.destroy', $booking->id) }}" 
                                              method="POST" 
                                              class="inline-block"
                                              onsubmit="return confirm('Are you sure you want to delete this verification record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 hover:text-white px-2.5 py-1.5 text-xs font-semibold text-slate-400 transition-colors">
                                                <i class="fa-solid fa-trash-can"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-500">
                                <i class="fa-solid fa-receipt text-3xl text-slate-700 mb-2 block animate-pulse"></i>
                                <p class="text-sm">No payment verifications in this status.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Screenshot Preview Modal -->
    <div x-show="screenshotModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="relative max-w-3xl w-full bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl p-4" @click.away="screenshotModal = false">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-800 mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">Payment Proof Screenshot</h3>
                <button @click="screenshotModal = false" class="text-slate-400 hover:text-white text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <!-- Screenshot display -->
            <div class="max-h-[70vh] overflow-y-auto rounded-lg border border-slate-950 bg-slate-950 flex justify-center items-center">
                <img :src="activeScreenshot" class="max-w-full max-h-[65vh] object-contain">
            </div>
            <!-- Modal Footer -->
            <div class="mt-4 text-right">
                <button @click="screenshotModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl transition-colors">Close</button>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div x-show="rejectModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="relative max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl p-6" @click.away="rejectModal = false">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-800 mb-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider text-rose-400">Reject Booking Verification</h3>
                <button @click="rejectModal = false" class="text-slate-400 hover:text-white text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form :action="rejectActionUrl" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="rejection_reason" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rejection Reason</label>
                    <textarea name="rejection_reason" 
                              id="rejection_reason" 
                              rows="3"
                              required
                              placeholder="e.g. Transaction UTR does not exist, payment amount mismatch, or blurry screenshot..."
                              class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-500 shadow-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
                
                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-800">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl transition-colors">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl transition-colors">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
