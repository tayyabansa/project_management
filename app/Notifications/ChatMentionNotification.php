<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ChatMentionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $chatMessage;
    protected $project;

    /**
     * Create a new notification instance.
     */
    public function __construct($chatMessage, $project)
    {
        $this->chatMessage = $chatMessage;
        $this->project = $project;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('chat.index', $this->project->id);

        return (new MailMessage)
            ->subject('BRIDGE PROTOCOL: You were mentioned in ' . $this->project->title)
            ->greeting('Hello, ' . $notifiable->name)
            ->line($this->chatMessage->user->name . ' has tagged you in the Matrix Messenger.')
            ->line('**Stream Segment:** "' . substr($this->chatMessage->content, 0, 100) . '..."')
            ->action('ENTER MATRIX', $url)
            ->line('Protocol Active. Monitoring incoming signals.')
            ->salutation('Matrix Active, NextTask PM');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
