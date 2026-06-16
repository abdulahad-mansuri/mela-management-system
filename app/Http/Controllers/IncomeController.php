<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Mela;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Income::with('mela');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        if ($request->filled('mela_id')) {
            $query->where('mela_id', $request->input('mela_id'));
        }

        $incomes = $query->orderBy('income_date', 'desc')->paginate(10);
        $melas = Mela::all();

        // Calculate total for filtered list
        $totalIncome = $query->sum('amount');

        $sources = ['Ticket Sales', 'Shop Rent', 'Parking', 'Sponsorship', 'Chakdole Rent', 'Other'];

        return view('income.index', compact('incomes', 'melas', 'sources', 'totalIncome'));
    }

    public function create()
    {
        $melas = Mela::all();
        $sources = ['Ticket Sales', 'Shop Rent', 'Parking', 'Sponsorship', 'Chakdole Rent', 'Other'];
        return view('income.create', compact('melas', 'sources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'source' => 'required|string|in:Ticket Sales,Shop Rent,Parking,Sponsorship,Chakdole Rent,Other',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date',
            'mela_id' => 'required|exists:melas,id',
            'description' => 'nullable|string',
        ]);

        Income::create($validated);

        return redirect()->route('incomes.index')->with('success', 'Income recorded successfully.');
    }

    public function edit(Income $income)
    {
        $melas = Mela::all();
        $sources = ['Ticket Sales', 'Shop Rent', 'Parking', 'Sponsorship', 'Chakdole Rent', 'Other'];
        return view('income.edit', compact('income', 'melas', 'sources'));
    }

    public function update(Request $request, Income $income)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'source' => 'required|string|in:Ticket Sales,Shop Rent,Parking,Sponsorship,Chakdole Rent,Other',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date',
            'mela_id' => 'required|exists:melas,id',
            'description' => 'nullable|string',
        ]);

        $income->update($validated);

        return redirect()->route('incomes.index')->with('success', 'Income updated successfully.');
    }

    public function destroy(Income $income)
    {
        $income->delete();
        return redirect()->route('incomes.index')->with('success', 'Income record deleted.');
    }
}
