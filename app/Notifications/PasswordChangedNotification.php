<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChangedNotification extends Notification
{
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
        return (new MailMessage)
            ->subject('Password akun admin berhasil diubah')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Password akun admin Anda baru saja diubah.')
            ->line('Jika perubahan ini bukan dilakukan oleh Anda, segera hubungi superadmin.')
            ->action('Buka halaman login', route('login'))
            ->line('Email ini dikirim otomatis sebagai pemberitahuan keamanan.');
    }
}
