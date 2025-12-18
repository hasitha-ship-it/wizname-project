<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get the post registration redirect path.
     *
     * @return string
     */
    protected function redirectPath()
    {
        // Check for custom redirect URL in session (set from cart/checkout)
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

    /**
     * Show the registration form and store referrer URL.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm(\Illuminate\Http\Request $request)
    {
        // Get the referrer (page user came from)
        $referrer = $request->headers->get('referer');
        
        // If there's a referrer and it's not login/register, store it
        if ($referrer && !str_contains($referrer, '/login') && !str_contains($referrer, '/register')) {
            session()->put('redirect_after_login', $referrer);
            \Log::info('Storing referrer URL in session', ['url' => $referrer]);
        }
        
        // Detect country from IP address
        $detectedCountry = $this->detectCountryFromIP($request);
        
        return view('auth.register', [
            'detected_country' => $detectedCountry['country'] ?? null,
            'detected_country_code' => $detectedCountry['country_code'] ?? null,
            'detected_phone_code' => $detectedCountry['phone_code'] ?? null,
            'countries' => $this->getCountriesList(),
        ]);
    }

    /**
     * Detect user's country from IP address
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function detectCountryFromIP($request)
    {
        try {
            $ip = $request->ip();
            
            // For local development, use a default or test IP
            if ($ip === '127.0.0.1' || $ip === '::1') {
                $ip = '8.8.8.8'; // Use Google DNS as fallback for testing
            }
            
            $position = \Stevebauman\Location\Facades\Location::get($ip);
            
            if ($position) {
                \Log::info('Country detected from IP', [
                    'ip' => $ip,
                    'country' => $position->countryName,
                    'country_code' => $position->countryCode
                ]);
                
                // Map country code to phone code
                $phoneCode = $this->getPhoneCodeByCountryCode($position->countryCode);
                
                return [
                    'country' => $position->countryName,
                    'country_code' => $position->countryCode,
                    'phone_code' => $phoneCode
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error detecting country from IP: ' . $e->getMessage());
        }
        
        return [
            'country' => null,
            'country_code' => null,
            'phone_code' => '+1' // Default to US
        ];
    }

    /**
     * Get phone code by country code
     *
     * @param  string  $countryCode
     * @return string
     */
    protected function getPhoneCodeByCountryCode($countryCode)
    {
        $phoneCodeMap = [
            'US' => '+1', 'CA' => '+1', 'GB' => '+44', 'AU' => '+61',
            'NZ' => '+64', 'IN' => '+91', 'PK' => '+92', 'LK' => '+94',
            'DE' => '+49', 'FR' => '+33', 'IT' => '+39', 'ES' => '+34',
            'NL' => '+31', 'BE' => '+32', 'CH' => '+41', 'AT' => '+43',
            'SE' => '+46', 'NO' => '+47', 'DK' => '+45', 'FI' => '+358',
            'PL' => '+48', 'CZ' => '+420', 'HU' => '+36', 'RO' => '+40',
            'PT' => '+351', 'GR' => '+30', 'IE' => '+353', 'RU' => '+7',
            'UA' => '+380', 'TR' => '+90', 'IL' => '+972', 'SA' => '+966',
            'AE' => '+971', 'EG' => '+20', 'ZA' => '+27', 'NG' => '+234',
            'KE' => '+254', 'BR' => '+55', 'AR' => '+54', 'CL' => '+56',
            'CO' => '+57', 'MX' => '+52', 'PE' => '+51', 'VE' => '+58',
            'JP' => '+81', 'KR' => '+82', 'CN' => '+86', 'HK' => '+852',
            'TW' => '+886', 'SG' => '+65', 'MY' => '+60', 'TH' => '+66',
            'ID' => '+62', 'PH' => '+63', 'VN' => '+84', 'BD' => '+880',
        ];
        
        return $phoneCodeMap[strtoupper($countryCode)] ?? '+1';
    }

    /**
     * Get list of countries for dropdown
     *
     * @return array
     */
    protected function getCountriesList()
    {
        return [
            'United States', 'Canada', 'United Kingdom', 'Australia', 'Germany',
            'France', 'Italy', 'Spain', 'Netherlands', 'Belgium', 'Switzerland',
            'Austria', 'Sweden', 'Norway', 'Denmark', 'Finland', 'Poland',
            'Czech Republic', 'Hungary', 'Romania', 'Portugal', 'Greece',
            'Ireland', 'Russia', 'Ukraine', 'Turkey', 'Israel', 'Saudi Arabia',
            'United Arab Emirates', 'Egypt', 'South Africa', 'Nigeria', 'Kenya',
            'Brazil', 'Argentina', 'Chile', 'Colombia', 'Mexico', 'Peru',
            'Venezuela', 'Japan', 'South Korea', 'China', 'Hong Kong', 'Taiwan',
            'Singapore', 'Malaysia', 'Thailand', 'Indonesia', 'Philippines',
            'Vietnam', 'India', 'Pakistan', 'Bangladesh', 'Sri Lanka', 'New Zealand',
        ];
    }
    public function register(\Illuminate\Http\Request $request)
    {
        $this->validator($request->all())->validate();

        // Store the current session ID before registration
        $oldSessionId = $request->session()->getId();
        $request->session()->put('_old_session_id', $oldSessionId);

        event(new \Illuminate\Auth\Events\Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
                    ? new \Illuminate\Http\JsonResponse([], 201)
                    : redirect($this->redirectPath());
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'street_address_2' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postcode' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'street_address' => $data['street_address'] ?? null,
            'street_address_2' => $data['street_address_2'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'postcode' => $data['postcode'] ?? null,
            'country' => $data['country'] ?? null,
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Check if username is available.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkUsername(\Illuminate\Http\Request $request)
    {
        try {
            $username = $request->input('username');
            
            // Log the request for debugging
            \Log::info('Username check request', ['username' => $username]);
            
            if (empty($username)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Username cannot be empty'
                ]);
            }
            
            // Validate username format
            if (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Invalid username format'
                ]);
            }
            
            // Check if username exists
            $exists = User::where('username', $username)->exists();
            
            \Log::info('Username check result', ['username' => $username, 'exists' => $exists]);
            
            return response()->json([
                'available' => !$exists,
                'message' => $exists ? 'Username is already taken' : 'Username is available'
            ]);
        } catch (\Exception $e) {
            \Log::error('Username check error', ['error' => $e->getMessage()]);
            return response()->json([
                'available' => false,
                'message' => 'Error checking username: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if email is available.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkEmail(\Illuminate\Http\Request $request)
    {
        try {
            $email = $request->input('email');
            
            \Log::info('Email check request', ['email' => $email]);
            
            if (empty($email)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Email cannot be empty'
                ]);
            }
            
            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Invalid email format'
                ]);
            }
            
            // Check if email exists
            $exists = User::where('email', $email)->exists();
            
            \Log::info('Email check result', ['email' => $email, 'exists' => $exists]);
            
            return response()->json([
                'available' => !$exists,
                'message' => $exists ? 'Email is already registered' : 'Email is available'
            ]);
        } catch (\Exception $e) {
            \Log::error('Email check error', ['error' => $e->getMessage()]);
            return response()->json([
                'available' => false,
                'message' => 'Error checking email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered($request, $user)
    {
        // User is already logged in by Laravel's registration process
        // So we can merge cart and redirect without logging out
        
        // Merge guest cart with user cart
        $this->mergeGuestCart($request, $user);
        
        // Get the redirect URL from session
        $redirectUrl = session()->pull('redirect_after_login');
        
        \Log::info('User registered and logged in successfully', [
            'user_id' => $user->id,
            'email' => $user->email,
            'redirect_url' => $redirectUrl
        ]);
        
        // Set success message
        session()->flash('toast', [
            'type' => 'success',
            'title' => 'Welcome!',
            'message' => 'Your account has been created successfully.'
        ]);
        
        // Redirect to the page they came from (cart, checkout, etc.) or home
        if ($redirectUrl && !str_contains($redirectUrl, '/login') && !str_contains($redirectUrl, '/register')) {
            return redirect($redirectUrl);
        }
        
        // Default: redirect to home page
        return redirect('/');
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
        // Get the OLD session ID that we stored before registration
        $oldSessionId = $request->session()->get('_old_session_id');
        
        if (!$oldSessionId) {
            \Log::warning('No old session ID found for cart merge during registration');
            return;
        }
        
        \Log::info('Registration Cart Merge Debug', [
            'old_session_id' => $oldSessionId,
            'user_id' => $user->id,
        ]);
        
        // Get all cart items for the old session (guest cart)
        $guestCartItems = \App\Models\Cart::where('session_id', $oldSessionId)
            ->whereNull('user_id')
            ->get();
        
        \Log::info('Registration Guest Cart Items Found', [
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
                
                \Log::info('Registration Cart Item Merged', [
                    'cart_id' => $item->id,
                    'domain' => $item->domain,
                    'user_id' => $item->user_id
                ]);
            }
        }
        
        // Clean up the temporary session variable
        $request->session()->forget('_old_session_id');
    }
}
