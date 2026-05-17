<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Channel notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Isi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $nama = trim(($notifiable->firstname ?? '') . ' ' . ($notifiable->lastname ?? ''));

        if ($nama === '') {
            $nama = $notifiable->username ?? 'User';
        }

        return (new MailMessage)
            ->subject('Selamat Datang di IFB23!')
            ->greeting('Halo, ' . $nama . '!')
            ->line('Selamat datang! Akun Anda telah berhasil dibuat.')
            ->line('Kami sangat senang Anda bergabung bersama kami.')
            ->action('Mulai Sekarang', url('/dashboard'))
            ->line('Terima kasih telah mendaftar!')
            ->salutation('Regards, IFB23');
    }

    /**
     * Isi notifikasi database.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Selamat Datang!',
            'message' => 'Halo, selamat datang di aplikasi kami.',
        ];
    }
}