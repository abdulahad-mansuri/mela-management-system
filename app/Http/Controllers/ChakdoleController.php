<?php

namespace App\Http\Controllers;

use App\Models\Chakdole;
use App\Models\Mela;
use Illuminate\Http\Request;

class ChakdoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Chakdole::with('mela');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('ride_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mela_id')) {
            $query->where('mela_id', $request->input('mela_id'));
        }

        $chakdoles = $query->orderBy('id', 'desc')->paginate(10);
        $melas = Mela::all();

        return view('chakdole.index', compact('chakdoles', 'melas'));
    }

    public function create()
    {
        $melas = Mela::all();
        return view('chakdole.create', compact('melas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ride_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'ride_type' => 'required|string|max:255',
            'total_seats' => 'required|integer|min:1',
            'ticket_price' => 'required|numeric|min:0',
            'daily_rent' => 'required|numeric|min:0',
            'electricity_charge' => 'required|numeric|min:0',
            'setup_date' => 'required|date',
            'removal_date' => 'nullable|date|after_or_equal:setup_date',
            'mela_id' => 'required|exists:melas,id',
            'status' => 'required|boolean',
        ]);

        Chakdole::create($validated);

        return redirect()->route('chakdoles.index')->with('success', 'Chakdole ride registered successfully.');
    }

    public function edit(Chakdole $chakdole)
    {
        $melas = Mela::all();
        return view('chakdole.edit', compact('chakdole', 'melas'));
    }

    public function update(Request $request, Chakdole $chakdole)
    {
        $validated = $request->validate([
            'ride_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'ride_type' => 'required|string|max:255',
            'total_seats' => 'required|integer|min:1',
            'ticket_price' => 'required|numeric|min:0',
            'daily_rent' => 'required|numeric|min:0',
            'electricity_charge' => 'required|numeric|min:0',
            'setup_date' => 'required|date',
            'removal_date' => 'nullable|date|after_or_equal:setup_date',
            'mela_id' => 'required|exists:melas,id',
            'status' => 'required|boolean',
        ]);

        $chakdole->update($validated);

        return redirect()->route('chakdoles.index')->with('success', 'Chakdole ride updated successfully.');
    }

    public function destroy(Chakdole $chakdole)
    {
        $chakdole->delete();
        return redirect()->route('chakdoles.index')->with('success', 'Chakdole ride deleted successfully.');
    }
}
