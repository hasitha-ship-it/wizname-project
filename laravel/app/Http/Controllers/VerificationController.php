<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Carbon;

class VerificationController extends Controller
{
    public function verify(Request $request, $token, $email)
    {
        // 1. Token එක Database එකේ Check කිරීම
        $record = DB::table('email_verification_tokens')
                    ->where('token', $token)
                    ->first();

        if (!$record) {
            return redirect('/login')->with('error', 'Invalid verification token or link expired.');
        }

        // 2. Token එක Expired ද බලන්න
        if (Carbon::now()->isAfter($record->expires_at)) {
            // Token එක expire වෙලා නම්, delete කරලා error එකක් දෙන්න
            DB::table('email_verification_tokens')->where('id', $record->id)->delete();
            return redirect('/login')->with('error', 'Verification link has expired. Please contact administration.');
        }

        // 3. User ව Update කිරීම
        $user = User::findOrFail($record->user_id);

        if ($user->email === $email) {
            $user->email_verified_at = Carbon::now();
            $user->save();

            // Delete the verification token
            DB::table('email_verification_tokens')->where('id', $record->id)->delete();

            // Auto-login the user
            Auth::login($user);

            // Redirect to admin dashboard
            return redirect('/admin')->with('success', 'Email verified successfully! Welcome to WizName Admin Panel.');
        }

        return redirect('/login')->with('error', 'Verification failed: Email mismatch.');
    }
}