<?php

namespace App\Services;

use App\Models\ChangeLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Log a system activity.
     */
    public static function log(string $description, ?int $projectId = null, ?int $taskId = null, string $type = 'info'): void
    {
        ChangeLog::create([
            'user_id' => Auth::id(),
            'project_id' => $projectId,
            'task_id' => $taskId,
            'description' => $description,
            'type' => $type, // info, success, warning, danger
        ]);
    }
}
