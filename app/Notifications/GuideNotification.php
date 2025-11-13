<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GuideNotification extends Notification
{
    use Queueable;

    public $registration;

    public function __construct($registration)
    {
        $this->registration = $registration;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Konfirmasi Pendaftaran - Palembang Good Guide')
            ->markdown('emails.notification', [ // ⬅️ Ganti ke nama file yang kamu punya
                'registration' => $this->registration
            ]);
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Pendaftaran baru dengan nomor order ' . $this->registration->order_number,
            'order_number' => $this->registration->order_number,
            'status' => $this->registration->status,
        ];
    }
}
