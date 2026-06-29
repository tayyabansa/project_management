<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Role;
use App\Notifications\ProjectAssignedNotification;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::with('client', 'developers');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('client', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $projects = $query->latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all clients (Role slug = client)
        $clientRole = Role::where('slug', 'client')->first();
        $clients = User::where('role_id', $clientRole->id)->get();

        // Get all developers (Role slug = developer)
        $devRole = Role::where('slug', 'developer')->first();
        $developers = User::where('role_id', $devRole->id)->get();

        return view('admin.projects.create', compact('clients', 'developers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:pending,in_progress,review,completed'],
            'due_date' => ['nullable', 'date'],
            'developer_ids' => ['required', 'array'],
            'developer_ids.*' => ['exists:users,id'],
        ]);

        $project = Project::create($request->only([
            'title', 'description', 'client_id', 'status', 'due_date'
        ]));

        // Sync developers
        $project->developers()->sync($request->developer_ids);

        // Notify Client
        $project->client->notify(new ProjectAssignedNotification($project));

        // Notify Developers
        foreach ($project->developers as $developer) {
            $developer->notify(new ProjectAssignedNotification($project));
        }

        // Log initialization
        \App\Services\ActivityLogger::log(
            "New project module '{$project->title}' initialized in mainframe.",
            $project->id,
            null,
            'info'
        );

        return redirect()->route('admin.projects.index')->with('success', 'Project module initialized and synchronized.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $clientRole = Role::where('slug', 'client')->first();
        $clients = User::where('role_id', $clientRole->id)->get();

        $devRole = Role::where('slug', 'developer')->first();
        $developers = User::where('role_id', $devRole->id)->get();

        return view('admin.projects.edit', compact('project', 'clients', 'developers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:pending,in_progress,review,completed'],
            'due_date' => ['nullable', 'date'],
            'progress' => ['required', 'numeric', 'min:0', 'max:100'],
            'developer_ids' => ['required', 'array'],
            'developer_ids.*' => ['exists:users,id'],
        ]);

        $project->update($request->only([
            'title', 'description', 'client_id', 'status', 'due_date', 'progress'
        ]));

        // Sync developers
        $project->developers()->sync($request->developer_ids);

        // Log reconfiguration
        \App\Services\ActivityLogger::log(
            "Project module '{$project->title}' structural reconfiguration complete.",
            $project->id,
            null,
            'warning'
        );

        return redirect()->route('admin.projects.index')->with('success', 'Project module reconfigured successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project module purged from mainframe.');
    }
}
