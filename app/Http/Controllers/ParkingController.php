<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public function index(Request $request)
    {
        $query = Parking::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('vehicle_number', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'parked') {
                $query->whereNull('exit_time');
            } elseif ($request->input('status') === 'exited') {
                $query->whereNotNull('exit_time');
            }
        }

        $parkings = $query->orderBy('id', 'desc')->paginate(10);

        return view('parking.index', compact('parkings'));
    }

    public function create()
    {
        return view('parking.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'vehicle_type' => 'required|string|in:Bike,Car,Bus',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'fee' => 'required|numeric|min:0',
        ]);

        Parking::create($validated);

        return redirect()->route('parkings.index')->with('success', 'Vehicle entry logged successfully.');
    }

    public function edit(Parking $parking)
    {
        return view('parking.edit', compact('parking'));
    }

    public function update(Request $request, Parking $parking)
    {
        // This update handles either direct edit or exiting the vehicle
        if ($request->has('register_exit')) {
            $validated = $request->validate([
                'exit_time' => 'required|date_format:Y-m-d\TH:i|after_or_equal:entry_time',
                'fee' => 'required|numeric|min:0',
            ]);

            $parking->update([
                'exit_time' => $validated['exit_time'],
                'fee' => $validated['fee'],
            ]);

            // Auto log as Income
            \App\Models\Income::create([
                'title' => 'Parking Fee - ' . $parking->vehicle_number,
                'source' => 'Parking',
                'amount' => $validated['fee'],
                'income_date' => date('Y-m-d', strtotime($validated['exit_time'])),
                // Link to active mela if any exists
                'mela_id' => \App\Models\Mela::where('status', true)->first()->id ?? \App\Models\Mela::first()->id ?? 1,
                'description' => 'Automatic parking exit charge for vehicle ' . $parking->vehicle_number,
            ]);

            return redirect()->route('parkings.index')->with('success', 'Vehicle exit logged & fee registered.');
        }

        $validated = $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'vehicle_type' => 'required|string|in:Bike,Car,Bus',
            'entry_time' => 'required|date_format:Y-m-d\TH:i',
            'exit_time' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:entry_time',
            'fee' => 'required|numeric|min:0',
        ]);

        $parking->update($validated);

        return redirect()->route('parkings.index')->with('success', 'Parking log updated.');
    }

    public function destroy(Parking $parking)
    {
        $parking->delete();
        return redirect()->route('parkings.index')->with('success', 'Parking log deleted.');
    }
}
