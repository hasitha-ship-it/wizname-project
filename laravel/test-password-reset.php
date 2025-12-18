<?php

// Test password reset email
use App\Models\User;
use App\Notifications\PasswordResetNotification;
use Illuminate\Support\Str;

try {
    // Find a test user (use your actual email)
    $user = User::where('email', 'portal@wizname.com')->first();
    
    if (!$user) {
        echo "❌ User not found. Creating test...\n";
        // You can create a test user or use existing one
    } else {
        $token = Str::random(60);
        
        echo "🔄 Sending password reset email to: {$user->email}\n";
        $user->notifyNow(new PasswordResetNotification($token));
        
        echo "✅ Password reset email sent!\n";
        echo "📧 Check inbox for: {$user->email}\n";
        echo "🔗 Reset URL: " . route('password.reset', ['token' => $token, 'email' => $user->email]) . "\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
