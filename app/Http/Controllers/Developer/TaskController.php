<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Update the status of a specific task.
     */
    public function updateStatus(Request $request, Task $task)
    {
        // Security: Check if developer is assigned to the project containing this task
        if (!$task->project->developers()->where('users.id', Auth::id())->exists()) {
            abort(403, 'Unauthorized Access: You are not assigned to this project node.');
        }

        $request->validate([
            'status' => ['required', 'in:pending,in_progress,review,completed'],
        ]);

        $task->update([
            'status' => $request->status,
        ]);

        // Log the activity for the timeline
        \App\Services\ActivityLogger::log(
            "Task '{$task->title}' status shifted to " . strtoupper($request->status),
            $task->project_id,
            $task->id,
            'success'
        );

        // Broadcast the update to all connected nodes
        event(new \App\Events\TaskStatusChanged($task));

        return redirect()->back()->with('success', 'Task status synchronized successfully.');
    }
}
