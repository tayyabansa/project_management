@extends('layouts.dashboard')

@section('title', 'Client Portal')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
    <div class="sharp-card p-10 flex items-center justify-between group cursor-pointer hover:border-teal-500/50 transition-all">
        <div>
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2 text-teal-600">Active Workflows</p>
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter group-hover:text-teal-600 transition-colors">{{ str_pad($projectsCount, 2, '0', STR_PAD_LEFT) }}</h4>
        </div>
        <div class="w-16 h-16 bg-slate-50 flex items-center justify-center border border-slate-200 group-hover:bg-teal-50 transition-colors">
            <i class="fa-solid fa-folder-open text-teal-600 text-2xl"></i>
        </div>
    </div>
    
    <div class="sharp-card p-10 flex items-center justify-between border-l-4 border-l-orange-500 group cursor-pointer hover:border-orange-500 transition-all bg-slate-950 text-white relative overflow-hidden">
        <div class="login-visual-grid absolute inset-0 opacity-10"></div>
        <div class="relative z-10">
            <p class="text-[10px] font-mono text-slate-500 uppercase tracking-[0.3em] font-black mb-2 text-teal-400">Security Status</p>
            <h4 class="text-4xl font-black text-white tracking-tighter uppercase italic">ENCRYPTED</h4>
            <p class="mt-2 text-[9px] text-teal-400 font-bold tracking-widest uppercase">SSL_TUNNEL_ESTABLISHED</p>
        </div>
        <i class="fa-solid fa-shield-halved absolute right-[-10px] bottom-[-10px] text-6xl text-white/5 -rotate-12 relative z-10"></i>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Activity Stream -->
    <div class="lg:col-span-2 sharp-card p-10 bg-white shadow-xl min-h-[500px]">
        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-10 border-b border-slate-100 pb-4 flex items-center justify-between font-mono">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-timeline text-teal-500"></i>
                PROJECT_TELEMETRY
            </span>
            <span class="text-[10px] font-mono text-slate-400 lowercase italic tracking-normal">live verification</span>
        </h3>
        
        <div class="space-y-8">
            @forelse ($activities as $log)
            <div class="flex gap-6 group cursor-pointer relative">
                <div class="w-12 h-12 bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200 transition-all group-hover:border-teal-400 group-hover:bg-white @if($log->type === 'success') border-teal-100 @endif">
                    <i class="fa-solid @if($log->type === 'success') fa-circle-check text-teal-500 @else fa-bolt-lightning text-slate-300 @endif group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="flex-1 border-b border-slate-50 pb-6 last:border-0">
                    <div class="flex justify-between items-start mb-1">
                        <div class="text-sm text-slate-600 font-medium leading-tight">
                            <span class="text-slate-950 font-black uppercase tracking-tighter">{{ $log->user->name }}</span> 
                            <span class="text-slate-400 lowercase font-mono tracking-tight">{{ $log->description }}</span> 
                        </div>
                        <span class="text-[10px] font-mono text-slate-300">{{ $log->created_at->format('H:i') }}</span>
                    </div>
                    <p class="text-[10px] font-mono text-slate-400 mt-1 uppercase tracking-[0.2em] font-bold italic">
                        UPLINK_NODE: {{ strtoupper($log->project->title ?? 'SYSTEM') }} | LOG_0x{{$log->id}}
                    </p>
                </div>
            </div>
            @empty
            <div class="py-20 text-center opacity-40 italic">
                <i class="fa-solid fa-ghost text-4xl mb-4 block"></i>
                <p class="text-[10px] font-mono uppercase tracking-[0.4em]">No telemetry detected for your project nodes</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right Sidebar Stat Panels -->
    <div class="space-y-8">
        <div class="sharp-card p-10 bg-white border border-slate-200 shadow-xl">
             <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-8 flex items-center gap-3">
                <i class="fa-solid fa-user-shield text-teal-600"></i>
                Auth Identity
            </h3>
            <div class="flex items-center gap-6 mb-8">
                <div class="w-14 h-14 bg-slate-950 flex items-center justify-center shrink-0 font-black text-teal-400 border border-slate-800">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-slate-950 font-black uppercase tracking-tighter truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[9px] text-teal-600 font-mono italic mt-1 uppercase">AUTHORIZED_CLIENT</p>
                </div>
            </div>
            <div class="space-y-4 pt-6 border-t border-slate-100">
                <a href="{{ route('client.projects.index') }}" class="btn-technical w-full !py-3">
                    <i class="fa-solid fa-folder-tree text-xs"></i>
                    ENTER MODULE COMMAND
                </a>
            </div>
        </div>

        <div class="sharp-card p-10 bg-slate-100/50 border border-slate-200">
            <h3 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black italic mb-6">Service Level</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between text-[10px] font-mono font-bold uppercase tracking-widest">
                    <span class="text-slate-500">Node Maintenance</span>
                    <span class="text-teal-600 italic">OPTIMAL</span>
                </div>
                <div class="w-full h-1.5 bg-slate-200 overflow-hidden">
                    <div class="h-full bg-teal-500 w-[95%]"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
