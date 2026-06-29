@extends('layouts.dashboard')

@section('title', 'Kanban Board - ' . $project->title)

@section('content')
<div class="px-2 py-4 min-h-screen text-slate-900">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-teal-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('admin.projects.index') }}" class="hover:text-teal-600 transition-colors">Projects</a>
                    <span>/</span>
                    <span class="text-slate-700 font-medium">{{ $project->title }}</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-950 tracking-tighter flex items-center gap-3 italic uppercase">
                    <div class="w-2 h-8 bg-teal-500 shadow-[0_0_15px_rgba(20,184,166,0.3)]"></div>
                    Project Kanban Grid
                </h1>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="px-6 py-2 bg-white border border-slate-200 shadow-sm">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em] mb-1">Completion Index</div>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-1.5 w-32 bg-slate-100 overflow-hidden">
                            <div id="project-progress-bar" class="h-full bg-teal-500 transition-all duration-700 shadow-[0_0_10px_rgba(20,184,166,0.3)]" style="width: {{ $project->progress }}%"></div>
                        </div>
                        <span id="project-progress-text" class="text-sm font-mono font-bold text-teal-600">{{ $project->progress }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanban Board -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-start">
            @php
                $columns = [
                    'pending' => ['name' => 'Initial Phase', 'icon' => 'lucide:box', 'color' => 'slate-400'],
                    'in_progress' => ['name' => 'Active Execution', 'icon' => 'lucide:activity', 'color' => 'cyan-500'],
                    'review' => ['name' => 'Validation Layer', 'icon' => 'lucide:eye', 'color' => 'amber-500'],
                    'completed' => ['name' => 'Secured Assets', 'icon' => 'lucide:check-circle', 'color' => 'teal-500']
                ];
            @endphp

            @foreach($columns as $status => $meta)
            <div class="flex flex-col h-full bg-slate-50 border border-slate-200 p-4 transition-all hover:bg-slate-100/50 group">
                <div class="flex items-center justify-between mb-4 px-2">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-{{ $meta['color'] }} shadow-[0_0_8px_currentColor]"></div>
                        <h3 class="font-bold text-slate-800 uppercase tracking-widest text-[10px]">{{ $meta['name'] }}</h3>
                    </div>
                    <span class="text-[10px] font-bold bg-white border border-slate-200 text-slate-500 px-2.5 py-0.5 rounded-full shadow-sm count-badge">{{ $boardData[$status]->count() }}</span>
                </div>

                <div id="column-{{ $status }}" 
                     data-status="{{ $status }}"
                     class="flex-1 min-h-[500px] space-y-4 kanban-column p-1 transition-colors duration-300"
                >
                    @foreach($boardData[$status] as $task)
                        <div data-id="{{ $task->id }}" 
                             class="task-card bg-white border border-slate-200 p-4 shadow-sm cursor-grab active:cursor-grabbing hover:border-teal-400 hover:shadow-md transition-all group/card relative pt-5"
                        >
                            <!-- Decorator -->
                            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-white/5 to-transparent -rotate-45 translate-x-8 -translate-y-8 pointer-events-none"></div>

                            <div class="flex items-start justify-between gap-3 mb-3 relative z-10">
                                <h4 class="text-sm font-bold text-slate-900 group-hover/card:text-teal-600 transition-colors leading-tight line-clamp-2">
                                    {{ $task->title }}
                                </h4>
                            </div>

                            <div class="flex flex-wrap gap-2 mb-4 relative z-10">
                                <span class="text-[10px] px-2 py-0.5 rounded-none bg-slate-50 text-slate-500 font-mono font-bold flex items-center gap-1 border border-slate-200">
                                    #{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                @php
                                    $priorityColors = [
                                        'low' => 'text-slate-500 bg-slate-100 border-slate-200',
                                        'medium' => 'text-blue-600 bg-blue-50 border-blue-200',
                                        'high' => 'text-orange-600 bg-orange-50 border-orange-200',
                                        'urgent' => 'text-red-600 bg-red-50 border-red-200',
                                    ];
                                @endphp
                                <span class="text-[10px] px-2 py-0.5 rounded-none {{ $priorityColors[$task->priority] ?? $priorityColors['low'] }} border font-black uppercase tracking-wider">
                                    {{ $task->priority }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between relative z-10 mt-6 pt-4 border-t border-slate-100">
                                <div class="flex -space-x-2">
                                    @if($task->assignee)
                                        <div class="w-8 h-8 rounded-none bg-slate-900 flex items-center justify-center text-[10px] font-black uppercase text-teal-400 border-2 border-white ring-1 ring-slate-100 shadow-sm" title="{{ $task->assignee->name }}">
                                            {{ substr($task->assignee->name, 0, 1) }}
                                        </div>
                                    @else
                                        <div class="w-8 h-8 rounded-none bg-slate-100 border-2 border-white shadow-sm flex items-center justify-center" title="Unassigned">
                                            <i class="fa-solid fa-user-xmark text-slate-400 text-[10px]"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="text-[10px] text-slate-400 font-mono italic font-bold">
                                    {{ $task->due_date ? $task->due_date->format('M d') : 'NO LIMIT' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .kanban-column.sortable-ghost {
        @apply bg-teal-50 border-2 border-dashed border-teal-200;
    }
    
    .task-card.sortable-ghost {
        @apply opacity-30 border-dashed border-teal-400;
    }
    
    .task-card.sortable-drag {
        @apply scale-100 rotate-2 shadow-xl shadow-teal-500/10 border-teal-400 bg-white z-50;
    }

    /* Custom Scrollbar for columns */
    .kanban-column::-webkit-scrollbar {
        width: 4px;
    }
    .kanban-column::-webkit-scrollbar-track {
        background: transparent;
    }
    .kanban-column::-webkit-scrollbar-thumb {
        background: #e2e8f0;
    }
    .kanban-column:hover::-webkit-scrollbar-thumb {
        background: #cbd5e1;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const columns = ['pending', 'in_progress', 'review', 'completed'];
    const board = {};
    const readOnly = {{ isset($readOnly) && $readOnly ? 'true' : 'false' }};

    if (readOnly) {
        document.querySelectorAll('.task-card').forEach(card => {
            card.classList.remove('cursor-grab', 'active:cursor-grabbing');
            card.classList.add('cursor-default');
        });
    }

    columns.forEach(status => {
        const el = document.getElementById(`column-${status}`);
        board[status] = Sortable.create(el, {
            group: 'kanban',
            animation: 150,
            disabled: readOnly,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            draggable: '.task-card',
            onEnd: function(evt) {
                const taskId = evt.item.dataset.id;
                const newStatus = evt.to.dataset.status;
                const oldStatus = evt.from.dataset.status;

                if (newStatus !== oldStatus) {
                    updateTaskStatus(taskId, newStatus, evt.item, evt.to, evt.from);
                }
            }
        });
    });

    async function updateTaskStatus(taskId, status, itemEl, toCol, fromCol) {
        @if(isset($readOnly) && $readOnly)
            return;
        @endif

        // Optimistic update of counts
        updateColumnCounts();

        // Create feedback overlay
        const feedback = document.createElement('div');
        feedback.className = 'absolute inset-0 bg-teal-500/10 flex items-center justify-center backdrop-blur-[2px] z-20 transition-all duration-500';
        feedback.innerHTML = '<div class="bg-slate-900 text-white text-[8px] font-mono p-2 uppercase tracking-widest animate-pulse">Syncing_Node...</div>';
        itemEl.appendChild(feedback);

        try {
            const rolePrefix = '{{ auth()->user()->role->slug }}';
            const response = await fetch(`/${rolePrefix}/tasks/${taskId}/kanban-update`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            });

            const data = await response.json();

            if (data.success) {
                // Success feedback
                feedback.innerHTML = '<div class="bg-teal-500 text-slate-900 text-[8px] font-mono p-2 uppercase tracking-widest font-black">Success_Uplink</div>';
                setTimeout(() => feedback.remove(), 600);
                
                // Update global progress
                if (data.progress !== undefined) {
                    const progressBar = document.getElementById('project-progress-bar');
                    const progressText = document.getElementById('project-progress-text');
                    progressBar.style.width = `${data.progress}%`;
                    progressText.innerText = `${data.progress}%`;
                }
            } else {
                throw new Error(data.message || 'Transmission failed');
            }
        } catch (error) {
            console.error('Teleportation Failure:', error);
            feedback.remove();
            // Revert movement on failure
            fromCol.appendChild(itemEl);
            updateColumnCounts();
            alert('Failed to synchronize status with Command Center. Connection unstable.');
        }
    }

    function updateColumnCounts() {
        columns.forEach(status => {
            const col = document.getElementById(`column-${status}`);
            // Fix: target the parent container to find the sibling header badge
            const badge = col.parentElement.querySelector('.count-badge');
            if (badge) {
                badge.innerText = col.querySelectorAll('.task-card').length;
            }
        });
    }
});
</script>
@endsection
