<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->content, // Maps 'content' db column to 'message' JSON property for front-end
            'project_id' => $this->message->project_id,
            'user' => [
                'name' => $this->message->user->name,
                'profile_image' => $this->message->user->profile_image ? \Illuminate\Support\Facades\Storage::url($this->message->user->profile_image) : null,
            ],
            'file_url' => $this->message->file_path ? \Illuminate\Support\Facades\Storage::url($this->message->file_path) : null,
            'file_type' => $this->message->file_type,
            'file_name' => $this->message->file_name,
            'parent_id' => $this->message->parent_id,
            'parent_user' => $this->message->parent ? $this->message->parent->user->name : null,
            'parent_content' => $this->message->parent ? $this->message->parent->content : null,
            'created_at' => $this->message->created_at->toDateTimeString(),
        ];
    }
}
