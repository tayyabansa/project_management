@extends('layouts.dashboard')

@section('title', 'Developer Ticket Queue')

@section('content')
<div class="mb-10">
    <h3 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-1">Issue Triangulation</h3>
    <p class="text-sm text-slate-500 font-medium">Bugs and feedback explicitly routed from your assigned modules.</p>
</div>

@if(session('success'))
    <div class="mb-8 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="sharp-card bg-white border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black">
                    <th class="p-5">Node ID</th>
                    <th class="p-5">Module / Client</th>
                    <th class="p-5">Report Subject</th>
                    <th class="p-5">Urgency</th>
                    <th class="p-5">Status</th>
                    <th class="p-5 text-right">Access Link</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 font-medium">
                @forelse($tickets as $ticket)
                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                    <td class="p-5 font-mono text-xs font-bold text-slate-400">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-5">
                        <div class="font-bold text-slate-800">{{ $ticket->project->title }}</div>
                        <div class="text-[9px] font-mono text-slate-400 uppercase mt-1"><i class="fa-solid fa-user-tag mr-1"></i>{{ $ticket->client->name }}</div>
                    </td>
                    <td class="p-5 text-slate-700 font-bold max-w-[200px] truncate" title="{{ $ticket->subject }}">
                        {{ $ticket->subject }}
                    </td>
                    <td class="p-5">
                        <span class="px-2 py-1 text-[9px] font-mono font-black uppercase border 
                            {{ $ticket->priority === 'critical' ? 'bg-red-50 text-red-700 border-red-200' : ($ticket->priority === 'high' ? 'bg-orange-50 text-orange-700 border-orange-200' : 'bg-slate-100 text-slate-600') }}
                        ">
                            {{ $ticket->priority }}
                        </span>
                    </td>
                    <td class="p-5">
                        <span class="px-2 py-1 text-[9px] font-mono font-black uppercase border 
                            {{ $ticket->status === 'resolved' ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-slate-800 text-slate-100 border-slate-700' }}
                        ">
                            {{ str_replace('_', ' ', $ticket->status) }}
                        </span>
                    </td>
                    <td class="p-5 text-right">
                        <a href="{{ route('developer.tickets.show', $ticket) }}" class="btn-technical px-6 py-2 text-[9px]">
                            DIAGNOSE <i class="fa-solid fa-microscope ml-1"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-12 text-center">
                        <div class="flex flex-col items-center justify-center opacity-60">
                            <i class="fa-solid fa-bug-slash text-4xl text-slate-300 mb-4"></i>
                            <p class="text-xs font-mono text-slate-500 uppercase tracking-[0.2em] font-black">Codebase Secure. No active bugs reported.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
