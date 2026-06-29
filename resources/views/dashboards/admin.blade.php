@extends('layouts.dashboard')

@section('title', 'Admin Mainframe')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
    <!-- Stat Card 1 -->
    <div class="sharp-card p-8 group hover:border-teal-400 transition-all cursor-pointer">
        <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2">Active Projects</p>
        <div class="flex items-end justify-between transition-all">
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter">{{ $stats['projects'] }}</h4>
            <div class="text-teal-500 text-2xl group-hover:scale-110 transition-transform"><i class="fa-solid fa-tower-broadcast"></i></div>
        </div>
        <div class="mt-6 h-[4px] w-full bg-slate-100">
            @php $projPercent = $stats['projects'] > 0 ? ($stats['completed'] / $stats['projects']) * 100 : 0; @endphp
            <div class="h-full bg-teal-500 shadow-[0_0_10px_rgba(20,184,166,0.3)]" style="width: {{ $projPercent }}%"></div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="sharp-card p-8 border-l-4 border-l-teal-500 group hover:bg-slate-50 transition-all cursor-pointer">
        <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2">System Entities</p>
        <div class="flex items-end justify-between transition-all">
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter">{{ $stats['users'] }}</h4>
            <div class="text-teal-500 text-2xl group-hover:scale-110 transition-transform"><i class="fa-solid fa-users-viewfinder"></i></div>
        </div>
        <p class="mt-3 text-[10px] text-teal-600 font-mono font-bold tracking-widest uppercase">Nodes Online</p>
    </div>

    <!-- Stat Card 3 -->
    <div class="sharp-card p-8 group hover:border-orange-400 transition-all cursor-pointer">
        <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2">Completed</p>
        <div class="flex items-end justify-between transition-all">
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter">{{ str_pad($stats['completed'], 2, '0', STR_PAD_LEFT) }}</h4>
            <div class="text-orange-500 text-2xl group-hover:scale-110 transition-transform"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <p class="mt-3 text-[10px] text-orange-600 font-mono font-bold tracking-widest uppercase italic">DEPLOYMENT SUCCESS</p>
    </div>

    <!-- Stat Card 4 -->
    <div class="sharp-card p-8 bg-slate-950 text-white border-none shadow-xl relative overflow-hidden group">
        <div class="login-visual-grid absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity"></div>
        <p class="text-[10px] font-mono text-slate-500 uppercase tracking-[0.3em] font-black mb-2 text-teal-400 relative z-10">Data Integrity</p>
        <div class="flex items-end justify-between transition-all relative z-10">
            <h4 class="text-5xl font-black text-white tracking-tighter leading-none">100%</h4>
            <div class="text-teal-400 text-2xl animate-pulse"><i class="fa-solid fa-shield-halved"></i></div>
        </div>
        <p class="mt-3 text-[10px] text-slate-400 font-mono font-bold tracking-widest uppercase relative z-10">Encryption Active</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Recent Activity -->
    <div class="lg:col-span-2 sharp-card p-10 min-h-[500px] bg-white">
        <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-10 border-b border-slate-100 pb-4 flex items-center justify-between font-mono">
            <span class="flex items-center gap-3">
                <i class="fa-solid fa-timeline text-teal-500"></i>
                SYSTEM ACTIVITY_LOG
            </span>
            <span class="text-[10px] font-mono text-slate-400 lowercase italic tracking-normal">live telemetry</span>
        </h3>
        
        <div class="space-y-8">
            @forelse ($activities as $log)
            <div class="flex gap-6 group cursor-pointer relative">
                <div class="w-12 h-12 bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200 transition-all group-hover:border-teal-400 group-hover:bg-white @if($log->type === 'success') border-teal-100 @endif">
                    @php
                        $icon = match($log->type) {
                            'success' => 'fa-circle-check text-teal-500',
                            'warning' => 'fa-triangle-exclamation text-orange-500',
                            'danger' => 'fa-radiation text-orange-600',
                            default => 'fa-bolt-lightning text-slate-300'
                        };
                    @endphp
                    <i class="fa-solid {{ $icon }} group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="flex-1 border-b border-slate-50 pb-6 last:border-0">
                    <div class="flex justify-between items-start mb-1">
                        <div class="text-sm text-slate-600 font-medium leading-tight">
                            <span class="text-slate-950 font-black uppercase tracking-tighter">{{ $log->user->name }}</span> 
                            <span class="text-slate-400 lowercase font-mono tracking-tight">{{ $log->description }}</span> 
                        </div>
                        <span class="text-[10px] font-mono text-slate-300">{{ $log->created_at->format('H:i') }}</span>
                    </div>
                    <p class="text-[10px] font-mono text-slate-400 mt-1 uppercase tracking-[0.2em] font-bold">
                        @if($log->project_id)
                            MODULE: {{ strtoupper($log->project->title) }} | NODE: 0x{{ $log->id }}F
                        @else
                            SYSTEM_EVNT: 0x{{ $log->id }}F | GLOBAL_UPLINK
                        @endif
                    </p>
                </div>
            </div>
            @empty
            <div class="py-20 text-center opacity-40 italic">
                <i class="fa-solid fa-ghost text-4xl mb-4 block"></i>
                <p class="text-[10px] font-mono uppercase tracking-[0.4em]">No recent telemetry detected</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- System Status -->
    <div class="flex flex-col gap-6">
        <div class="sharp-card p-10 flex-1">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-10 flex items-center gap-3">
                <i class="fa-solid fa-server text-teal-500"></i>
                Core Nodes
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-slate-50 border border-slate-200 flex items-center justify-between group hover:bg-white transition-colors">
                    <span class="text-[10px] font-mono text-slate-500 font-bold">PUSHER BROKER</span>
                    <span class="text-[10px] font-mono text-teal-600 font-black tracking-widest">CONNECTED</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-200 flex items-center justify-between group hover:bg-white transition-colors">
                    <span class="text-[10px] font-mono text-slate-500 font-bold">MYSQL ENGINE</span>
                    <span class="text-[10px] font-mono text-teal-600 font-black tracking-widest">STABLE</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-100 flex items-center justify-between opacity-50">
                    <span class="text-[10px] font-mono text-slate-400 font-bold italic">FIREBASE LINK</span>
                    <span class="text-[10px] font-mono text-slate-400 tracking-widest">STANDBY</span>
                </div>
            </div>
            
            <div class="mt-12">
                <button class="w-full btn-technical text-[10px] py-4">
                    GENERATE REPORT
                    <i class="fa-solid fa-file-export"></i>
                </button>
            </div>
        </div>

        <!-- Mini Info Card -->
        <div class="bg-teal-500 p-8 text-white relative h-32 flex items-center overflow-hidden">
            <div class="relative z-10">
                <p class="text-[10px] font-mono uppercase tracking-[0.3em] font-black opacity-60">System Version</p>
                <h5 class="text-2xl font-black italic tracking-tighter mt-1">NEX-TASK v1.0.4</h5>
            </div>
            <i class="fa-solid fa-rocket absolute right-[-10px] bottom-[-20px] text-8xl text-black/5 -rotate-12"></i>
        </div>
    </div>
</div>
@endsection
