<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $project;

    /**
     * Create a new notification instance.
     */
    public function __construct($project)
    {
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
        $role = $notifiable->role?->slug ?? 'client';
        $url = route($role . '.projects.show', $this->project->id);

        return (new MailMessage)
            ->subject('SYSTEM ALERT: Uplink Established - ' . $this->project->title)
            ->greeting('Hello, ' . $notifiable->name)
            ->line('You have been successfully linked to a new mainframe module: ' . $this->project->title)
            ->line('**Module ID:** ' . $this->project->id)
            ->line('**Description:** ' . $this->project->description)
            ->action('INITIALIZE ACCESS', $url)
            ->line('Welcome to the node. Please review the project documentation.')
            ->salutation('Node Active, NextTask PM');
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
