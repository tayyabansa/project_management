<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketAttachment;
use App\Notifications\TicketCreatedNotification;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $tickets = Ticket::with('project')->where('client_id', $userId)->latest()->get();
        return view('client.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $userId = auth()->id();
        $projects = Project::where('client_id', $userId)->get();
        return view('client.tickets.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'attachments.*' => 'nullable|file|max:10240' // 10MB individual limit
        ]);

        $ticket = Ticket::create([
            'project_id' => $request->project_id,
            'client_id' => auth()->id(),
            'subject' => $request->subject,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open'
        ]);

        // Support direct initial message if the design pattern requires it
        $initialMessage = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->description,
            'is_internal' => false
        ]);

        // Process Attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                TicketAttachment::create([
                    'ticket_message_id' => $initialMessage->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientOriginalExtension(),
                ]);
            }
        }

        // Notify Admin and Developers
        $project = Project::with(['client', 'developers'])->find($ticket->project_id);
        
        // Notify Admins
        $admins = \App\Models\User::where('role_id', \App\Models\Role::where('slug', 'admin')->first()->id)->get();
        \Illuminate\Support\Facades\Notification::send($admins, new TicketCreatedNotification($ticket));

        // Notify Project Developers
        if ($project->developers->count() > 0) {
            \Illuminate\Support\Facades\Notification::send($project->developers, new TicketCreatedNotification($ticket));
        }

        return redirect()->route('client.tickets.show', $ticket->id)->with('success', 'Support Ticket Raised Successfully! Our team is reviewing it.');
    }

    public function show(Ticket $ticket)
    {
        if ($ticket->client_id !== auth()->id()) abort(403);

        $ticket->load(['project', 'messages' => function($query) {
            $query->where('is_internal', false)->with('user', 'attachments');
        }]);

        return view('client.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        if ($ticket->client_id !== auth()->id()) abort(403);

        $request->validate([
            'message' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240'
        ]);

        $reply = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_internal' => false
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

        return back()->with('success', 'Reply Added!');
    }
}
