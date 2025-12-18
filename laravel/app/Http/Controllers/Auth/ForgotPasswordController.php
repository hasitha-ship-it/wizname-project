<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $this->validateEmail($request);

        // Check if input is username or email
        $input = $request->input('email');
        $user = null;

        // Try to find user by email first
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $input)->first();
        } else {
            // If not email, try to find by username
            $user = User::where('username', $input)->first();
            
            // If user found, replace input with actual email for password reset
            if ($user) {
                $request->merge(['email' => $user->email]);
            }
        }

        // If no user found, return error
        if (!$user) {
            return back()->withErrors([
                'email' => 'We could not find a user with that email or username.'
            ]);
        }

        // Send the password reset link
        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );

        // Show toast notification
        if ($response == Password::RESET_LINK_SENT) {
            session()->flash('toast', [
                'type' => 'success',
                'title' => 'Reset Link Sent!',
                'message' => 'We have sent you a password reset link via email.'
            ]);
        }

        return $response == Password::RESET_LINK_SENT
            ? back()->with('status', trans($response))
            : back()->withErrors(['email' => trans($response)]);
    }

    /**
     * Validate the email for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function validateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
        ]);
    }
}
