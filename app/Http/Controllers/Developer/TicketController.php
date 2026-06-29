<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketAttachment;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        
        // Find tickets strictly belonging to projects the developer is assigned to
        $tickets = Ticket::with(['project', 'client'])
            ->whereHas('project', function($query) use ($userId) {
                $query->whereHas('developers', function($q) use ($userId) {
                    $q->where('users.id', $userId);
                });
            })->latest()->get();

        return view('developer.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $userId = auth()->id();

        // Verify the developer is assigned to the project for this ticket
        $isAssigned = $ticket->project->developers()->where('users.id', $userId)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not assigned to the project linked to this support ticket.');
        }

        $ticket->load(['project', 'client', 'messages.user', 'messages.attachments']);
        return view('developer.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $userId = auth()->id();
        
        $isAssigned = $ticket->project->developers()->where('users.id', $userId)->exists();
        if (!$isAssigned) abort(403);

        $request->validate([
            'message' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240'
        ]);

        // CRITICAL ADMIN FILTER: Developers ALWAYS post internal messages
        $reply = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_internal' => true 
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                TicketAttachment::create([
                    'ticket_message_id' => $reply->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientOriginalExtension(),
                ]);
            }
        }

        return back()->with('success', 'Internal Note Added successfully.');
    }
}
