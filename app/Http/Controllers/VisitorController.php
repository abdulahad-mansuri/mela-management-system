<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('visitor_name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%");
            });
        }

        $visitors = $query->orderBy('id', 'desc')->paginate(10);

        return view('visitor.index', compact('visitors'));
    }

    public function create()
    {
        return view('visitor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visitor_name' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'ticket_number' => 'required|string|max:255',
            'entry_date' => 'required|date',
        ]);

        Visitor::create($validated);

        return redirect()->route('visitors.index')->with('success', 'Visitor log added successfully.');
    }

    public function edit(Visitor $visitor)
    {
        return view('visitor.edit', compact('visitor'));
    }

    public function update(Request $request, Visitor $visitor)
    {
        $validated = $request->validate([
            'visitor_name' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'ticket_number' => 'required|string|max:255',
            'entry_date' => 'required|date',
        ]);

        $visitor->update($validated);

        return redirect()->route('visitors.index')->with('success', 'Visitor log updated successfully.');
    }

    public function destroy(Visitor $visitor)
    {
        $visitor->delete();
        return redirect()->route('visitors.index')->with('success', 'Visitor log deleted.');
    }
}
