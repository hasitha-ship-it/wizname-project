<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Notifications\PasswordResetNotification;
use Illuminate\Support\Str;

Route::get('/test-email-debug', function() {
    $output = [];
    
    try {
        // Check mail config
        $output[] = '=== MAIL CONFIGURATION ===';
        $output[] = 'Driver: ' . config('mail.default');
        $output[] = 'Host: ' . config('mail.mailers.smtp.host');
        $output[] = 'Port: ' . config('mail.mailers.smtp.port');
        $output[] = 'Encryption: ' . config('mail.mailers.smtp.encryption');
        $output[] = 'Username: ' . config('mail.mailers.smtp.username');
        $output[] = 'From: ' . config('mail.from.address');
        $output[] = '';
        
        // Test simple email
        $output[] = '=== SENDING TEST EMAIL ===';
        Mail::raw('Test email from WizName - ' . now(), function ($message) {
            $message->to('waruni@codewox.com')
                    ->subject('Test Email - ' . now());
        });
        $output[] = '✅ Simple email sent!';
        $output[] = '';
        
        // Test password reset
        $output[] = '=== SENDING PASSWORD RESET ===';
        $user = User::first();
        if ($user) {
            $token = Str::random(60);
            $user->notifyNow(new PasswordResetNotification($token));
            $output[] = '✅ Reset email sent to: ' . $user->email;
            $output[] = 'Reset URL: ' . route('password.reset', ['token' => $token, 'email' => $user->email]);
        }
        
        $output[] = '';
        $output[] = '=== CHECK ===';
        $output[] = '1. Inbox: waruni@codewox.com';
        $output[] = '2. Spam/Junk folder';
        $output[] = '3. Server logs: storage/logs/laravel.log';
        
    } catch (\Exception $e) {
        $output[] = '❌ ERROR: ' . $e->getMessage();
        $output[] = 'File: ' . $e->getFile() . ':' . $e->getLine();
    }
    
    return '<pre>' . implode("\n", $output) . '</pre>';
});
