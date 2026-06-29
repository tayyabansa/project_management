<?php

namespace App\Http\Controllers;

use App\Models\ChangeLog;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Fetch recent activity logs for the current user's context.
     */
    public function getLatest()
    {
        $user = auth()->user();

        $query = ChangeLog::with('user', 'project')->latest();

        // Filter by user's cleared_notifications_at
        if ($user->cleared_notifications_at) {
            $query->where('created_at', '>', $user->cleared_notifications_at);
        }

        // If not admin, filter by relevant projects
        if ($user->role->slug !== 'admin') {
            if ($user->role->slug === 'developer') {
                $projectIds = $user->assignedProjects->pluck('id');
                $query->whereIn('project_id', $projectIds);
            } elseif ($user->role->slug === 'client') {
                $projectIds = \App\Models\Project::where('client_id', $user->id)->pluck('id');
                $query->whereIn('project_id', $projectIds);
            }
        }

        $logs = $query->take(5)->get();

        return response()->json([
            'count' => $logs->count(),
            'activities' => $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'user' => $log->user->name,
                    'description' => $log->description,
                    'time' => $log->created_at->diffForHumans(),
                    'type' => $log->type,
                    'module' => $log->project->title ?? 'SYSTEM'
                ];
            })
        ]);
    }

    /**
     * Clear all notifications for the current user.
     */
    public function clearAll()
    {
        auth()->user()->update([
            'cleared_notifications_at' => now()
        ]);

        return response()->json(['status' => 'success']);
    }
}
