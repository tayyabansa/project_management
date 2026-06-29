<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of client-owned projects.
     */
    public function index(Request $request)
    {
        $query = Project::where('client_id', Auth::id())->with('developers');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->latest()->paginate(10);
            
        return view('client.projects.index', compact('projects'));
    }

    /**
     * Display the specific project details for the client.
     */
    public function show(Project $project)
    {
        // Security: Ensure the project belongs to the client
        if ($project->client_id !== Auth::id()) {
            abort(403, 'Unauthorized Access: This module authority belongs to another node.');
        }

        $project->load(['developers', 'tasks']);

        return view('client.projects.show', compact('project'));
    }
}
