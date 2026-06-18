<?php

namespace App\Http\Controllers;

use App\Models\Mela;
use Illuminate\Http\Request;

class MelaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $melas = Mela::orderBy('id', 'desc')->get();
        return view('mela.index', compact('melas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mela.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mela_name' => 'required|string|max:255',
            'organizer_name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Mela::create($validated);

        return redirect()->route('mela.index')->with('success', 'Mela created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mela $mela)
    {
        return view('mela.edit', compact('mela'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mela $mela)
    {
        return view('mela.edit', compact('mela'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mela $mela)
    {
        $validated = $request->validate([
            'mela_name' => 'required|string|max:255',
            'organizer_name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $mela->update($validated);

        return redirect()->route('mela.index')->with('success', 'Mela updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mela $mela)
    {
        $mela->delete();

        return redirect()->route('mela.index')->with('success', 'Mela deleted successfully.');
    }
}

