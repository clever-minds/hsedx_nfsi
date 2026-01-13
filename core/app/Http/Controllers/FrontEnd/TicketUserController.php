<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketUserController extends Controller
{
    /**
     * User ke saare tickets
     */
    public function index()
    {
        $bgImg = $this->getBreadcrumb();

        $tickets = Ticket::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('Frontend.user.ticket-list', compact('tickets', 'bgImg'));
    }

    /**
     * Ticket raise form
     */
    public function create()
    {
        $bgImg = $this->getBreadcrumb();

        // 🔒 SAME USER CHECK (open / in_progress)
        $existingTicket = Ticket::where('user_id', auth()->id())
            ->whereIn('status', ['open', 'in_progress'])
            ->first();

        if ($existingTicket) {
            return redirect()->route('user.tickets.index')
                ->with('error', 'You already have an active ticket. Please wait until it is closed.');
        }

        return view('Frontend.user.ticket-create', compact('bgImg'));
    }

    /**
     * Store ticket (same user restriction)
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // 🔒 SAME USER CHECK AGAIN
        $existingTicket = Ticket::where('user_id', auth()->id())
            ->whereIn('status', ['open', 'in_progress'])
            ->first();

        if ($existingTicket) {
            return redirect()->back()
                ->with('error', 'You already have an active ticket.');
        }

        Ticket::create([
            'user_id'     => auth()->id(),
            'subject'     => $request->subject,
            'description' => $request->description,
        ]);

        return redirect()->route('user.tickets.index')
            ->with('success', 'Ticket raised successfully');
    }

    /**
     * Show single ticket (only own ticket)
     */
    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        $bgImg = $this->getBreadcrumb();

        $ticket->load('replies');

        return view('Frontend.user.ticket-view', compact('ticket', 'bgImg'));
    }

    /**
     * User reply on ticket
     */
    public function reply(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        if (in_array($ticket->status, ['resolved', 'closed'])) {
            return back()->with('error', 'This ticket is closed.');
        }

        $request->validate([
            'message' => 'required|string'
        ]);

        TicketReply::create([
            'ticket_id'   => $ticket->id,
            'sender_type' => 'student',
            'message'     => $request->message,
        ]);

        return back()->with('success', 'Reply sent successfully');
    }
}
