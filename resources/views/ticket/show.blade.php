@extends('layouts.admin')

@section('header_title', 'Print Ticket')

@section('content')
<div class="space-y-6 max-w-md mx-auto">

    <!-- Header Actions -->
    <div class="flex items-center justify-between no-print">
        <h2 class="text-xl font-bold text-white">Print Terminal</h2>
        <div class="flex gap-2">
            <a href="{{ route('tickets.index') }}" 
               class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                <span>Terminal</span>
            </a>
            <button onclick="window.print()" 
                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Print</span>
            </button>
        </div>
    </div>

    <!-- Ticket Voucher (Styled for print) -->
    <div id="print-area" class="relative overflow-hidden rounded-2xl border-2 border-dashed border-slate-700 bg-slate-900 p-6 text-slate-200 shadow-2xl">
        <!-- Ticket Header -->
        <div class="text-center space-y-1 pb-4 border-b-2 border-dashed border-slate-800">
            <h3 class="text-xl font-extrabold text-white tracking-wider uppercase">Mela ERP Gate Pass</h3>
            <p class="text-xs text-indigo-400 font-semibold">{{ $ticket->mela->mela_name ?? 'ERP Event Gateway' }}</p>
        </div>

        <!-- Ticket Body -->
        <div class="py-6 space-y-4 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-400 uppercase tracking-wider text-xs font-semibold">Ticket No:</span>
                <span class="font-bold text-white tracking-wider uppercase">{{ $ticket->ticket_number }}</span>
            </div>

            <div class="flex justify-between">
                <span class="text-slate-400 uppercase tracking-wider text-xs font-semibold">Visitor:</span>
                <span class="font-bold text-white">{{ $ticket->visitor_name ?? 'Guest Visitor' }}</span>
            </div>

            <div class="flex justify-between">
                <span class="text-slate-400 uppercase tracking-wider text-xs font-semibold">Issue Date:</span>
                <span class="text-slate-305 font-medium">{{ \Carbon\Carbon::parse($ticket->date)->format('M d, Y') }}</span>
            </div>

            <div class="flex justify-between items-center pt-2">
                <span class="text-slate-400 uppercase tracking-wider text-xs font-semibold">Price:</span>
                <span class="text-2xl font-extrabold text-emerald-400">{{ number_format($ticket->price, 2) }}</span>
            </div>
        </div>

        <!-- Simulated Barcode / QR Code Area -->
        <div class="flex flex-col items-center justify-center pt-4 border-t-2 border-dashed border-slate-800 space-y-2">
            <!-- Simulated Barcode Lines -->
            <div class="flex items-center gap-0.5 bg-white p-3 rounded-lg w-full justify-center">
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-1.5 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-2 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-1.5 bg-black"></div>
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-2.5 bg-black"></div>
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-1.5 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-2 bg-black"></div>
                <div class="h-10 w-0.5 bg-black"></div>
                <div class="h-10 w-1 bg-black"></div>
                <div class="h-10 w-1.5 bg-black"></div>
            </div>
            <p class="text-[10px] text-slate-500 uppercase tracking-widest font-mono">{{ $ticket->ticket_number }}</p>
        </div>

        <!-- Corner Ticket Cut Details -->
        <div class="absolute -left-3 top-1/2 h-6 w-6 -translate-y-1/2 rounded-full bg-slate-950 border-r border-slate-800"></div>
        <div class="absolute -right-3 top-1/2 h-6 w-6 -translate-y-1/2 rounded-full bg-slate-950 border-l border-slate-800"></div>
    </div>

</div>

<!-- Printing CSS Styles -->
<style>
    @media print {
        body * {
            visibility: hidden;
            background-color: white !important;
            color: black !important;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 320px;
            border: 2px dashed #000 !important;
            box-shadow: none !important;
            padding: 20px !important;
            background: #fff !important;
            color: #000 !important;
        }
        #print-area h3, #print-area span, #print-area p {
            color: #000 !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endsection
