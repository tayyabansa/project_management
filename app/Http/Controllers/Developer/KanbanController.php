<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KanbanController extends Controller
{
    public function index(Project $project)
    {
        // Security check
        if (!$project->developers()->where('users.id', Auth::id())->exists()) {
            abort(403, 'Unauthorized Access: You are not assigned to this module.');
        }

        $project->load('tasks.assignee');
        
        $tasksByStatus = $project->tasks->groupBy('status');
        $statuses = ['pending', 'in_progress', 'review', 'completed'];
        
        $boardData = [];
        foreach ($statuses as $status) {
            $boardData[$status] = $tasksByStatus->get($status, collect());
        }

        return view('admin.projects.kanban', compact('project', 'boardData'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        // Security check for project assignment
        if (!$task->project->developers()->where('users.id', Auth::id())->exists()) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,review,completed'
        ]);

        $task->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated in real-time',
            'progress' => $task->project->progress
        ]);
    }
}
