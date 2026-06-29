<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KanbanController extends Controller
{
    public function index(Project $project)
    {
        // Security check: Only allow if client owns the project
        if ($project->client_id !== Auth::id()) {
            abort(403, 'Unauthorized Access');
        }

        $project->load('tasks.assignee');
        
        $tasksByStatus = $project->tasks->groupBy('status');
        $statuses = ['pending', 'in_progress', 'review', 'completed'];
        
        $boardData = [];
        foreach ($statuses as $status) {
            $boardData[$status] = $tasksByStatus->get($status, collect());
        }

        // We pass a 'readOnly' flag to the view
        return view('admin.projects.kanban', [
            'project' => $project,
            'boardData' => $boardData,
            'readOnly' => true
        ]);
    }
}
