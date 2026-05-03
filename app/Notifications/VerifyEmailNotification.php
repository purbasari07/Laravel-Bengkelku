<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;
use Illuminate\Support\Facades\Lang;

class VerifyEmailNotification extends VerifyEmailBase
{
    use Queueable;

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(Lang::get('Verifikasi Alamat Email - BengkelKu'))
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('🔧 **BengkelKu - Solusi Perawatan Mobil Anda**')
            ->line('Selamat datang! Kami senang Anda bergabung dengan layanan bengkel mobil modern kami.')
            ->line(Lang::get('Silakan klik tombol di bawah ini untuk memverifikasi alamat email Anda.'))
            ->action(Lang::get('Verifikasi Email Sekarang'), $verificationUrl)
            ->line(Lang::get('Jika Anda tidak merasa mendaftar di BengkelKu, silakan abaikan email ini.'))
            ->salutation('Salam Hangat, Team BengkelKu');
    }
}
