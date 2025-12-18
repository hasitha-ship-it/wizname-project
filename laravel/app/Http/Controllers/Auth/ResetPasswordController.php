<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\RedirectResponse
     */
    protected function sendResetResponse(Request $request, $response)
    {
        // Set toast notification
        session()->flash('toast', [
            'type' => 'success',
            'title' => 'Password Updated!',
            'message' => 'Your password has been reset successfully. Please login with your new password.'
        ]);

        return redirect($this->redirectPath())->with('status', trans($response));
    }

    /**
     * Get the response for a failed password reset.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\RedirectResponse
     */
    protected function sendResetFailedResponse(Request $request, $response)
    {
        session()->flash('toast', [
            'type' => 'error',
            'title' => 'Reset Failed',
            'message' => trans($response)
        ]);

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => trans($response)]);
    }
}
