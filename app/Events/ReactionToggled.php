<?php

namespace App\Events;

use App\Models\Message;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReactionToggled implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $messageId;
    public $projectId;
    public $type;
    public $status; // 'added' or 'removed'
    public $userName;
    public $userId;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message, User $user, string $type, string $status)
    {
        $this->messageId = $message->id;
        $this->projectId = $message->project_id;
        $this->type = $type;
        $this->status = $status;
        $this->userName = $user->name;
        $this->userId = $user->id;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat'),
        ];
    }
}
