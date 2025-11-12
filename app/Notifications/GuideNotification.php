<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GuideNotification extends Notification
{
    use Queueable;

    public $message;

    /**
     * Buat notifikasi baru.
     */
    public function __construct($message)
    {
        $this->message = $message;
    }

    /**
     * Channels notifikasi.
     */
    public function via($notifiable)
    {
        return ['mail', 'database']; // hanya email + DB
    }

    /**
     * Format email.
     */
    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Notifikasi Program')
            ->markdown('emails.notification', [
                'user' => $notifiable,
                'message' => $this->message,
            ]);
    }

    /**
     * Format data untuk database.
     */
    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message
        ];
    }
}
