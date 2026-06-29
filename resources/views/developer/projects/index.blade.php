@extends('layouts.dashboard')

@section('title', 'My Assigned Modules')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h3 class="text-[10px] font-mono text-teal-600 uppercase tracking-[0.4em] font-black mb-1 italic uppercase">Operator Console</h3>
            <h4 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">Assigned Units</h4>
        </div>
        <div class="flex items-stretch shadow-sm">
            <form action="{{ route('developer.projects.index') }}" method="GET" class="flex items-stretch">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="SEARCH ASSIGNED MODULES..." class="px-5 py-2.5 bg-white border border-slate-200 text-[10px] font-mono tracking-widest focus:outline-none focus:border-teal-500 md:w-64 border-r-0 placeholder:text-slate-300">
                <button type="submit" class="bg-slate-950 text-white px-5 hover:bg-teal-600 transition-colors border border-slate-950">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </form>
        </div>
    </div>

@if(session('success'))
    <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    @forelse($projects as $project)
    <div class="sharp-card group bg-white border border-slate-200 p-8 hover:border-teal-400 transition-all duration-300">
        <div class="flex justify-between items-start mb-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-900 flex items-center justify-center text-teal-400 border border-slate-800">
                    <i class="fa-solid fa-microchip text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-black text-slate-950 uppercase tracking-tighter">{{ $project->title }}</h4>
                    <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest">Linked Client: {{ $project->client->name }}</p>
                </div>
            </div>
            <span class="px-3 py-1 text-[9px] font-mono font-black tracking-widest uppercase border {{ 
                $project->status === 'completed' ? 'bg-teal-50 text-teal-700 border-teal-100' : 'bg-slate-50 text-slate-500 border-slate-100' 
            }}">
                {{ str_replace('_', ' ', $project->status) }}
            </span>
        </div>

        <div class="mb-8 p-4 bg-slate-50 border border-slate-100">
            <p class="text-[11px] text-slate-600 font-medium line-clamp-2 leading-relaxed">
                {{ $project->description ?? 'No operational specifications provided for this module.' }}
            </p>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between items-center text-[10px] font-mono text-slate-500 uppercase tracking-widest font-bold">
                <span>Execution Progress</span>
                <span class="text-teal-600">{{ number_format($project->progress) }}%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 border border-slate-200 overflow-hidden">
                <div class="h-full bg-teal-500 transition-all duration-1000 shadow-[0_0_15px_rgba(20,184,166,0.4)]" style="width: {{ $project->progress }}%"></div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
            <div class="flex -space-x-2">
                @foreach($project->developers as $dev)
                    <div title="{{ $dev->name }}" class="w-8 h-8 rounded-none border-2 border-white bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600 uppercase">
                        {{ substr($dev->name, 0, 1) }}
                    </div>
                @endforeach
            </div>
            <a href="{{ route('developer.projects.show', $project) }}" class="btn-technical text-[9px] px-6 py-2.5">
                ACCESS COMMAND CENTER
                <i class="fa-solid fa-arrow-right-long ml-2"></i>
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 bg-white border border-dashed border-slate-200 flex flex-col items-center justify-center">
        <i class="fa-solid fa-folder-open text-5xl text-slate-200 mb-4"></i>
        <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black">No active project nodes assigned to your identity</p>
    </div>
    @endforelse
</div>

<div class="mt-10">
    {{ $projects->links() }}
</div>
@endsection
