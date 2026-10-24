<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function ($notifiable, string $verificationUrl): MailMessage {
            return (new MailMessage)
                ->subject('Verifikasi Email - Desa Marindal 2')
                ->greeting('Halo '.$notifiable->name.',')
                ->line('Selamat datang di Panel Administrasi Desa Marindal 2.')
                ->line('Silakan verifikasi alamat email Anda dengan menekan tombol di bawah ini.')
                ->action('Verifikasi Email', $verificationUrl)
                ->line('Link verifikasi ini berlaku selama 60 menit.')
                ->line('Jika Anda tidak membuat akun ini, abaikan email ini.');
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token): MailMessage {
            $resetUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset Password - Desa Marindal 2')
                ->greeting('Halo '.$notifiable->name.',')
                ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
                ->action('Atur Ulang Password', $resetUrl)
                ->line('Link ini berlaku selama '.config('auth.passwords.'.config('auth.defaults.passwords').'.expire').' menit.')
                ->line('Jika Anda tidak meminta reset password, abaikan email ini.');
        });

        View::composer('*', function ($view) {
            static $appSettings = null;

            if ($appSettings === null) {
                $appSettings = Setting::first();
            }

            $view->with('appSettings', $appSettings);
        });
    }
}
