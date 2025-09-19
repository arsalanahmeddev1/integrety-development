<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submittal;

class SubmittalStatusUpdatedNotification extends Notification
{
    use Queueable;

    protected $submittal;
    protected $oldStatus;
    protected $newStatus;
    protected $comment;
    protected $admin;

    /**
     * Create a new notification instance.
     */
    public function __construct(Submittal $submittal, $oldStatus, $newStatus, $comment = null, $admin = null)
    {
        $this->submittal = $submittal;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->comment = $comment;
        $this->admin = $admin;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $statusMessages = [
            'approved' => 'Your submittal has been approved!',
            'rejected' => 'Your submittal has been rejected.',
            'revise_resubmit' => 'Your submittal needs revisions.',
            'sent' => 'Your submittal has been sent to vendor.',
            'pending' => 'Your submittal status has been updated.'
        ];

        $message = $statusMessages[$this->newStatus] ?? 'Your submittal status has been updated.';
        $subject = 'Submittal Status Update: ' . $this->submittal->title;

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line($message)
            ->line('Submittal: ' . $this->submittal->title)
            ->line('Project: ' . ($this->submittal->project->name ?? 'N/A'))
            ->line('New Status: ' . ucfirst(str_replace('_', ' ', $this->newStatus)))
            ->when($this->comment, function ($mail) {
                return $mail->line('Admin Comment: ' . $this->comment);
            })
            ->when($this->admin, function ($mail) {
                return $mail->line('Updated by: ' . $this->admin->name);
            })
            ->action('View Submittal', route('submittal.edit', $this->submittal->id))
            ->line('Thank you for using our submittal management system!');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        $statusIcons = [
            'approved' => '✅',
            'rejected' => '❌',
            'revise_resubmit' => '🔄',
            'sent' => '📤',
            'pending' => '⏳'
        ];

        $icon = $statusIcons[$this->newStatus] ?? '📋';
        $statusText = ucfirst(str_replace('_', ' ', $this->newStatus));
        
        $message = $icon . ' Your submittal "' . $this->submittal->title . '" status has been updated to <strong>' . $statusText . '</strong>.';
        
        if ($this->comment) {
            $message .= '<br><strong>Comment:</strong> ' . e($this->comment);
        }
        
        if ($this->admin) {
            $message .= '<br><strong>Updated by:</strong> ' . $this->admin->name;
        }

        return [
            'type' => 'submittal_status_update',
            'message' => $message,
            'submittal_id' => $this->submittal->id,
            'project_id' => $this->submittal->project_id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'admin_id' => $this->admin ? $this->admin->id : null,
        ];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'submittal_id' => $this->submittal->id,
            'project_id' => $this->submittal->project_id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}
