@extends('layouts.admin')

@section('header_title', 'Reports & Financials')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
        <div>
            <h2 class="text-xl font-bold text-white">ERP Ledger Reports</h2>
            <p class="text-sm text-slate-400">Generate, print, and export CSV reports for all subsystems.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <button onclick="window.print()" 
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                Print Report
            </button>
            
            <button type="submit" 
                    form="report-filter-form"
                    name="export_csv" 
                    value="1"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-600 hover:to-violet-700 transition-all duration-200">
                Export CSV
            </button>
        </div>
    </div>

    <!-- Filters Panel (no-print) -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md no-print">
        <form id="report-filter-form" action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Report Type -->
            <div class="space-y-1.5">
                <label for="type" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Report Category</label>
                <select name="type" 
                        id="type"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    <option value="profit_loss" {{ $type === 'profit_loss' ? 'selected' : '' }}>Profit & Loss Account</option>
                    <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>Expense (Kharcha) Report</option>
                    <option value="income" {{ $type === 'income' ? 'selected' : '' }}>Income Report</option>
                    <option value="shop" {{ $type === 'shop' ? 'selected' : '' }}>Shop Space Report</option>
                    <option value="chakdole" {{ $type === 'chakdole' ? 'selected' : '' }}>Chakdole Ride Report</option>
                    <option value="staff" {{ $type === 'staff' ? 'selected' : '' }}>Staff Registry & Payroll</option>
                    <option value="parking" {{ $type === 'parking' ? 'selected' : '' }}>Parking Revenue Report</option>
                </select>
            </div>

            <!-- Start Date -->
            <div class="space-y-1.5">
                <label for="start_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">From Date</label>
                <input type="date" 
                       name="start_date" 
                       id="start_date" 
                       value="{{ $startDate }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <!-- End Date -->
            <div class="space-y-1.5">
                <label for="end_date" class="text-xs font-semibold uppercase tracking-wider text-slate-400">To Date</label>
                <input type="date" 
                       name="end_date" 
                       id="end_date" 
                       value="{{ $endDate }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <!-- Mela Filter -->
            <div class="space-y-1.5">
                <label for="mela_id" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Associated Mela (Optional)</label>
                <select name="mela_id" 
                        id="mela_id"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">All Melas</option>
                    @foreach($melas as $mela)
                        <option value="{{ $mela->id }}" {{ $melaId == $mela->id ? 'selected' : '' }}>
                            {{ $mela->mela_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-1 sm:col-span-2 md:col-span-4 flex justify-end">
                <button type="submit" 
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white transition-colors">
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    <!-- Print Title (Only shows in print) -->
    <div class="only-print text-center space-y-2 pb-6 border-b border-slate-800">
        <h1 class="text-3xl font-extrabold uppercase">Mela ERP System</h1>
        <h2 class="text-xl font-semibold uppercase text-slate-400">{{ str_replace('_', ' ', $type) }} Statement</h2>
        <p class="text-sm text-slate-500">Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    </div>

    <!-- Summary Metrics Card -->
    <div class="grid gap-6 sm:grid-cols-3">
        @if($type === 'profit_loss')
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Income</p>
                <h3 class="mt-2 text-2xl font-bold text-emerald-400">{{ number_format($summary['total_income'], 2) }}</h3>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Expense</p>
                <h3 class="mt-2 text-2xl font-bold text-rose-400">{{ number_format($summary['total_expense'], 2) }}</h3>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Net Profit</p>
                <h3 class="mt-2 text-2xl font-bold {{ $summary['profit'] >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ number_format($summary['profit'], 2) }}
                </h3>
            </div>
        @elseif($type === 'expense' || $type === 'income')
            <div class="col-span-3 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Ledger Value</p>
                    <h3 class="mt-2 text-3xl font-bold {{ $type === 'income' ? 'text-emerald-500' : 'text-rose-500' }}">
                        {{ number_format($summary['total'], 2) }}
                    </h3>
                </div>
            </div>
        @elseif($type === 'shop')
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Shops</p>
                <h3 class="mt-2 text-2xl font-bold text-white">{{ $summary['total_shops'] }}</h3>
            </div>
            <div class="col-span-2 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Contract Value</p>
                <h3 class="mt-2 text-2xl font-bold text-emerald-400">{{ number_format($summary['total_rent'], 2) }}</h3>
            </div>
        @elseif($type === 'chakdole')
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Rides</p>
                <h3 class="mt-2 text-2xl font-bold text-white">{{ $summary['total_rides'] }}</h3>
            </div>
            <div class="col-span-2 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Daily Rent Revenue</p>
                <h3 class="mt-2 text-2xl font-bold text-emerald-400">{{ number_format($summary['total_rent'], 2) }}</h3>
            </div>
        @elseif($type === 'staff')
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Staff count</p>
                <h3 class="mt-2 text-2xl font-bold text-white">{{ $summary['total_staff'] }}</h3>
            </div>
            <div class="col-span-2 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Monthly Payroll liability</p>
                <h3 class="mt-2 text-2xl font-bold text-rose-400">{{ number_format($summary['total_payroll'], 2) }}</h3>
            </div>
        @elseif($type === 'parking')
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Vehicles Logged</p>
                <h3 class="mt-2 text-2xl font-bold text-white">{{ $summary['total_vehicles'] }}</h3>
            </div>
            <div class="col-span-2 rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Fees Collected</p>
                <h3 class="mt-2 text-2xl font-bold text-emerald-400">{{ number_format($summary['total_fees'], 2) }}</h3>
            </div>
        @endif
    </div>

    <!-- Data Presentation Area -->
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-xl p-4">
        
        @if($type === 'profit_loss')
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Incomes Table -->
                <div class="space-y-3">
                    <h4 class="text-sm font-bold text-emerald-400 uppercase tracking-wide">Revenue Ledger</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300">
                            <thead class="border-b border-slate-850 bg-slate-900/60 uppercase tracking-wider text-slate-550 font-semibold">
                                <tr>
                                    <th class="py-2.5">Date</th>
                                    <th class="py-2.5">Title</th>
                                    <th class="py-2.5 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse($data['incomes'] as $row)
                                    <tr>
                                        <td class="py-2.5 text-slate-400">{{ $row->income_date }}</td>
                                        <td class="py-2.5 text-white font-medium">{{ $row->title }}</td>
                                        <td class="py-2.5 text-right font-bold text-emerald-400">{{ number_format($row->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-4 text-center text-slate-500">No incomes registered.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Expenses Table -->
                <div class="space-y-3">
                    <h4 class="text-sm font-bold text-rose-450 uppercase tracking-wide font-bold">Expenditure Ledger</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300">
                            <thead class="border-b border-slate-850 bg-slate-900/60 uppercase tracking-wider text-slate-550 font-semibold">
                                <tr>
                                    <th class="py-2.5">Date</th>
                                    <th class="py-2.5">Title</th>
                                    <th class="py-2.5 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse($data['expenses'] as $row)
                                    <tr>
                                        <td class="py-2.5 text-slate-400">{{ $row->expense_date }}</td>
                                        <td class="py-2.5 text-white font-medium">{{ $row->title }}</td>
                                        <td class="py-2.5 text-right font-bold text-rose-400">{{ number_format($row->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-4 text-center text-slate-500">No expenses registered.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @elseif($type === 'expense')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Expense Title</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Mela</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-slate-400">{{ $row->expense_date }}</td>
                                <td class="px-4 py-3 text-white font-medium">{{ $row->title }}</td>
                                <td class="px-4 py-3">{{ $row->category }}</td>
                                <td class="px-4 py-3">{{ $row->mela->mela_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-rose-400">{{ number_format($row->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-500">No expense records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @elseif($type === 'income')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Income Title</th>
                            <th class="px-4 py-3">Source</th>
                            <th class="px-4 py-3">Mela</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-slate-400">{{ $row->income_date }}</td>
                                <td class="px-4 py-3 text-white font-medium">{{ $row->title }}</td>
                                <td class="px-4 py-3">{{ $row->source }}</td>
                                <td class="px-4 py-3">{{ $row->mela->mela_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-emerald-400">{{ number_format($row->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-500">No income records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @elseif($type === 'shop')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Shop Name</th>
                            <th class="px-4 py-3">Owner</th>
                            <th class="px-4 py-3">Mobile</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Mela</th>
                            <th class="px-4 py-3 text-right">Rent</th>
                            <th class="px-4 py-3">Payment Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-white font-medium">{{ $row->shop_name }}</td>
                                <td class="px-4 py-3">{{ $row->owner_name }}</td>
                                <td class="px-4 py-3 text-slate-450">{{ $row->mobile }}</td>
                                <td class="px-4 py-3">{{ $row->category }}</td>
                                <td class="px-4 py-3">{{ $row->mela->mela_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-white">{{ number_format($row->rent_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="capitalize">{{ $row->payment_status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-slate-500">No shops allocated.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @elseif($type === 'chakdole')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Ride Name</th>
                            <th class="px-4 py-3">Owner</th>
                            <th class="px-4 py-3">Ride Type</th>
                            <th class="px-4 py-3">Mela</th>
                            <th class="px-4 py-3 text-right">Daily Rent</th>
                            <th class="px-4 py-3 text-right">Ticket Price</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-white font-medium">{{ $row->ride_name }}</td>
                                <td class="px-4 py-3">{{ $row->owner_name }}</td>
                                <td class="px-4 py-3">{{ $row->ride_type }}</td>
                                <td class="px-4 py-3">{{ $row->mela->mela_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-white">{{ number_format($row->daily_rent, 2) }}</td>
                                <td class="px-4 py-3 text-right text-indigo-400">{{ number_format($row->ticket_price, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span>{{ $row->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-slate-500">No rides registered.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @elseif($type === 'staff')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Mobile</th>
                            <th class="px-4 py-3">Designation</th>
                            <th class="px-4 py-3 text-right">Salary</th>
                            <th class="px-4 py-3">Joining Date</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-white font-medium">{{ $row->name }}</td>
                                <td class="px-4 py-3">{{ $row->mobile }}</td>
                                <td class="px-4 py-3">{{ $row->designation }}</td>
                                <td class="px-4 py-3 text-right font-bold text-white">{{ number_format($row->salary, 2) }}</td>
                                <td class="px-4 py-3">{{ $row->joining_date }}</td>
                                <td class="px-4 py-3">
                                    <span>{{ $row->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-500">No employees registered.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        @elseif($type === 'parking')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/50 uppercase tracking-wider text-slate-400 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Vehicle Number</th>
                            <th class="px-4 py-3">Vehicle Type</th>
                            <th class="px-4 py-3">Entry Time</th>
                            <th class="px-4 py-3">Exit Time</th>
                            <th class="px-4 py-3 text-right">Fee Collected</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($data as $row)
                            <tr class="hover:bg-slate-850/50">
                                <td class="px-4 py-3 text-white font-medium uppercase tracking-wider">{{ $row->vehicle_number }}</td>
                                <td class="px-4 py-3">{{ $row->vehicle_type }}</td>
                                <td class="px-4 py-3 text-slate-400">{{ $row->entry_time }}</td>
                                <td class="px-4 py-3 text-slate-400">{{ $row->exit_time ?? 'Parked' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-emerald-400">{{ number_format($row->fee, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-500">No parking logs found in range.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</div>

<!-- Styles for Printing -->
<style>
    @media print {
        body {
            background-color: white !important;
            color: black !important;
        }
        body * {
            visibility: hidden;
        }
        .only-print, .only-print * {
            visibility: visible;
        }
        #print-area, .overflow-hidden, .overflow-hidden * {
            visibility: visible;
        }
        .grid, .grid * {
            visibility: visible;
        }
        .no-print {
            display: none !important;
        }
        aside, header, #report-filter-form, .no-print {
            display: none !important;
        }
        main {
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #fff !important;
        }
        table {
            border-collapse: collapse !important;
            width: 100% !important;
            color: #000 !important;
        }
        th, td {
            border: 1px solid #ddd !important;
            padding: 8px !important;
            color: #000 !important;
        }
        h1, h2, h3, h4, span {
            color: #000 !important;
        }
    }
</style>
@endsection
