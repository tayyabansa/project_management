@extends('layouts.dashboard')

@section('title', 'Module Command Center (Admin)')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO MASTER LIST
    </a>
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <h3 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">{{ $project->title }}</h3>
            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.3rem] font-bold mt-2 italic">Client Authority: {{ $project->client->name }}</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-technical bg-slate-100 !text-slate-600 border border-slate-200 hover:!bg-slate-200 px-6 py-2.5">
                <i class="fa-solid fa-gear"></i>
                CORE CONFIG
            </a>
            <div class="h-10 w-[1px] bg-slate-200 hidden md:block"></div>
            <div class="px-6 py-2 bg-slate-50 border border-slate-100 text-center">
                <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest font-black mb-1">Global Sync</p>
                <p class="text-xl font-black text-teal-600">{{ number_format($project->progress) }}%</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
    <!-- Task Management (Left) -->
    <div class="xl:col-span-2 space-y-10">
        <!-- Task Injection Forge -->
        <div class="sharp-card bg-white border border-slate-200 p-8 shadow-xl">
            <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-8 italic">Task Injection Forge</h4>
            <form action="{{ route('admin.tasks.store', $project) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @csrf
                <div class="md:col-span-2">
                    <input type="text" name="title" required class="input-technical" placeholder="TASK IDENTIFIER (Title)">
                </div>
                <div>
                    <select name="priority" required class="input-technical">
                        <option value="low">LOW PRIORITY</option>
                        <option value="medium" selected>MEDIUM PRIORITY</option>
                        <option value="high">HIGH PRIORITY</option>
                    </select>
                </div>
                <div class="md:col-span-1">
                    <select name="assigned_to" class="input-technical">
                        <option value="">UNASSIGNED NODE</option>
                        @foreach($project->developers as $dev)
                            <option value="{{ $dev->id }}">{{ strtoupper($dev->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-1">
                    <input type="date" name="due_date" class="input-technical">
                </div>
                <div class="md:col-span-1">
                    <button type="submit" class="btn-technical w-full h-full">
                        <i class="fa-solid fa-plus text-xs"></i>
                        INJECT NODE
                    </button>
                </div>
            </form>
        </div>

        <!-- Task Nodes List -->
        <div class="space-y-4">
            <div class="flex items-center justify-between mb-2 px-2">
                <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black">Active Task Nodes</h4>
                <p class="text-[9px] font-mono text-slate-400 uppercase italic">Synchronization calculated automatically</p>
            </div>

            @forelse($project->tasks as $task)
            <div class="sharp-card bg-white border border-slate-200 p-6 flex flex-col md:flex-row md:items-center gap-6 group">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        @php
                            $priorityColor = match($task->priority) {
                                'high' => 'text-orange-500',
                                'medium' => 'text-teal-500',
                                default => 'text-slate-300'
                            };
                        @endphp
                        <i class="fa-solid fa-circle {{ $priorityColor }} text-[8px]"></i>
                        <h5 class="text-sm font-black text-slate-950 uppercase tracking-tighter">{{ $task->title }}</h5>
                        <span class="text-[9px] font-mono text-slate-400 italic">ID: #{{ $task->id }}</span>
                    </div>
                    <div class="flex items-center gap-4 text-[10px] font-mono text-slate-500 uppercase tracking-widest font-bold">
                        <span>Assigned: {{ $task->assignee->name ?? 'SYSTEM' }}</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span>Due: {{ $task->due_date ? $task->due_date->format('Y.m.d') : 'OPEN' }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <span class="text-[9px] font-mono font-black uppercase tracking-[0.2em] {{ $task->status === 'completed' ? 'text-teal-600' : 'text-slate-400' }}">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('PURGE TASK NODE?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-orange-600 hover:border-orange-200 transition-all" style="background:none;">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-20 text-center bg-slate-50 border border-dashed border-slate-200 opacity-60 rounded-sm">
                <i class="fa-solid fa-microchip text-4xl text-slate-200 mb-4 block"></i>
                <p class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black">No task nodes injected into this project module</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right Sidebar Metadata -->
    <div class="space-y-10">
        <div class="sharp-card bg-slate-950 p-8 text-white relative overflow-hidden">
            <div class="login-visual-grid absolute inset-0 opacity-10"></div>
            <div class="relative z-10">
                <h4 class="text-[10px] font-mono text-teal-400 uppercase tracking-[0.4em] font-black mb-8 italic">Module Architecture</h4>
                <div class="space-y-6">
                    <div>
                        <p class="text-[9px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Assigned Personnel</p>
                        <div class="space-y-3">
                            @foreach($project->developers as $dev)
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 bg-slate-800 flex items-center justify-center text-[9px] font-black text-teal-400 border border-slate-700">
                                        {{ substr($dev->name, 0, 1) }}
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-300">{{ $dev->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="pt-6 border-t border-slate-800">
                        <p class="text-[9px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Resource Specs</p>
                        <div class="text-[10px] font-mono text-slate-300 space-y-1">
                            <p>ST_DEPL: {{ $project->created_at->format('Y.m.d') }}</p>
                            <p>ST_DEAD: {{ $project->due_date ? $project->due_date->format('Y.m.d') : 'OPEN' }}</p>
                            <p>ST_TYPE: TECHNICAL_MOD</p>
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
                        <form action="{{ route('files.destroy', $file) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-orange-600" style="background:none;">
                                <i class="fa-solid fa-xmark text-[10px]"></i>
                            </button>
                        </form>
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
                    INJECT ASSET
                </label>
            </form>
        </div>

        <div class="sharp-card bg-white border border-slate-200 p-8">
            <h4 class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black mb-6">Execution Logs</h4>
            <div class="space-y-4">
                <div class="text-[9px] font-mono text-slate-400 leading-relaxed italic border-l-2 border-slate-100 pl-4 py-1">
                    [SYSTEM]: Module initialized and synchronized with all nodes. Waiting for operator tasks to complete.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
