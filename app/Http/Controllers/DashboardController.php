<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\ChangeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'users' => User::count(),
            'projects' => Project::count(),
            'completed' => Project::where('status', 'completed')->count(),
        ];

        $activities = ChangeLog::with('user', 'project')->latest()->take(10)->get();

        return view('dashboards.admin', compact('stats', 'activities'));
    }

    public function developer()
    {
        $user = Auth::user();
        $assignedProjectsCount = $user->assignedProjects()->count();
        
        $activities = ChangeLog::where('user_id', $user->id)
            ->orWhereIn('project_id', $user->assignedProjects->pluck('id'))
            ->with('user', 'project')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboards.developer', compact('assignedProjectsCount', 'activities'));
    }

    public function client()
    {
        $user = Auth::user();
        $projectsCount = Project::where('client_id', $user->id)->count();

        $activities = ChangeLog::whereIn('project_id', Project::where('client_id', $user->id)->pluck('id'))
            ->with('user', 'project')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboards.client', compact('projectsCount', 'activities'));
    }
}
