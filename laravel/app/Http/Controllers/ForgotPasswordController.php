<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Notifications\PasswordResetNotification;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'lookup_type' => 'required|in:username,email,domain',
            'lookup_value' => 'required|string',
        ]);

        $user = null;

        // Find user based on lookup type
        switch($request->lookup_type) {
            case 'username':
                $user = User::where('username', $request->lookup_value)->first();
                break;
            case 'email':
                $user = User::where('email', $request->lookup_value)->first();
                break;
            case 'domain':
                // Assuming you have a domain field in users table
                $user = User::where('domain', $request->lookup_value)->first();
                break;
        }

        if (!$user) {
            return back()->withErrors(['lookup_value' => 'No account found with the provided information.']);
        }

        // Generate reset token
        $token = Str::random(60);

        // Store or update token in database (handles duplicate emails)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // Send email notification immediately (bypass queue)
        $user->notifyNow(new PasswordResetNotification($token));

        return back()->with('success', 'Password reset link has been sent to your email!');
    }

    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/'
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&#).',
        ]);

        // Verify token
        $reset = DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->first();

        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return back()->withErrors(['email' => 'Invalid or expired password reset token.']);
        }

        // Check if token is expired (20 minutes)
        if (now()->diffInMinutes($reset->created_at) > 20) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Password reset token has expired.']);
        }

        // Update user password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Your password has been reset successfully! Please login.');
    }
}
