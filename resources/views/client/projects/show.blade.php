@extends('layouts.dashboard')

@section('title', 'Project Pulse')

@section('content')
<div class="mb-10">
    <a href="{{ route('client.projects.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO PORTFOLIO
    </a>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h3 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">{{ $project->title }}</h3>
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3rem] font-bold mt-2">Strategic Deployment Phase: {{ strtoupper(str_replace('_', ' ', $project->status)) }}</p>
        </div>
        <div class="flex items-center gap-8 bg-slate-50 p-6 border border-slate-100 shadow-sm relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-5"></div>
            <div class="relative z-10 text-center">
                <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest font-black mb-1">Vitality</p>
                <p class="text-2xl font-black text-teal-600">{{ number_format($project->progress) }}%</p>
            </div>
            <div class="h-10 w-[1px] bg-slate-200"></div>
            <div class="relative z-10 text-center">
                <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest font-black mb-1">Nodes</p>
                <p class="text-2xl font-black text-slate-950">{{ $project->developers->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Left: Project Overview & Milestones -->
    <div class="lg:col-span-2 space-y-10">
        <div class="sharp-card bg-white border border-slate-200 p-10">
            <h4 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-8 italic border-b border-slate-50 pb-4">Operational Status</h4>
            <div class="prose prose-slate max-w-none text-slate-600 font-medium leading-relaxed italic">
                {{ $project->description ?? 'Initial parameters set. Operational specifications are being finalized by the technical node leads.' }}
            </div>
        </div>

        <div class="space-y-6">
            <h4 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black border-l-4 border-teal-500 pl-4">Delivery Milestones</h4>
            <div class="grid grid-cols-1 gap-4">
                @forelse($project->tasks as $task)
                <div class="bg-white border border-slate-100 p-6 flex items-center justify-between group hover:bg-slate-50 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 flex items-center justify-center border {{ $task->status === 'completed' ? 'bg-teal-500 border-teal-500 text-white' : 'border-slate-200 text-slate-400' }}">
                            <i class="fa-solid {{ $task->status === 'completed' ? 'fa-check' : 'fa-spinner fa-spin-pulse' }} text-xs"></i>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-slate-900 uppercase tracking-tighter">{{ $task->title }}</h5>
                            <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest">{{ strtoupper(str_replace('_', ' ', $task->status)) }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center bg-slate-50 border border-dashed border-slate-200 opacity-50">
                    <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">Awaiting task node initialization...</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right: Team & Metadata -->
    <div class="space-y-10">
        <div class="sharp-card bg-slate-900 p-8 text-white">
            <h4 class="text-[10px] font-mono text-teal-400 uppercase tracking-[0.4em] font-black mb-8 italic">Assigned Nodes</h4>
            <div class="space-y-6">
                @foreach($project->developers as $dev)
                <div class="flex items-center gap-4 group">
                    <div class="w-10 h-10 bg-slate-800 flex items-center justify-center text-[11px] font-black text-teal-400 border border-slate-700 group-hover:bg-teal-500 group-hover:text-white transition-all">
                        {{ substr($dev->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-white uppercase tracking-tighter">{{ $dev->name }}</p>
                        <p class="text-[9px] font-mono text-slate-500 uppercase tracking-widest font-bold">System Operator</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="sharp-card bg-white border border-slate-200 p-8">
            <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-6">Delivery Matrix</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black">Initialization</span>
                    <span class="text-[10px] font-mono text-slate-900 font-bold uppercase">{{ $project->created_at->format('Y.m.d') }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black">Target Sync</span>
                    <span class="text-[10px] font-mono text-orange-600 font-bold uppercase">{{ $project->due_date ? $project->due_date->format('Y.m.d') : 'TBD' }}</span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black">Architecture</span>
                    <span class="text-[10px] font-mono text-teal-600 font-bold uppercase">SECURE_NODE_V1</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
