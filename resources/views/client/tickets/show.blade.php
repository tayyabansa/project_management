@extends('layouts.dashboard')

@section('title', 'Ticket Inspection')

@section('content')
<div class="mb-8">
    <a href="{{ route('client.tickets.index') }}" class="text-xs font-mono text-teal-600 uppercase tracking-widest font-black mb-4 flex items-center gap-2 hover:text-teal-700 transition">
        <i class="fa-solid fa-arrow-left"></i> Return to Nexus
    </a>
</div>

@if(session('success'))
    <div class="mb-8 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="flex flex-col lg:flex-row gap-8 items-start">
    <!-- Thread Panel -->
    <div class="w-full lg:w-2/3 space-y-6">
        <div class="sharp-card bg-white border border-slate-200 p-8 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <span class="px-2 py-1 text-[10px] font-mono font-black uppercase border border-slate-200 text-slate-500">TKT-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</span>
                <span class="px-2 py-1 text-[9px] font-mono font-black uppercase border 
                    {{ $ticket->status === 'resolved' ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-slate-800 text-slate-100 border-slate-700' }}
                ">
                    Status: {{ str_replace('_', ' ', $ticket->status) }}
                </span>
            </div>
            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter mb-4">{{ $ticket->subject }}</h2>
            <div class="prose prose-sm prose-slate max-w-none mb-6">
                <p class="whitespace-pre-wrap text-slate-600">{{ $ticket->description }}</p>
            </div>
        </div>

        <!-- Messages Loop -->
        <div class="space-y-4">
            <h3 class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mt-8 mb-4 border-b border-slate-200 pb-2">Communication Log</h3>
            
            @forelse($ticket->messages as $msg)
                <div class="sharp-card p-6 border {{ $msg->user_id === auth()->id() ? 'bg-slate-50 border-slate-200' : 'bg-white border-teal-100 border-l-4 border-l-teal-500' }}">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-none bg-slate-900 flex items-center justify-center border-2 border-slate-200 text-teal-400 font-bold uppercase shrink-0">
                            {{ substr($msg->user->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-bold text-sm text-slate-900 uppercase">{{ $msg->user->name }}</span>
                                <span class="text-[10px] font-mono text-slate-400">{{ $msg->created_at->format('M d, H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-600 whitespace-pre-wrap mb-4">{{ $msg->message }}</p>
                            
                            @if($msg->attachments->count() > 0)
                                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-slate-100">
                                    @foreach($msg->attachments as $atch)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($atch->file_path) }}" target="_blank" class="flex items-center gap-2 p-2 bg-slate-100 border border-slate-200 text-[10px] font-mono text-slate-600 uppercase hover:text-teal-600 hover:border-teal-400 transition">
                                            <i class="fa-solid fa-paperclip"></i>
                                            <span class="truncate max-w-[150px]">{{ $atch->file_name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">No additional communications recorded.</p>
            @endforelse
        </div>

        @if($ticket->status !== 'resolved' && $ticket->status !== 'closed')
        <!-- Reply Box -->
        <div class="sharp-card bg-slate-50 border border-slate-300 p-6 mt-8">
            <h3 class="text-[10px] font-mono text-slate-600 uppercase tracking-widest font-black mb-4">Transmit Reply</h3>
            <form action="{{ route('client.tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <textarea name="message" rows="4" class="w-full bg-white border border-slate-200 p-4 text-sm focus:border-teal-500 outline-none transition-all placeholder:text-slate-400 mb-4" placeholder="Type your response here..." required></textarea>
                
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <input type="file" name="attachments[]" multiple class="block text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-[10px] file:font-mono file:font-black file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 transition cursor-pointer">
                    
                    <button type="submit" class="btn-technical px-8 py-3 !bg-slate-900 !text-white font-black hover:!bg-teal-500 transition-colors w-full sm:w-auto">
                        SEND LOG <i class="fa-solid fa-reply ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
        @else
        <div class="mt-8 p-6 border border-teal-200 bg-teal-50 text-center">
            <i class="fa-solid fa-check-circle text-3xl text-teal-500 mb-2"></i>
            <h4 class="text-sm font-bold text-teal-800 uppercase tracking-widest">Ticket Resolved</h4>
            <p class="text-xs text-teal-600 mt-2">This issue string has been marked as resolved by the operational team. If the issue persists, please open a new ticket.</p>
        </div>
        @endif
    </div>

    <!-- Info Panel -->
    <div class="w-full lg:w-1/3 space-y-6">
        <div class="sharp-card bg-slate-950 p-8 text-white relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-[10px] font-mono text-teal-400 uppercase tracking-widest font-black mb-6 border-b border-white/10 pb-2">Telemetry Data</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-[9px] text-slate-500 font-mono uppercase tracking-widest font-bold">Module Link</p>
                        <p class="text-sm font-medium mt-1">{{ $ticket->project->title }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] text-slate-500 font-mono uppercase tracking-widest font-bold">Priority Factor</p>
                        <p class="text-sm font-bold mt-1 uppercase 
                            {{ $ticket->priority === 'critical' ? 'text-red-400' : '' }}
                            {{ $ticket->priority === 'high' ? 'text-orange-400' : '' }}
                            {{ $ticket->priority === 'medium' ? 'text-blue-400' : '' }}
                            {{ $ticket->priority === 'low' ? 'text-slate-300' : '' }}
                        ">{{ $ticket->priority }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] text-slate-500 font-mono uppercase tracking-widest font-bold">Initialization</p>
                        <p class="text-sm font-medium mt-1">{{ $ticket->created_at->format('Y-m-d H:i T') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
