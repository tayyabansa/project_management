<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $task;

    /**
     * Create a new notification instance.
     */
    public function __construct($task)
    {
        $this->task = $task;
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
        $role = $notifiable->role?->slug ?? 'client';
        $url = route($role . '.projects.show', $this->task->project_id);

        return (new MailMessage)
            ->subject('MISSION BRIEFING: Task Assigned - ' . $this->task->title)
            ->greeting('Hello, ' . $notifiable->name)
            ->line('A new mission node has been assigned to your profile in project: ' . $this->task->project->title)
            ->line('**Task ID:** ' . $this->task->id)
            ->line('**objective:** ' . $this->task->title)
            ->line('**Deadline:** ' . ($this->task->due_date ? $this->task->due_date->format('Y-m-d') : 'TBD'))
            ->action('ACCESS COMMAND CENTER', $url)
            ->line('Please review the objective and initialize implementation.')
            ->salutation('Protocol Active, NextTask PM');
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
