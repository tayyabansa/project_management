@extends('layouts.dashboard')

@section('title', 'Ticket Diagnostics')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <a href="{{ route('developer.tickets.index') }}" class="text-xs font-mono text-teal-600 uppercase tracking-widest font-black flex items-center gap-2 hover:text-teal-700 transition">
        <i class="fa-solid fa-arrow-left"></i> Return to Queue
    </a>
</div>

@if(session('success'))
    <div class="mb-8 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="flex flex-col lg:flex-row gap-8 items-start">
    <div class="w-full lg:w-2/3 space-y-6">
        <div class="sharp-card bg-white border border-slate-200 p-8 shadow-sm">
            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter mb-2">{{ $ticket->subject }}</h2>
            <div class="flex items-center gap-4 text-[10px] font-mono text-slate-400 uppercase tracking-widest font-bold mb-6">
                <span>By: {{ $ticket->client->name }}</span>
                <span>•</span>
                <span>Module: <a href="{{ route('developer.projects.show', $ticket->project_id) }}" class="text-teal-600 hover:underline">{{ $ticket->project->title }}</a></span>
            </div>
            <div class="prose prose-sm prose-slate max-w-none">
                <p class="whitespace-pre-wrap text-slate-600">{{ $ticket->description }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mt-8 mb-4 border-b border-slate-200 pb-2">Diagnostic Data Logs</h3>
            
            @forelse($ticket->messages as $msg)
                <div class="sharp-card p-6 border {{ $msg->is_internal ? 'bg-orange-50 border-orange-200' : 'bg-white border-slate-200' }}">
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <div class="w-10 h-10 rounded-none flex flex-col items-center justify-center shrink-0 
                            {{ $msg->user->role->slug === 'admin' ? 'bg-slate-900 text-teal-400 border-2 border-slate-300' : '' }}
                            {{ $msg->user->role->slug === 'developer' ? 'bg-slate-100 text-slate-800 border border-slate-300' : '' }}
                            {{ $msg->user->role->slug === 'client' ? 'bg-teal-50 text-teal-800 border border-teal-200' : '' }}
                        ">
                            <span class="text-lg font-black">{{ substr($msg->user->name, 0, 1) }}</span>
                            <span class="text-[6px] uppercase tracking-widest">{{ substr($msg->user->role->slug, 0, 3) }}</span>
                        </div>
                        <div class="flex-1 min-w-0 w-full">
                            <div class="flex justify-between items-center mb-2 border-b border-slate-100 pb-2">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-sm text-slate-900 uppercase">{{ $msg->user->name }}</span>
                                    @if($msg->is_internal)
                                        <span class="px-2 py-0.5 text-[8px] font-mono font-black uppercase tracking-widest bg-orange-200 text-orange-800 rounded-sm" title="Clients cannot see this string.">
                                            <i class="fa-solid fa-user-secret mr-1"></i> Internal Dev Log
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[10px] font-mono text-slate-400">{{ $msg->created_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-600 whitespace-pre-wrap">{{ $msg->message }}</p>
                            
                            @if($msg->attachments->count() > 0)
                                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-slate-100">
                                    @foreach($msg->attachments as $atch)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($atch->file_path) }}" target="_blank" class="flex items-center gap-2 p-2 bg-white border border-slate-200 text-[10px] font-mono text-slate-600 uppercase hover:text-teal-600 hover:border-teal-400 transition shadow-sm">
                                            <i class="fa-solid fa-download"></i>
                                            <span class="truncate max-w-[150px]">{{ $atch->file_name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic font-mono">No communication recorded since initialization.</p>
            @endforelse
        </div>

        <div class="sharp-card bg-slate-900 p-8 mt-8 border border-slate-800 shadow-2xl relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h3 class="text-[10px] font-mono text-orange-400 uppercase tracking-widest font-black mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-user-secret"></i> Inject Internal Diagnostic Note
                </h3>
                <p class="text-[9px] text-slate-500 font-mono mb-6 uppercase">Note: Everything transmitted here is highly classified and hidden from User Interface endpoints.</p>
                
                <form action="{{ route('developer.tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-6">
                        <textarea name="message" rows="5" class="w-full bg-slate-950 border border-slate-800 p-4 text-sm text-white focus:border-orange-500 outline-none transition-all placeholder:text-slate-600 font-mono" placeholder="> Record internal technical breakdown..." required></textarea>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-6 justify-between items-center bg-slate-800 p-4 border border-slate-700">
                        <div class="flex-1 w-full">
                            <input type="file" name="attachments[]" multiple class="block text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-[10px] file:font-mono file:font-black file:bg-slate-900 file:text-orange-400 hover:file:bg-slate-950 transition cursor-pointer w-full">
                        </div>
                        
                        <div class="flex items-center gap-6 w-full md:w-auto">
                            <button type="submit" class="btn-technical px-8 py-3 !bg-orange-500 !text-slate-950 font-black hover:!bg-orange-400 focus:outline-none flex-1 md:flex-none justify-center">
                                COMMIT LOG <i class="fa-solid fa-server ml-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="w-full lg:w-1/3 space-y-6">
        <div class="sharp-card bg-white border border-slate-200 p-8">
            <h3 class="text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-6 border-b border-slate-100 pb-2">Status Array</h3>
            
            <div class="space-y-4">
                <div>
                    <p class="text-[9px] text-slate-400 font-mono uppercase tracking-widest font-bold">Node Priority</p>
                    <p class="text-sm font-bold mt-1 uppercase 
                        {{ $ticket->priority === 'critical' ? 'text-red-500' : ($ticket->priority === 'high' ? 'text-orange-500' : 'text-slate-700') }}
                    ">{{ $ticket->priority }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 font-mono uppercase tracking-widest font-bold">Current Flag</p>
                    <p class="text-sm font-bold mt-1 uppercase text-slate-700">{{ str_replace('_', ' ', $ticket->status) }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 font-mono uppercase tracking-widest font-bold">Initialization Signature</p>
                    <p class="text-xs font-mono text-slate-600 mt-1">{{ $ticket->created_at->format('Y-m-d H:i:s') }}</p>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-[9px] text-slate-400 font-mono mb-2 uppercase">Status Override Override Authority:</p>
                <p class="text-[10px] font-mono text-slate-500 bg-slate-50 p-3 italic">"Node status and priority matrices remain under absolute Level-4 Admin clearance."</p>
            </div>
        </div>
    </div>
</div>
@endsection
