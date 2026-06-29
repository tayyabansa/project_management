@extends('layouts.dashboard')

@section('title', 'Global Tickets')

@section('content')
<div class="mb-10">
    <h3 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-1">Global Support Nexus</h3>
    <p class="text-sm text-slate-500 font-medium">Monitor all incoming client issue nodes and developer assignments.</p>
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
                <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-mono text-teal-500 uppercase tracking-widest font-black">
                    <th class="p-5">Ticket ID</th>
                    <th class="p-5">Client Name</th>
                    <th class="p-5">Subject</th>
                    <th class="p-5">Priority</th>
                    <th class="p-5">Status</th>
                    <th class="p-5">Initiated</th>
                    <th class="p-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 font-medium">
                @forelse($tickets as $ticket)
                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors cursor-pointer" onclick="window.location='{{ route('admin.tickets.show', $ticket) }}'">
                    <td class="p-5 font-mono text-xs font-bold text-slate-400">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-5">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-building-user text-slate-300"></i>
                            <span class="font-bold text-slate-800">{{ $ticket->client->name }}</span>
                        </div>
                    </td>
                    <td class="p-5 text-slate-800 font-bold max-w-[200px] truncate" title="{{ $ticket->subject }}">
                        {{ $ticket->subject }}
                        <div class="text-[9px] font-mono text-slate-400 uppercase mt-1">{{ $ticket->project->title }}</div>
                    </td>
                    <td class="p-5">
                        <span class="px-2 py-1 text-[9px] font-mono font-black uppercase border 
                            {{ $ticket->priority === 'critical' ? 'bg-red-50 text-red-700 border-red-200' : '' }}
                            {{ $ticket->priority === 'high' ? 'bg-orange-50 text-orange-700 border-orange-200' : '' }}
                            {{ $ticket->priority === 'medium' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                            {{ $ticket->priority === 'low' ? 'bg-slate-100 text-slate-600 border-slate-200' : '' }}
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
                    <td class="p-5 text-xs">{{ $ticket->created_at->diffForHumans() }}</td>
                    <td class="p-5 text-right">
                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="text-teal-600 hover:text-teal-700 font-bold text-xs uppercase tracking-wider">
                            Manage
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-12 text-center">
                        <div class="flex flex-col items-center justify-center opacity-60">
                            <i class="fa-solid fa-check-double text-4xl text-slate-300 mb-4"></i>
                            <p class="text-xs font-mono text-slate-500 uppercase tracking-[0.2em] font-black">System Nominal. No tickets raised.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
