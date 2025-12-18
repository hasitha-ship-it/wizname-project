<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email from WizName Admin Panel', function ($message) {
            $message->to('hasitha@codewox.com')
                    ->subject('Test Email from WizName');
        });
        
        return 'Test email sent successfully! Check your inbox at hasitha@codewox.com';
    } catch (\Exception $e) {
        return 'Email sending failed: ' . $e->getMessage();
    }
});
