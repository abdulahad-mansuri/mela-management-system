<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Mela;
use App\Models\Visitor;
use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with('mela');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%");
        }

        if ($request->filled('mela_id')) {
            $query->where('mela_id', $request->input('mela_id'));
        }

        $tickets = $query->orderBy('id', 'desc')->paginate(10);
        $melas = Mela::all();

        return view('ticket.index', compact('tickets', 'melas'));
    }

    public function create()
    {
        $melas = Mela::all();
        return view('ticket.create', compact('melas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visitor_name' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'mela_id' => 'required|exists:melas,id',
            'date' => 'required|date',
            'mobile' => 'nullable|string|max:20',
        ]);

        // Generate unique ticket number: MELA-YYYYMMDD-RAND
        $dateStr = date('Ymd', strtotime($validated['date']));
        $randStr = strtoupper(Str::random(5));
        $ticketNumber = 'TKT-' . $dateStr . '-' . $randStr;

        // Create Ticket
        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'visitor_name' => $validated['visitor_name'],
            'price' => $validated['price'],
            'mela_id' => $validated['mela_id'],
            'date' => $validated['date'],
        ]);

        // Auto Log as Visitor
        Visitor::create([
            'visitor_name' => $validated['visitor_name'] ?? 'Guest',
            'mobile' => $validated['mobile'],
            'ticket_number' => $ticketNumber,
            'entry_date' => $validated['date'],
        ]);

        // Auto Log as Income
        Income::create([
            'title' => 'Ticket Sale - ' . $ticketNumber,
            'source' => 'Ticket Sales',
            'amount' => $validated['price'],
            'income_date' => $validated['date'],
            'mela_id' => $validated['mela_id'],
            'description' => 'Automatic ticket sale log for visitor ' . ($validated['visitor_name'] ?? 'Guest'),
        ]);

        return redirect()->route('tickets.show', $ticket->id)->with('success', 'Ticket issued successfully.');
    }

    public function show(Ticket $ticket)
    {
        return view('ticket.show', compact('ticket'));
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket record deleted.');
    }
}
