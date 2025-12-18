<?php

use Illuminate\Support\Facades\Mail;

// Test email sending
try {
    Mail::raw('This is a test email from WizName', function ($message) {
        $message->to('portal@wizname.com')
                ->subject('Test Email - WizName Portal');
    });
    
    echo "✅ Test email sent successfully!\n";
    echo "Check portal@wizname.com inbox\n";
} catch (\Exception $e) {
    echo "❌ Error sending email:\n";
    echo $e->getMessage() . "\n";
}
