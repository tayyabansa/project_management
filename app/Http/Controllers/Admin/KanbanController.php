<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class KanbanController extends Controller
{
    public function index(Project $project)
    {
        $project->load('tasks.assignee');
        
        $tasksByStatus = $project->tasks->groupBy('status');
        
        // Ensure all statuses are present in the collection
        $statuses = ['pending', 'in_progress', 'review', 'completed'];
        
        $boardData = [];
        foreach ($statuses as $status) {
            $boardData[$status] = $tasksByStatus->get($status, collect());
        }

        return view('admin.projects.kanban', compact('project', 'boardData'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,review,completed'
        ]);

        $task->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Node status reconfigured successfully',
            'progress' => $task->project->progress
        ]);
    }
}
