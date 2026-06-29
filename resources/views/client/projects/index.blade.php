@extends('layouts.dashboard')

@section('title', 'Executive Portfolio')

@section('content')
<div class="mb-10">
    <h3 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-1">Corporate Initiatives</h3>
    <p class="text-sm text-slate-500 font-medium">Monitor your active operational modules and deployment metrics</p>
</div>

<div class="mb-12 sharp-card p-10 bg-slate-950 text-white relative overflow-hidden shadow-2xl">
    <div class="login-visual-grid absolute inset-0 opacity-10"></div>
    <div class="relative z-10">
        <h3 class="text-[10px] font-mono text-teal-400 uppercase tracking-[0.4em] font-black mb-6 italic">Initiative Search</h3>
        <form action="{{ route('client.projects.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <i class="fa-solid fa-satellite absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ENTER MODULE KEYWORD OR OPS_CODE..." 
                       class="w-full bg-white/5 border border-white/10 py-4 px-12 text-sm font-mono focus:border-teal-400 focus:bg-white/10 outline-none transition-all placeholder:text-slate-600">
            </div>
            <button type="submit" class="btn-technical px-10 !bg-teal-500 !text-slate-950 hover:!bg-teal-400 transition-all font-black">
                EXECUTE SEARCH
            </button>
            @if(request('search'))
                <a href="{{ route('client.projects.index') }}" class="btn-technical px-6 !bg-slate-800 hover:!bg-slate-700">
                    CLEAR
                </a>
            @endif
        </form>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($projects as $project)
    <div class="sharp-card group bg-white border border-slate-200 p-0 hover:border-teal-400 transition-all duration-500 shadow-lg shadow-slate-200/50">
        <div class="p-8">
            <div class="flex justify-between items-start mb-6">
                <div class="w-12 h-12 bg-slate-50 flex items-center justify-center text-slate-900 border border-slate-100 group-hover:bg-slate-900 group-hover:text-teal-400 transition-all duration-300">
                    <i class="fa-solid fa-building-columns text-xl"></i>
                </div>
                <span class="px-3 py-1 text-[9px] font-mono font-black tracking-widest uppercase border {{ 
                    $project->status === 'completed' ? 'bg-teal-50 text-teal-700 border-teal-100' : 'bg-orange-50 text-orange-700 border-orange-100' 
                }}">
                    {{ str_replace('_', ' ', $project->status) }}
                </span>
            </div>

            <h4 class="text-xl font-black text-slate-950 uppercase tracking-tighter mb-2">{{ $project->title }}</h4>
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-bold mb-6 italic">Target Sync: {{ $project->due_date ? $project->due_date->format('Y.m.d') : 'TBD' }}</p>

            <div class="space-y-4 mb-8">
                <div class="flex justify-between items-center text-[10px] font-mono text-slate-500 uppercase tracking-[0.2rem] font-black">
                    <span>VITAL SYNC</span>
                    <span class="text-teal-600 font-black">{{ number_format($project->progress) }}%</span>
                </div>
                <div class="w-full h-3 bg-slate-50 border border-slate-100 overflow-hidden relative">
                    <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                    <div class="h-full bg-teal-500 transition-all duration-1000 relative z-10 shadow-[0_0_15px_rgba(20,184,166,0.3)]" style="width: {{ $project->progress }}%"></div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex -space-x-2">
                    @foreach($project->developers->take(3) as $dev)
                        <div title="Operator node" class="w-8 h-8 rounded-none border-2 border-white bg-slate-900 flex items-center justify-center text-[9px] font-bold text-teal-400 uppercase">
                            {{ substr($dev->name, 0, 1) }}
                        </div>
                    @endforeach
                    @if($project->developers->count() > 3)
                        <div class="w-8 h-8 rounded-none border-2 border-white bg-slate-100 flex items-center justify-center text-[9px] font-bold text-slate-400 uppercase">
                            +{{ $project->developers->count() - 3 }}
                        </div>
                    @endif
                </div>
                <a href="{{ route('client.projects.show', $project) }}" class="btn-technical text-[9px] px-6 py-2">
                    OPEN PULSE
                    <i class="fa-solid fa-chart-pie ml-2"></i>
                </a>
            </div>
        </div>
        <div class="h-1 w-full bg-slate-100 group-hover:bg-teal-500 transition-all duration-500"></div>
    </div>
    @empty
    <div class="col-span-full py-24 bg-white border border-dashed border-slate-200 flex flex-col items-center justify-center opacity-60">
        <i class="fa-solid fa-folder-closed text-6xl text-slate-200 mb-6"></i>
        <p class="text-xs font-mono text-slate-400 uppercase tracking-[0.5em] font-black">No initiatives currently deployed in your node</p>
    </div>
    @endforelse
</div>

<div class="mt-12">
    {{ $projects->links() }}
</div>
@endsection
