<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PasswordResetNotification extends Notification
{
    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        try {
            $resetUrl = route('password.reset', $this->token) . '?email=' . urlencode($notifiable->getEmailForPasswordReset());
            
            $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

            return (new MailMessage)
                ->subject('Reset Password Notification')
                ->line('You are receiving this email because we received a password reset request for your account.')
                ->action('Reset Password', $resetUrl)
                ->line('This password reset link will expire in ' . $expireMinutes . ' minutes.')
                ->line('If you did not request a password reset, no further action is required.');
        } catch (\Exception $e) {
            \Log::error('Password reset notification toMail failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
