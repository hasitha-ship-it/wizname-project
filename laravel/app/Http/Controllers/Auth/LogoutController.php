<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $user = auth()->user();
        
        // Update last logout timestamp before logging out
        if ($user) {
            $user->last_logout_at = now();
            $user->save();
        }
        
        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // If AJAX request, return JSON response
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Logged out successfully']);
        }

        // Otherwise redirect to login page
        return redirect('/login');
    }
}
