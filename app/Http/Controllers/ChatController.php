<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Show the chat interface for a specific project or global if no ID provided.
     */
    public function index(Request $request, Project $project = null)
    {
        $user = auth()->user();
        
        // If no project specified, take the first authorized project
        if (!$project) {
            if ($user->role->slug === 'admin') {
                $project = Project::first();
            } else if ($user->role->slug === 'developer') {
                $project = $user->assignedProjects()->first();
            } else if ($user->role->slug === 'client') {
                $project = Project::where('client_id', $user->id)->first();
            }
        }

        // If still no project (e.g., brand new system), handle it gracefully
        if (!$project) {
            return view('chat.index', [
                'project' => null,
                'projects' => collect([]),
                'messages' => collect([])
            ]);
        }

        // Fetch authorized projects for the sidebar
        $projects = collect([]);
        if ($user->role->slug === 'admin') {
            $projects = Project::all();
        } else if ($user->role->slug === 'developer') {
            $projects = $user->assignedProjects;
        } else if ($user->role->slug === 'client') {
            $projects = Project::where('client_id', $user->id)->get();
        }

        // Mark current project messages as read
        $this->markProjectAsRead($project->id);

        // Attach unread counts to projects
        $projects->each(function($p) use ($user) {
            $p->unread_count = $p->unreadMessagesCount($user->id);
        });

        return view('chat.index', [
            'project' => $project,
            'projects' => $projects,
            'messages' => Message::where('project_id', $project->id)->with('user')->oldest()->get()
        ]);
    }

    /**
     * Mark all messages in a project as read for the current user.
     */
    public function markAsRead(Project $project)
    {
        $this->markProjectAsRead($project->id);
        return response()->json(['status' => 'success']);
    }

    /**
     * Get global unread counts for all authorized projects.
     */
    public function getUnreadCounts()
    {
        $user = auth()->user();
        $projects = collect([]);
        if ($user->role->slug === 'admin') {
            $projects = Project::all();
        } else if ($user->role->slug === 'developer') {
            $projects = $user->assignedProjects;
        } else if ($user->role->slug === 'client') {
            $projects = Project::where('client_id', $user->id)->get();
        }

        $counts = $projects->mapWithKeys(function($p) use ($user) {
            return [$p->id => $p->unreadMessagesCount($user->id)];
        });

        return response()->json([
            'counts' => $counts,
            'total' => $counts->sum()
        ]);
    }

    private function markProjectAsRead($projectId)
    {
        $userId = auth()->id();
        $unreadMessages = Message::where('project_id', $projectId)
            ->where('user_id', '!=', $userId)
            ->whereDoesntHave('reads', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->get();

        foreach ($unreadMessages as $message) {
            \App\Models\MessageRead::firstOrCreate([
                'user_id' => $userId,
                'message_id' => $message->id,
                'project_id' => $projectId
            ]);
        }

        if ($unreadMessages->count() > 0) {
            broadcast(new \App\Events\MessagesRead($projectId, $userId))->toOthers();
        }
    }

    /**
     * Store a new message in themainframe.
     */
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB limit
        ]);

        $filePath = null;
        $fileType = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('chat_files', 'public');
            $fileType = $file->getClientOriginalExtension();
            $fileName = $file->getClientOriginalName();
        }

        $message = Message::create([
            'user_id' => auth()->id(),
            'project_id' => $project->id,
            'content' => $request->input('content'),
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_name' => $fileName,
            'parent_id' => $request->input('parent_id')
        ]);

        // Broadcast to Real-Time Uplink
        broadcast(new \App\Events\MessageSent($message))->toOthers();

        // Detect @mentions (Improved for names with spaces)
        if ($message->content) {
            $projectUsers = collect([$project->client])->concat($project->developers)->filter();
            
            foreach ($projectUsers as $u) {
                if ($u->id === auth()->id()) continue; // Don't notify self
                
                // Check if @Name exists in content (Case Insensitive)
                $mentionPattern = '/@' . preg_quote($u->name, '/') . '/i';
                if (preg_match($mentionPattern, $message->content)) {
                    $u->notify(new \App\Notifications\ChatMentionNotification($message, $project));
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => [
                    'id' => $message->id,
                    'user' => $message->user->name,
                    'content' => $message->content,
                    'file_url' => $message->file_path ? \Illuminate\Support\Facades\Storage::url($message->file_path) : null,
                    'file_type' => $message->file_type,
                    'file_name' => $message->file_name,
                    'time' => $message->created_at->format('H:i'),
                    'is_me' => true,
                    'avatar' => $message->user->profile_image ? \Illuminate\Support\Facades\Storage::url($message->user->profile_image) : null,
                    'reactions' => [],
                    'my_reactions' => [],
                    'parent_id' => $message->parent_id,
                    'parent_user' => $message->parent ? $message->parent->user->name : null,
                    'parent_content' => $message->parent ? $message->parent->content : null,
                ]
            ]);
        }

        return back();
    }

    /**
     * Toggle a reaction on a specific message node.
     */
    public function toggleReaction(Request $request, Message $message)
    {
        $request->validate(['type' => 'required|string']);
        $type = $request->type;
        $userId = auth()->id();

        $existing = \App\Models\Reaction::where('message_id', $message->id)
            ->where('user_id', $userId)
            ->where('type', $type)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            \App\Models\Reaction::create([
                'message_id' => $message->id,
                'user_id' => $userId,
                'type' => $type
            ]);
            $status = 'added';
        }

        // Broadcast to Real-Time Uplink
        broadcast(new \App\Events\ReactionToggled($message, auth()->user(), $type, $status))->toOthers();

        return response()->json(['status' => 'success', 'reaction' => $status]);
    }

    /**
     * Fetch latest messages for polling, including reaction matrix.
     */
    public function fetchMessages(Project $project)
    {
        $messages = Message::where('project_id', $project->id)
            ->with(['user', 'reactions.user', 'parent.user'])
            ->latest()
            ->take(20)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages->map(function($msg) {
                // Group reactions by type with counts and user names
                $reactions = $msg->reactions->groupBy('type')->map(function ($group) {
                    return [
                        'count' => $group->count(),
                        'names' => $group->pluck('user.name')->toArray()
                    ];
                });

                $myReactions = $msg->reactions->where('user_id', auth()->id())->pluck('type');

                return [
                    'id' => $msg->id,
                    'user' => $msg->user->name,
                    'content' => $msg->content,
                    'file_url' => $msg->file_path ? \Illuminate\Support\Facades\Storage::url($msg->file_path) : null,
                    'file_type' => $msg->file_type,
                    'file_name' => $msg->file_name,
                    'time' => $msg->created_at->format('H:i'),
                    'is_me' => $msg->user_id === auth()->id(),
                    'avatar' => $msg->user->profile_image ? \Illuminate\Support\Facades\Storage::url($msg->user->profile_image) : null,
                    'reactions' => $reactions,
                    'my_reactions' => $myReactions,
                    'parent_id' => $msg->parent_id,
                    'parent_user' => $msg->parent ? $msg->parent->user->name : null,
                    'parent_content' => $msg->parent ? $msg->parent->content : null,
                ];
            })
        ]);
    }
}
