@extends('layouts.dashboard')

@section('title', 'Module Command Center')

@section('content')
<div class="mb-10">
    <a href="{{ route('developer.projects.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO ASSIGNMENTS
    </a>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h3 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">{{ $project->title }}</h3>
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3rem] font-bold mt-2">Uplink established with {{ $project->client->name }} Authority</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest font-bold mb-1">Module Deadline</p>
                <p class="text-sm font-black text-slate-950 uppercase tracking-tighter">
                    {{ $project->due_date ? $project->due_date->format('Y.m.d') : 'UNDEFINED' }}
                </p>
            </div>
            <div class="w-12 h-12 bg-slate-900 flex items-center justify-center text-teal-400 border border-slate-800">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Left: Tasks -->
    <div class="lg:col-span-2 space-y-8">
        <div class="flex items-center justify-between">
            <h4 class="text-xs font-mono text-slate-400 uppercase tracking-[0.4em] font-black">Execution Tasks</h4>
            <span class="text-[10px] font-mono font-bold text-teal-600 bg-teal-50 px-3 py-1 border border-teal-100 uppercase tracking-widest">
                {{ $project->tasks->where('status', 'completed')->count() }} / {{ $project->tasks->count() }} SYNCED
            </span>
        </div>

        <div class="space-y-4">
            @forelse($project->tasks as $task)
            <div class="sharp-card bg-white border border-slate-200 p-6 flex flex-col md:flex-row md:items-center gap-6 group hover:border-teal-300 transition-all">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        @php
                            $priorityClass = match($task->priority) {
                                'high' => 'text-orange-500',
                                'medium' => 'text-teal-500',
                                default => 'text-slate-400'
                            };
                        @endphp
                        <i class="fa-solid fa-bolt-lightning text-xs {{ $priorityClass }}"></i>
                        <h5 class="text-sm font-black text-slate-900 uppercase tracking-tighter">{{ $task->title }}</h5>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed line-clamp-1 italic">{{ $task->description }}</p>
                </div>

                <div class="flex items-center gap-4">
                    <form action="{{ route('developer.tasks.updateStatus', $task) }}" method="POST" class="flex items-center gap-1 bg-slate-50 p-1 border border-slate-200">
                        @csrf
                        @foreach(['pending', 'in_progress', 'review', 'completed'] as $status)
                            <button name="status" value="{{ $status }}" class="w-8 h-8 flex items-center justify-center text-[9px] font-mono font-black uppercase transition-all {{ $task->status === $status ? 'bg-slate-900 text-teal-400' : 'text-slate-300 hover:text-slate-600 hover:bg-slate-100' }}" title="{{ strtoupper(str_replace('_', ' ', $status)) }}">
                                <i class="fa-solid fa-{{ 
                                    match($status) {
                                        'pending' => 'clock',
                                        'in_progress' => 'spinner',
                                        'review' => 'eye',
                                        'completed' => 'check-double',
                                    }
                                }}"></i>
                            </button>
                        @endforeach
                    </form>
                </div>
            </div>
            @empty
            <div class="py-16 text-center bg-slate-50/50 border border-dashed border-slate-200">
                <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black">Waiting for Admin to initialize task nodes...</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right: Sidebar Info -->
    <div class="space-y-8">
        <div class="sharp-card bg-slate-950 p-8 text-white relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h4 class="text-[10px] font-mono text-teal-400 uppercase tracking-[0.4em] font-black mb-6 italic">Module Statistics</h4>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between text-[11px] font-mono uppercase tracking-widest mb-2">
                            <span>Global Sync</span>
                            <span class="text-teal-400">{{ number_format($project->progress) }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-800 rounded-none overflow-hidden">
                            <div class="h-full bg-teal-500 shadow-[0_0_15px_rgba(20,184,166,0.8)]" style="width: {{ $project->progress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sharp-card bg-white border border-slate-200 p-8">
            <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-6">Digital Vault (Attachments)</h4>
            
            <div class="space-y-4 mb-6">
                @forelse($project->attachments as $file)
                <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-100 group hover:border-teal-200 transition-all">
                    <div class="flex items-center gap-3 min-w-0">
                        <i class="fa-solid fa-file-invoice text-slate-400 group-hover:text-teal-500 transition-colors"></i>
                        <div class="min-w-0">
                            <p class="text-[10px] font-black text-slate-900 truncate uppercase tracking-tighter">{{ $file->name }}</p>
                            <p class="text-[8px] font-mono text-slate-400">{{ number_format($file->size / 1024, 1) }} KB</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('files.download', $file) }}" class="text-slate-400 hover:text-teal-600">
                            <i class="fa-solid fa-cloud-arrow-down text-[10px]"></i>
                        </a>
                        @if($file->uploaded_by === auth()->id())
                        <form action="{{ route('files.destroy', $file) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-orange-600" style="background:none;">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-[9px] font-mono text-slate-400 italic">No external assets linked to this module.</p>
                @endforelse
            </div>

            <form action="{{ route('files.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="attachable_id" value="{{ $project->id }}">
                <input type="hidden" name="attachable_type" value="App\Models\Project">
                <input type="file" name="file" required class="hidden" id="projectFile" onchange="this.form.submit()">
                <label for="projectFile" class="btn-technical w-full !bg-slate-50 !text-slate-600 border border-dashed border-slate-200 hover:!bg-teal-50 hover:!border-teal-200 hover:!text-teal-600 py-3 cursor-pointer">
                    <i class="fa-solid fa-upload text-xs"></i>
                    UPLOAD PROJECT ASSET
                </label>
            </form>
        </div>

        <div class="sharp-card bg-white border border-slate-200 p-8">
            <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-6">Assigned Nodes</h4>
            <div class="space-y-4">
                @foreach($project->developers as $dev)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-slate-100 flex items-center justify-center text-[10px] font-black text-slate-600 border border-slate-200">
                        {{ substr($dev->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-slate-900 uppercase tracking-tighter">{{ $dev->name }}</p>
                        <p class="text-[9px] font-mono text-teal-600 font-bold uppercase tracking-widest">Developer</p>
                    </div>
                    @if($dev->id === auth()->id())
                        <span class="ml-auto w-2 h-2 bg-teal-500 rounded-full animate-pulse" title="Your Node"></span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
