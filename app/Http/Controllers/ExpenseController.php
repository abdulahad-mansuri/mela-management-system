<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Mela;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('mela');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('mela_id')) {
            $query->where('mela_id', $request->input('mela_id'));
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(10);
        $melas = Mela::all();

        // Calculate total for filtered list
        $totalExpense = $query->sum('amount');

        $categories = ['Electricity', 'Security', 'Cleaning', 'Decoration', 'Salary', 'Advertisement', 'Maintenance', 'Other'];

        return view('expense.index', compact('expenses', 'melas', 'categories', 'totalExpense'));
    }

    public function create()
    {
        $melas = Mela::all();
        $categories = ['Electricity', 'Security', 'Cleaning', 'Decoration', 'Salary', 'Advertisement', 'Maintenance', 'Other'];
        return view('expense.create', compact('melas', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:Electricity,Security,Cleaning,Decoration,Salary,Advertisement,Maintenance,Other',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'mela_id' => 'required|exists:melas,id',
            'description' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        $melas = Mela::all();
        $categories = ['Electricity', 'Security', 'Cleaning', 'Decoration', 'Salary', 'Advertisement', 'Maintenance', 'Other'];
        return view('expense.edit', compact('expense', 'melas', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:Electricity,Security,Cleaning,Decoration,Salary,Advertisement,Maintenance,Other',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'mela_id' => 'required|exists:melas,id',
            'description' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense record deleted.');
    }
}
