<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Models\Shop;
use App\Models\Chakdole;
use App\Models\Staff;
use App\Models\Parking;
use App\Models\Mela;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'profit_loss');
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-t'));
        $melaId = $request->input('mela_id');

        $melas = Mela::all();
        $data = [];
        $summary = [];

        if ($type === 'profit_loss') {
            $incomeQuery = Income::whereBetween('income_date', [$startDate, $endDate]);
            $expenseQuery = Expense::whereBetween('expense_date', [$startDate, $endDate]);

            if ($melaId) {
                $incomeQuery->where('mela_id', $melaId);
                $expenseQuery->where('mela_id', $melaId);
            }

            $totalIncome = $incomeQuery->sum('amount');
            $totalExpense = $expenseQuery->sum('amount');
            $profit = $totalIncome - $totalExpense;

            $summary = [
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'profit' => $profit
            ];

            // List detailed records
            $data['incomes'] = $incomeQuery->orderBy('income_date', 'asc')->get();
            $data['expenses'] = $expenseQuery->orderBy('expense_date', 'asc')->get();

        } elseif ($type === 'expense') {
            $query = Expense::with('mela')->whereBetween('expense_date', [$startDate, $endDate]);
            if ($melaId) {
                $query->where('mela_id', $melaId);
            }
            $data = $query->orderBy('expense_date', 'asc')->get();
            $summary['total'] = $query->sum('amount');

        } elseif ($type === 'income') {
            $query = Income::with('mela')->whereBetween('income_date', [$startDate, $endDate]);
            if ($melaId) {
                $query->where('mela_id', $melaId);
            }
            $data = $query->orderBy('income_date', 'asc')->get();
            $summary['total'] = $query->sum('amount');

        } elseif ($type === 'shop') {
            $query = Shop::with('mela');
            if ($melaId) {
                $query->where('mela_id', $melaId);
            }
            $data = $query->orderBy('id', 'desc')->get();
            $summary['total_shops'] = $query->count();
            $summary['total_rent'] = $query->sum('rent_amount');

        } elseif ($type === 'chakdole') {
            $query = Chakdole::with('mela');
            if ($melaId) {
                $query->where('mela_id', $melaId);
            }
            $data = $query->orderBy('id', 'desc')->get();
            $summary['total_rides'] = $query->count();
            $summary['total_rent'] = $query->sum('daily_rent');

        } elseif ($type === 'staff') {
            $query = Staff::query();
            $data = $query->orderBy('id', 'desc')->get();
            $summary['total_staff'] = $query->count();
            $summary['total_payroll'] = $query->sum('salary');

        } elseif ($type === 'parking') {
            $query = Parking::whereBetween('entry_time', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $data = $query->orderBy('id', 'desc')->get();
            $summary['total_vehicles'] = $query->count();
            $summary['total_fees'] = $query->sum('fee');
        }

        // Handle Export CSV
        if ($request->has('export_csv')) {
            return $this->exportToCsv($type, $data, $summary);
        }

        return view('report.index', compact('melas', 'type', 'startDate', 'endDate', 'melaId', 'data', 'summary'));
    }

    private function exportToCsv(string $type, $data, array $summary)
    {
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=mela_erp_" . $type . "_report_" . date('Ymd') . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($type, $data, $summary) {
            $file = fopen('php://output', 'w');

            if ($type === 'profit_loss') {
                fputcsv($file, ['Mela ERP - Profit / Loss Statement']);
                fputcsv($file, []);
                fputcsv($file, ['Summary Metrics']);
                fputcsv($file, ['Total Income', 'Total Expense', 'Net Profit']);
                fputcsv($file, [$summary['total_income'], $summary['total_expense'], $summary['profit']]);
                fputcsv($file, []);

                fputcsv($file, ['Detailed Incomes']);
                fputcsv($file, ['Date', 'Title', 'Source', 'Amount']);
                foreach ($data['incomes'] as $row) {
                    fputcsv($file, [" " . date('d-M-Y', strtotime($row->income_date)), $row->title, $row->source, $row->amount]);
                }
                fputcsv($file, []);

                fputcsv($file, ['Detailed Expenses']);
                fputcsv($file, ['Date', 'Title', 'Category', 'Amount']);
                foreach ($data['expenses'] as $row) {
                    fputcsv($file, [" " . date('d-M-Y', strtotime($row->expense_date)), $row->title, $row->category, $row->amount]);
                }

            } elseif ($type === 'expense') {
                fputcsv($file, ['Mela ERP - Expense Report']);
                fputcsv($file, ['Total Expense:', $summary['total']]);
                fputcsv($file, []);
                fputcsv($file, ['Date', 'Title', 'Category', 'Mela', 'Amount', 'Description']);
                foreach ($data as $row) {
                    fputcsv($file, [" " . date('d-M-Y', strtotime($row->expense_date)), $row->title, $row->category, $row->mela->mela_name ?? 'N/A', $row->amount, $row->description]);
                }

            } elseif ($type === 'income') {
                fputcsv($file, ['Mela ERP - Income Report']);
                fputcsv($file, ['Total Income:', $summary['total']]);
                fputcsv($file, []);
                fputcsv($file, ['Date', 'Title', 'Source', 'Mela', 'Amount', 'Description']);
                foreach ($data as $row) {
                    fputcsv($file, [" " . date('d-M-Y', strtotime($row->income_date)), $row->title, $row->source, $row->mela->mela_name ?? 'N/A', $row->amount, $row->description]);
                }

            } elseif ($type === 'shop') {
                fputcsv($file, ['Mela ERP - Shop Allocation Report']);
                fputcsv($file, ['Total Allocated Shops:', $summary['total_shops'], 'Total Expected Rent:', $summary['total_rent']]);
                fputcsv($file, []);
                fputcsv($file, ['Shop Name', 'Owner', 'Mobile', 'Category', 'Mela', 'Rent Amount', 'Payment Status']);
                foreach ($data as $row) {
                    fputcsv($file, [$row->shop_name, $row->owner_name, $row->mobile, $row->category, $row->mela->mela_name ?? 'N/A', $row->rent_amount, $row->payment_status]);
                }

            } elseif ($type === 'chakdole') {
                fputcsv($file, ['Mela ERP - Chakdole Ride Report']);
                fputcsv($file, ['Total Rides:', $summary['total_rides'], 'Total Daily Rent:', $summary['total_rent']]);
                fputcsv($file, []);
                fputcsv($file, ['Ride Name', 'Owner', 'Mobile', 'Ride Type', 'Mela', 'Daily Rent', 'Ticket Price', 'Status']);
                foreach ($data as $row) {
                    fputcsv($file, [$row->ride_name, $row->owner_name, $row->mobile, $row->ride_type, $row->mela->mela_name ?? 'N/A', $row->daily_rent, $row->ticket_price, $row->status ? 'Active' : 'Inactive']);
                }

            } elseif ($type === 'staff') {
                fputcsv($file, ['Mela ERP - Staff Report']);
                fputcsv($file, ['Total Staff Count:', $summary['total_staff'], 'Total Monthly Payroll:', $summary['total_payroll']]);
                fputcsv($file, []);
                fputcsv($file, ['Name', 'Mobile', 'Designation', 'Salary', 'Joining Date', 'Status']);
                foreach ($data as $row) {
                    fputcsv($file, [$row->name, $row->mobile, $row->designation, $row->salary, " " . date('d-M-Y', strtotime($row->joining_date)), $row->status ? 'Active' : 'Inactive']);
                }

            } elseif ($type === 'parking') {
                fputcsv($file, ['Mela ERP - Parking Report']);
                fputcsv($file, ['Total Vehicles Logs:', $summary['total_vehicles'], 'Total Fees Collected:', $summary['total_fees']]);
                fputcsv($file, []);
                fputcsv($file, ['Vehicle Number', 'Vehicle Type', 'Entry Time', 'Exit Time', 'Fee Collected']);
                foreach ($data as $row) {
                    $entryFormatted = " " . date('d-M-Y H:i', strtotime($row->entry_time));
                    $exitFormatted = $row->exit_time ? " " . date('d-M-Y H:i', strtotime($row->exit_time)) : 'Parked';
                    fputcsv($file, [$row->vehicle_number, $row->vehicle_type, $entryFormatted, $exitFormatted, $row->fee]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
