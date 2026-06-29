<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of assigned projects.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = $user->assignedProjects()->with('client', 'developers');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        $projects = $query->latest()->paginate(10);
        
        return view('developer.projects.index', compact('projects'));
    }

    /**
     * Display the specified project details and tasks.
     */
    public function show(Project $project)
    {
        // Security: Check if developer is assigned to this project
        if (!$project->developers()->where('users.id', Auth::id())->exists()) {
            abort(403, 'Unauthorized Access: You are not assigned to this module.');
        }

        $project->load(['client', 'developers', 'tasks' => function($query) {
            $query->orderBy('due_date', 'asc');
        }]);

        return view('developer.projects.show', compact('project'));
    }
}
