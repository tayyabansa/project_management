<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // 1. Mission Success Rate (Project Completion Trends)
        $projectStats = Project::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // 2. Node Distribution (Tasks by Status)
        $taskStatusStats = Task::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // 3. Threat Level Analysis (Tasks by Priority)
        $taskPriorityStats = Task::select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->get();

        // 4. Operational Velocity (Tasks completed in last 7 days)
        $recentCompletions = Task::where('status', 'completed')
            ->where('updated_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(updated_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 5. Total counts
        $totalProjects = Project::count();
        $totalTasks = Task::count();
        $averageProgress = Project::avg('progress') ?? 0;

        return view('admin.analytics', compact(
            'projectStats',
            'taskStatusStats',
            'taskPriorityStats',
            'recentCompletions',
            'totalProjects',
            'totalTasks',
            'averageProgress'
        ));
    }
}
