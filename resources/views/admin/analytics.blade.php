@extends('layouts.dashboard')

@section('title', 'Global Telemetry & Analytics')

@section('content')
<div class="px-2 py-4 min-h-screen text-slate-900">
    <div class="max-w-[1400px] mx-auto">
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-[0.2em] font-mono">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-teal-600">Mainframe</a>
                    <span>></span>
                    <span class="text-teal-600 font-bold">Telemetry Suite</span>
                </nav>
                <h1 class="text-4xl font-black text-slate-950 tracking-tighter italic uppercase flex items-center gap-4">
                    <span class="w-3 h-10 bg-teal-500 shadow-[0_0_15px_rgba(20,184,166,0.3)]"></span>
                    Operational Intelligence
                </h1>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="px-4 py-2 bg-white border border-slate-200 shadow-sm flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-teal-500 animate-pulse shadow-[0_0_10px_rgba(20,184,166,0.5)]"></div>
                    <span class="text-[10px] font-mono font-bold tracking-widest text-slate-600">CORE SENSORS ACTIVE</span>
                </div>
            </div>
        </div>

        <!-- Metric Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white border border-slate-200 p-6 shadow-sm relative overflow-hidden group">
                <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mb-2 flex items-center gap-2"><i class="fa-solid fa-microchip text-teal-500"></i> Total Modules</div>
                <div class="text-4xl font-black text-slate-950 italic tracking-tighter">{{ $totalProjects }}</div>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-teal-600 font-mono font-bold uppercase">
                    ACTIVE SYSTEM NODES
                </div>
                <!-- sharp corner accent -->
                <div class="absolute -top-1 -right-1 w-4 h-4 border-t-2 border-r-2 border-teal-500"></div>
            </div>
            
            <div class="bg-white border border-slate-200 p-6 shadow-sm relative overflow-hidden group">
                <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mb-2 flex items-center gap-2"><i class="fa-solid fa-list-check text-blue-500"></i> Sub-Process Units</div>
                <div class="text-4xl font-black text-slate-950 italic tracking-tighter">{{ $totalTasks }}</div>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-blue-600 font-mono font-bold uppercase">
                    QUEUED OPERATIONS
                </div>
                <div class="absolute -top-1 -right-1 w-4 h-4 border-t-2 border-r-2 border-blue-500"></div>
            </div>

            <div class="bg-white border border-slate-200 p-6 shadow-sm relative overflow-hidden group">
                <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mb-2 flex items-center gap-2"><i class="fa-solid fa-gauge-high text-amber-500"></i> Global Sync Rate</div>
                <div class="text-4xl font-black text-slate-950 italic tracking-tighter">{{ number_format($averageProgress, 1) }}%</div>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-amber-600 font-mono font-bold uppercase">
                    OVERALL COMPLETION INDEX
                </div>
                <div class="absolute -top-1 -right-1 w-4 h-4 border-t-2 border-r-2 border-amber-500"></div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white border border-slate-200 shadow-sm p-8">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-8 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-chart-pie text-teal-500"></i>
                    Node Distribution (By Status)
                </h3>
                <div class="h-[350px] relative">
                    <canvas id="taskStatusChart"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-200 shadow-sm p-8">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-8 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-radiation text-orange-500"></i>
                    Threat Level Analysis (Priority)
                </h3>
                <div class="h-[350px] relative">
                    <canvas id="taskPriorityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white border border-slate-200 shadow-sm p-8">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-8 flex items-center gap-2 border-b border-slate-100 pb-4">
                    <i class="fa-solid fa-bolt text-amber-500"></i>
                    Operational Velocity (Last 7 Days)
                </h3>
                <div class="h-[300px] relative">
                    <canvas id="velocityChart"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-200 shadow-sm p-8 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-8 flex items-center gap-2 border-b border-slate-100 pb-4">
                        <i class="fa-solid fa-satellite-dish text-teal-500"></i>
                        Module Health
                    </h3>
                    <div class="space-y-6">
                        @foreach($projectStats as $stat)
                        <div>
                            <div class="flex justify-between text-[10px] font-mono mb-2">
                                <span class="uppercase text-slate-500">{{ str_replace('_', ' ', $stat->status) }}</span>
                                <span class="text-slate-950 font-bold">{{ $stat->count }} UNITS</span>
                            </div>
                            <div class="h-1.5 w-full bg-slate-100 overflow-hidden">
                                <div class="h-full {{ $stat->status === 'completed' ? 'bg-teal-500' : ($stat->status === 'in_progress' ? 'bg-cyan-500' : 'bg-slate-400') }}" style="width: {{ $totalProjects > 0 ? ($stat->count / $totalProjects * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <p class="text-[10px] font-mono text-slate-400 font-bold leading-relaxed italic">
                        Real-time telemetry feeds are seamlessly synchronized.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxStatus = document.getElementById('taskStatusChart');
    const ctxPriority = document.getElementById('taskPriorityChart');
    const ctxVelocity = document.getElementById('velocityChart');

    // Chart.js Theme Defaults
    Chart.defaults.color = '#64748b';
    Chart.defaults.font.family = 'JetBrains Mono, monospace';

    // 1. Task Status Chart (Doughnut)
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($taskStatusStats->pluck('status')->map(fn($s) => strtoupper(str_replace('_', ' ', $s)))) !!},
            datasets: [{
                data: {!! json_encode($taskStatusStats->pluck('count')) !!},
                backgroundColor: ['#475569', '#06b6d4', '#f59e0b', '#14b8a6'], // Slate-600, Cyan, Amber, Teal
                borderColor: '#ffffff',
                borderWidth: 4,
                hoverOffset: 20,
                hoverBorderColor: '#14b8a6',
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'rectSharp'
                    }
                }
            }
        }
    });

    // 2. Task Priority Chart (Polar Area)
    new Chart(ctxPriority, {
        type: 'polarArea',
        data: {
            labels: {!! json_encode($taskPriorityStats->pluck('priority')->map(fn($p) => strtoupper($p))) !!},
            datasets: [{
                data: {!! json_encode($taskPriorityStats->pluck('count')) !!},
                backgroundColor: [
                    'rgba(148, 163, 184, 0.4)', // Low
                    'rgba(59, 130, 246, 0.4)',  // Medium
                    'rgba(245, 158, 11, 0.4)',  // High
                    'rgba(244, 63, 94, 0.6)'    // Urgent (Rose-500)
                ],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                r: {
                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                    angleLines: { color: 'rgba(0, 0, 0, 0.05)' },
                    ticks: { display: false }
                }
            },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 3. Velocity Chart (Line)
    new Chart(ctxVelocity, {
        type: 'line',
        data: {
            labels: {!! json_encode($recentCompletions->pluck('date')) !!},
            datasets: [{
                label: 'COMPLETED UNITS',
                data: {!! json_encode($recentCompletions->pluck('count')) !!},
                borderColor: '#14b8a6',
                backgroundColor: 'rgba(20, 184, 166, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#14b8a6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                    ticks: { precision: 0 }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

});
</script>
@endsection
