<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Show the login form and store redirect URL if provided.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showLoginForm(\Illuminate\Http\Request $request)
    {
        // If there's a redirect parameter in URL, store it in session
        if ($request->has('redirect')) {
            session()->put('redirect_after_login', $request->input('redirect'));
            \Log::info('Storing redirect URL from parameter', ['url' => $request->input('redirect')]);
        }
        
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function login(\Illuminate\Http\Request $request)
    {
        $this->validateLogin($request);

        // Store the current session ID before login
        $oldSessionId = $request->session()->getId();
        $request->session()->put('_old_session_id', $oldSessionId);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }
    
    /**
     * Attempt to log the user into the application.
     * Override to prevent admin users from logging in via user login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(\Illuminate\Http\Request $request)
    {
        $credentials = $this->credentials($request);
        
        // Try to authenticate
        if ($this->guard()->attempt(
            $credentials, $request->filled('remember')
        )) {
            $user = $this->guard()->user();
            
            // Check if user is admin
            if ($user->role === 'admin') {
                // Logout admin user immediately
                $this->guard()->logout();
                return false; // Return false to trigger failed login
            }
            
            return true; // Regular user - success
        }
        
        return false; // Authentication failed
    }

    /**
     * Get the post-login redirect path based on user role.
     *
     * @return string
     */
    protected function redirectTo()
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // If user is admin, always go to admin panel
            if ($user->role === 'admin') {
                return '/admin';
            }
            
            // For regular users, check for custom redirect URL in session
            if (session()->has('redirect_after_login')) {
                $redirectUrl = session()->pull('redirect_after_login');
                
                // Make sure it's not a login or register page
                if (!str_contains($redirectUrl, '/login') && !str_contains($redirectUrl, '/register')) {
                    return $redirectUrl;
                }
            }
            
            // Fallback to home page
            return '/';
        }
        
        return '/';
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated($request, $user)
    {
        // Update last login timestamp
        $user->last_login_at = now();
        $user->save();
        
        // Merge guest cart with user cart
        $this->mergeGuestCart($request, $user);
    }

    /**
     * Merge guest cart items with user cart
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return void
     */
    protected function mergeGuestCart($request, $user)
    {
        // Get the OLD session ID that we stored before login
        $oldSessionId = $request->session()->get('_old_session_id');
        
        if (!$oldSessionId) {
            \Log::warning('No old session ID found for cart merge');
            return;
        }
        
        \Log::info('Cart Merge Debug', [
            'old_session_id' => $oldSessionId,
            'user_id' => $user->id,
        ]);
        
        // Get all cart items for the old session (guest cart)
        $guestCartItems = \App\Models\Cart::where('session_id', $oldSessionId)
            ->whereNull('user_id')
            ->get();
        
        \Log::info('Guest Cart Items Found', [
            'count' => $guestCartItems->count(),
            'items' => $guestCartItems->pluck('domain')->toArray()
        ]);
        
        // If there are guest cart items, transfer them to the user
        if ($guestCartItems->count() > 0) {
            foreach ($guestCartItems as $item) {
                // Update the cart item to belong to the user
                $item->user_id = $user->id;
                $item->session_id = null; // Clear session_id as it's now tied to user
                $item->save();
                
                \Log::info('Cart Item Merged', [
                    'cart_id' => $item->id,
                    'domain' => $item->domain,
                    'user_id' => $item->user_id
                ]);
            }
        }
        
        // Clean up the temporary session variable
        $request->session()->forget('_old_session_id');
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut($request)
    {
        // Check if the logged out user was an admin
        // We need to check the session since user is already logged out
        $wasAdmin = $request->session()->get('logout_was_admin', false);
        
        // Clear the flag
        $request->session()->forget('logout_was_admin');
        
        // Redirect based on role
        if ($wasAdmin) {
            return redirect('/login'); // Admin goes to login page
        }
        
        return redirect('/'); // Regular user goes to home page
    }
    
    /**
     * The user has been logged out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function logout(\Illuminate\Http\Request $request)
    {
        // Store user role before logging out
        if (auth()->check() && auth()->user()->role === 'admin') {
            $request->session()->put('logout_was_admin', true);
        }
        
        // Call parent logout
        $this->guard()->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return $this->loggedOut($request) ?: redirect('/');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
