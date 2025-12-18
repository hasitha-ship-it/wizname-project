<?php

// app/Notifications/VerifyAdminEmail.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyAdminEmail extends Notification // Remove ShouldQueue to send immediately
{
    use Queueable;

    protected string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Verification URL එක generate කිරීම
        $verificationUrl = url(route('admin.verify', [
            'token' => $this->token,
            'email' => $notifiable->email, // Use email directly instead of getEmailForVerification()
        ], false)); // 'admin.verify' කියන්නේ ඔබ හදන route එකේ නමයි.

        return (new MailMessage)
            ->subject('Your WizName Admin Account Has Been Created')
            ->line('Please verify your email address to complete your registration.')
            ->action('Verify Email Address', $verificationUrl)
            ->line('If you did not request a registration, please ignore this email.');
    }

  
}