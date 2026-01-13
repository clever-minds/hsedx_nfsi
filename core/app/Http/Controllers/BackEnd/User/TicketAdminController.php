<?php

namespace App\Http\Controllers\BackEnd\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    /**
     * All tickets list
     */
    public function index(Request $request)
    {
        $tickets = Ticket::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->latest()
            ->paginate(15);

        return view('backend.ticket-raise.index', compact('tickets'));
    }

    /**
     * Ticket detail page
     */
public function show($id)
{
    $ticket = Ticket::with('user')
        ->with(['replies' => function ($q) {
            $q->orderBy('created_at', 'asc'); // 🔥 FINAL FIX
        }])
        ->findOrFail($id);

    return view('backend.ticket-raise.show', compact('ticket'));
}



    /**
     * Admin reply on ticket
     */
    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        TicketReply::create([
            'ticket_id'  => $ticket->id,
            'sender_type'=> 'admin',
            'message'    => $request->message,
        ]);

        // Auto move ticket to in_progress
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return redirect()->back()->with('success', 'Reply sent successfully');
    }

    /**
     * Update ticket status
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed'
        ]);

        $ticket->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Ticket status updated');
    }

  
}
