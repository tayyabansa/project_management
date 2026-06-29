@extends('layouts.dashboard')

@section('title', 'Project Modules')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h3 class="text-[10px] font-mono text-teal-600 uppercase tracking-[0.4em] font-black mb-1 italic uppercase">Module Command</h3>
            <h4 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">Operational Units</h4>
        </div>
        <div class="flex flex-col md:flex-row items-stretch gap-4">
            <form action="{{ route('admin.projects.index') }}" method="GET" class="flex items-stretch shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="SEARCH MODULE/CLIENT..." class="px-5 py-2.5 bg-white border border-slate-200 text-[10px] font-mono tracking-widest focus:outline-none focus:border-teal-500 md:w-64 border-r-0 placeholder:text-slate-300">
                <button type="submit" class="bg-slate-950 text-white px-5 hover:bg-teal-600 transition-colors border border-slate-950">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </form>
            <a href="{{ route('admin.projects.create') }}" class="btn-technical whitespace-nowrap !py-3">
                <i class="fa-solid fa-folder-plus text-xs"></i>
                INITIALIZE NEW MODULE
            </a>
        </div>
    </div>

@if(session('success'))
    <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

<div class="sharp-card p-0 overflow-hidden shadow-xl border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Project Module</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Assigned Team</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Status</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100 text-right">Commands</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($projects as $project)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200">
                                <i class="fa-solid fa-microchip text-xl"></i>
                            </div>
                            <div>
                                <a href="{{ route('admin.projects.show', $project) }}" class="text-sm text-slate-950 font-bold uppercase tracking-tighter hover:text-teal-600 transition-colors">
                                    {{ $project->title }}
                                </a>
                                <p class="text-[9px] font-mono text-teal-600 uppercase tracking-widest font-bold">Client: {{ $project->client->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex -space-x-3 overflow-hidden">
                            @foreach($project->developers as $dev)
                                <div title="{{ $dev->name }}" class="inline-block h-8 w-8 rounded-none border-2 border-white bg-slate-900 flex items-center justify-center text-[10px] text-teal-400 font-bold uppercase">
                                    {{ substr($dev->name, 0, 1) }}
                                </div>
                            @endforeach
                            @if($project->developers->isEmpty())
                                <span class="text-[10px] font-mono text-orange-500 uppercase font-bold italic">No Operators Assigned</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="w-32">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-[9px] font-mono font-black uppercase tracking-widest {{ 
                                    $project->status === 'completed' ? 'text-teal-600' : 'text-slate-400' 
                                }}">
                                    {{ str_replace('_', ' ', $project->status) }}
                                </span>
                                <span class="text-[9px] font-mono text-slate-400 italic">{{ number_format($project->progress) }}%</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 border border-slate-200 overflow-hidden">
                                <div class="h-full bg-teal-500 transition-all duration-500 shadow-[0_0_10px_rgba(20,184,166,0.5)]" style="width: {{ $project->progress }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.projects.kanban', $project) }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-cyan-600 hover:border-cyan-200 transition-all bg-white" title="Launch Kanban Grid">
                                <i class="fa-solid fa-table-columns text-xs"></i>
                            </a>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-teal-600 hover:border-teal-200 transition-all">
                                <i class="fa-solid fa-code-merge text-xs"></i>
                            </a>

                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('WARNING: CRITICAL MODULE PURGE. CONFIRM SELECTION?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-orange-600 hover:border-orange-200 transition-all" style="background: none;">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-8 py-20 text-center">
                        <i class="fa-solid fa-inbox text-4xl text-slate-200 mb-4 block"></i>
                        <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-bold">No module nodes detected inmainframe</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($projects->hasPages())
    <div class="p-6 bg-slate-50 border-t border-slate-100 mt-10">
        {{ $projects->links() }}
    </div>
    @endif
</div>
@endsection
