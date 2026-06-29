<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Support Ticket: ' . $this->ticket->subject)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('A new support ticket has been raised by ' . $this->ticket->client->name . ' for the project: ' . $this->ticket->project->title)
                    ->line('Priority: ' . strtoupper($this->ticket->priority))
                    ->line('Snippet: ' . \Illuminate\Support\Str::limit($this->ticket->description, 50))
                    ->action('View Ticket Details', url('/admin/tickets/' . $this->ticket->id))
                    ->line('Please review and assign a developer quickly.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'ticket_created',
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'client' => $this->ticket->client->name,
            'message' => 'New Support Ticket Raised'
        ];
    }
}
