<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReturDisetujui extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
        return (new MailMessage)
            ->subject('Retur Barang Anda Disetujui')
            ->greeting('Halo ' . $notifiable->fullname)
            ->line('Permintaan retur barang Anda telah disetujui oleh sistem kami.')
            ->line('Silakan cek detail retur melalui sistem Nazila Motor.')
            ->action('Lihat Retur', url('/retur')) // Ganti URL sesuai rute kamu
            ->line('Terima kasih telah berbelanja di Nazila Motor!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Retur disetujui untuk user: ' . $notifiable->fullname,
            'user_id' => $notifiable->user_id,
        ];
    }
}
