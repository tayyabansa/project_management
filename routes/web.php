<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    // Role-specific Dashboards
    Route::get('/admin/dashboard', [\App\Http\Controllers\DashboardController::class, 'admin'])->name('admin.dashboard')->middleware('role:admin');
    Route::get('/developer/dashboard', [\App\Http\Controllers\DashboardController::class, 'developer'])->name('developer.dashboard')->middleware('role:developer');
    Route::get('/client/dashboard', [\App\Http\Controllers\DashboardController::class, 'client'])->name('client.dashboard')->middleware('role:client');

    // Admin Specific Operations
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);
        Route::post('/projects/{project}/tasks', [\App\Http\Controllers\Admin\TaskController::class, 'store'])->name('tasks.store');
        Route::put('/tasks/{task}', [\App\Http\Controllers\Admin\TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}', [\App\Http\Controllers\Admin\TaskController::class, 'destroy'])->name('tasks.destroy');
        
        // Kanban Operations
        Route::get('/projects/{project}/kanban', [\App\Http\Controllers\Admin\KanbanController::class, 'index'])->name('projects.kanban');
        Route::post('/tasks/{task}/kanban-update', [\App\Http\Controllers\Admin\KanbanController::class, 'updateStatus'])->name('tasks.kanbanUpdate');

        // Analytics & Telemetry
        Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');

        // Support Desk (Admin Management)
        Route::get('/tickets', [\App\Http\Controllers\Admin\TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'show'])->name('tickets.show');
        Route::put('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'update'])->name('tickets.update');
        Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Admin\TicketController::class, 'reply'])->name('tickets.reply');
    });

    // Developer Specific Operations
    Route::middleware(['role:developer'])->prefix('developer')->name('developer.')->group(function () {
        Route::get('/projects', [\App\Http\Controllers\Developer\ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [\App\Http\Controllers\Developer\ProjectController::class, 'show'])->name('projects.show');
        Route::post('/tasks/{task}/status', [\App\Http\Controllers\Developer\TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

        // Support Desk (Developer Workspace)
        Route::get('/tickets', [\App\Http\Controllers\Developer\TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [\App\Http\Controllers\Developer\TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Developer\TicketController::class, 'reply'])->name('tickets.reply');

        // Kanban Operations (Assigned projects only)
        Route::get('/projects/{project}/kanban', [\App\Http\Controllers\Developer\KanbanController::class, 'index'])->name('projects.kanban');
        Route::post('/tasks/{task}/kanban-update', [\App\Http\Controllers\Developer\KanbanController::class, 'updateStatus'])->name('tasks.kanbanUpdate');
    });

    // Client Specific Operations
    Route::middleware(['role:client'])->prefix('client')->name('client.')->group(function () {
        Route::get('/projects', [\App\Http\Controllers\Client\ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [\App\Http\Controllers\Client\ProjectController::class, 'show'])->name('projects.show');

        // Kanban Operations (Read-Only)
        Route::get('/projects/{project}/kanban', [\App\Http\Controllers\Client\KanbanController::class, 'index'])->name('projects.kanban');

        // Support Desk (Client Submission)
        Route::get('/tickets', [\App\Http\Controllers\Client\TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [\App\Http\Controllers\Client\TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [\App\Http\Controllers\Client\TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [\App\Http\Controllers\Client\TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Client\TicketController::class, 'reply'])->name('tickets.reply');
    });

    // Profile & Identity Management
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Notification Telemetry
    Route::get('/notifications/latest', [\App\Http\Controllers\NotificationController::class, 'getLatest'])->name('notifications.latest');
    Route::post('/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('notifications.clear');

    // Matrix Messenger (Chat)
    Route::get('/chat/unread', [\App\Http\Controllers\ChatController::class, 'getUnreadCounts'])->name('chat.unread');
    Route::post('/chat/read/{project}', [\App\Http\Controllers\ChatController::class, 'markAsRead'])->name('chat.read');
    Route::get('/chat/{project?}', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/{project}', [\App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/sync/{project}', [\App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.sync');
    Route::post('/chat/reaction/{message}', [\App\Http\Controllers\ChatController::class, 'toggleReaction'])->name('chat.react');

    // File Management
    Route::post('/files/upload', [\App\Http\Controllers\FileController::class, 'upload'])->name('files.upload');
    Route::get('/files/download/{attachment}', [\App\Http\Controllers\FileController::class, 'download'])->name('files.download');
    Route::delete('/files/purge/{attachment}', [\App\Http\Controllers\FileController::class, 'destroy'])->name('files.destroy');
});
