@extends('layouts.dashboard')

@section('title', 'Developer Node')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="sharp-card p-8 group hover:border-teal-400 transition-all cursor-pointer">
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2 text-teal-600">
                Assigned Units</p>
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter">
                {{ str_pad($assignedProjectsCount, 2, '0', STR_PAD_LEFT) }}
            </h4>
        </div>
        <div class="sharp-card p-8 border-l-4 border-l-teal-500 bg-slate-900 shadow-xl group relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity"></div>
            <div class="relative z-10">
                <p
                    class="text-[10px] font-mono text-slate-500 uppercase tracking-[0.3em] font-black mb-2 text-teal-400 uppercase">
                    Operational Status</p>
                <h4 class="text-5xl font-black text-white tracking-tighter uppercase italic">ACTIVE</h4>
                <p class="mt-2 text-[9px] text-teal-400 font-bold tracking-widest uppercase italic tracking-[0.2em]">Node
                    Link Stable</p>
            </div>
        </div>
        <div class="sharp-card p-8 group hover:bg-slate-50 transition-all cursor-pointer">
            <p
                class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-black mb-2 text-orange-600 uppercase">
                Alert Sync</p>
            <h4 class="text-5xl font-black text-slate-900 tracking-tighter">{{ count($activities) }}<span
                    class="text-lg uppercase text-slate-400 ml-2 font-mono italic font-bold">LOGS</span></h4>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Activity Stream -->
        <div class="lg:col-span-2 sharp-card p-10 bg-white shadow-xl min-h-[500px]">
            <h3
                class="text-sm font-black text-slate-900 uppercase tracking-widest mb-10 border-b border-slate-100 pb-4 flex items-center justify-between font-mono">
                <span class="flex items-center gap-3">
                    <i class="fa-solid fa-timeline text-teal-500"></i>
                    NODE_ACTIVITY_STREAM
                </span>
                <span class="text-[10px] font-mono text-slate-400 lowercase italic tracking-normal">assigned
                    telemetry</span>
            </h3>

            <div class="space-y-8">
                @forelse ($activities as $log)
                    <div class="flex gap-6 group cursor-pointer relative">
                        <div
                            class="w-12 h-12 bg-slate-50 flex items-center justify-center shrink-0 border border-slate-200 transition-all group-hover:border-teal-400 group-hover:bg-white @if($log->type === 'success') border-teal-100 @endif">
                            @php
                                $icon = match ($log->type) {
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
                                    <span
                                        class="text-slate-950 font-black uppercase tracking-tighter @if($log->user_id === auth()->id()) text-teal-600 @endif">{{ $log->user->name }}</span>
                                    <span
                                        class="text-slate-400 lowercase font-mono tracking-tight">{{ $log->description }}</span>
                                </div>
                                <span class="text-[10px] font-mono text-slate-300">{{ $log->created_at->format('H:i') }}</span>
                            </div>
                            <p class="text-[10px] font-mono text-slate-400 mt-1 uppercase tracking-[0.2em] font-bold">
                                @if($log->project_id)
                                    MODULE_REF: {{ strtoupper($log->project->title) }} | LOG_ID: {{ $log->id }}
                                @else
                                    SYSTEM_EVNT | LOG_ID: {{ $log->id }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center opacity-40 italic">
                        <i class="fa-solid fa-ghost text-4xl mb-4 block"></i>
                        <p class="text-[10px] font-mono uppercase tracking-[0.4em]">No recent activity logs detected for your
                            node</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Sidebar Stat Panels -->
        <div class="space-y-8">
            <div class="sharp-card p-10 bg-slate-950 text-white relative min-h-[160px] flex flex-col justify-between overflow-hidden shadow-2xl"
                style="z-index: 9;">
                <div class="login-visual-grid absolute inset-0 opacity-10"></div>
                <div class="relative z-10">
                    <h3 class="text-[10px] font-mono text-slate-500 uppercase tracking-[0.4em] font-black italic mb-4">
                        Network Connectivity</h3>
                    <p class="text-xs text-teal-400 font-mono italic flex items-center gap-2 mb-4">
                        <span class="w-1.5 h-1.5 bg-teal-400 rounded-full animate-ping"></span>
                        SYNC_CONNECTED: PUSHER_0x7
                    </p>
                    <div class="text-[9px] font-mono text-slate-400 uppercase tracking-widest leading-loose">
                        <p>IP_TRACE: {{ request()->ip() }}</p>
                        <p>AUTH_METHOD: ROLE_DRIVEN</p>
                        <p>SYNC_VERSION: v12.0.4</p>
                    </div>
                </div>
                <i
                    class="fa-solid fa-satellite-dish absolute right-[-10px] bottom-[-10px] text-7xl text-white/5 -rotate-12"></i>
            </div>

            <div class="sharp-card p-8 bg-white border border-slate-200">
                <div class="flex items-center gap-6 mb-8">
                    <div
                        class="w-14 h-14 bg-slate-100 rounded-none border border-slate-200 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-fingerprint text-teal-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mb-1">Entity
                            Auth</h3>
                        <p class="text-sm text-slate-900 font-bold uppercase tracking-tighter">{{ auth()->user()->name }}
                        </p>
                        <p class="text-[10px] text-teal-600 font-mono italic tracking-widest uppercase">Node Operative</p>
                    </div>
                </div>
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <a href="{{ route('developer.projects.index') }}" class="btn-technical w-full !py-3">
                        <i class="fa-solid fa-folder-tree text-xs"></i>
                        ACCESS WORKSPACE
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection