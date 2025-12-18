<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Display checkout page
     */
    public function index(\Illuminate\Http\Request $request)
    {
        // Get user's cart items
        $cartItems = Cart::where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }
        
        // Get user data
        $user = Auth::user();
        
        // Detect country from IP
        $detectedCountry = $this->detectCountryFromIP($request);
        
        // Calculate totals using current prices from domain_prices table
        $subtotal = 0;
        $totalDiscount = 0;
        $icannFees = 0;
        
        foreach ($cartItems as $item) {
            $years = $item->registration_years ?? 1;
            
            // Fetch current prices from domain_prices table
            $tldWithoutDot = substr($item->tld, 1);
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            // Use current prices (fallback to stored if not found)
            $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
            $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
            
            // Calculate domain price: registration for 1st year + renewal for additional years
            if ($years == 1) {
                $subtotal += $registrationPrice;
            } else {
                $subtotal += $registrationPrice + (($years - 1) * $renewalPrice);
            }
            
            $totalDiscount += $item->discount_amount ?? 0;
            // Calculate ICANN fees per year
            $icannFees += 0.18 * $years;
        }
        
        // Calculate hosting total (monthly * 12) for display
        $totalHosting = $cartItems->sum(function($item) {
            return ($item->hosting_price ?? 0) * 12;
        });
        
        // Total calculation matching cart page: $total + icannFees - discount
        $total = $subtotal + $totalHosting + $icannFees - $totalDiscount;
        
        return view('checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'totalDiscount' => $totalDiscount,
            'totalHosting' => $totalHosting,
            'icannFees' => $icannFees,
            'total' => $total,
            'count' => $cartItems->count(),
            'user' => $user,
            'detected_country' => $detectedCountry['country'] ?? null,
            'detected_country_code' => $detectedCountry['country_code'] ?? null,
            'detected_phone_code' => $detectedCountry['phone_code'] ?? null,
        ]);
    }
    
    /**
     * Detect country from IP address
     */
    protected function detectCountryFromIP($request)
    {
        try {
            $ip = $request->ip();
            
            if ($ip === '127.0.0.1' || $ip === '::1') {
                $ip = '8.8.8.8';
            }
            
            $position = \Stevebauman\Location\Facades\Location::get($ip);
            
            if ($position) {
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
            'phone_code' => '+1'
        ];
    }
    
    /**
     * Get phone code by country code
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
     * Process checkout
     */
    public function process(Request $request)
    {
        // Validate request
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string',
        'country_code' => 'required|string',
        'address' => 'required|string',
        'city' => 'required|string',
        'state' => 'required|string',
        'zip_code' => 'required|string',
        'country' => 'required|string',
        'payment_method' => 'required|string',
        'card_number' => 'required_if:payment_method,visa,mastercard,amex',
        'expiry_date' => 'required_if:payment_method,visa,mastercard,amex',
        'cvv' => 'required_if:payment_method,visa,mastercard,amex',
        'cardholder_name' => 'required_if:payment_method,visa,mastercard,amex',
    ]);

    // Validate payment method
    $paymentMethod = $validated['payment_method'];
    
    // If card payment, validate the card details
    if (in_array($paymentMethod, ['visa', 'mastercard', 'amex'])) {
        $cardNumber = str_replace(' ', '', $request->input('card_number'));
        $expiryDate = $request->input('expiry_date');
        $cvv = $request->input('cvv');
        
        // Define valid test cards
        $validCards = [
            'visa' => [
                'number' => '4000002500001001',
                'expiry' => '01/27',
                'cvv' => '614'
            ],
            'mastercard' => [
                'number' => '5555555555554444',
                'expiry' => '03/27',
                'cvv' => '123'
            ],
            'amex' => [
                'number' => '370000000000002',
                'expiry' => '12/34',
                'cvv' => '1234'
            ]
        ];
        
        // Check if card is valid
        $isValidCard = false;
        if (isset($validCards[$paymentMethod])) {
            $validCard = $validCards[$paymentMethod];
            
            if ($cardNumber === $validCard['number'] && 
                $expiryDate === $validCard['expiry'] && 
                $cvv === $validCard['cvv']) {
                $isValidCard = true;
            }
        }
        
        if (!$isValidCard) {
            return back()->withErrors([
                'card_number' => 'Invalid card details. Please check your card number, expiry date, and CVV.'
            ])->withInput();
        }
    }
    
    // If wallet payment, check balance
    if ($paymentMethod === 'wallet') {
        $user = \Auth::user();
        $wallet = $user->wallet;
        
        if (!$wallet) {
            return back()->withErrors([
                'payment_method' => 'Wallet not found. Please select a different payment method.'
            ])->withInput();
        }
        
        // Get cart total (we'll calculate it below, but need to check here)
        $cartItems = \App\Models\Cart::where('user_id', \Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }
        
        // Calculate total
        $domainCost = 0;
        $hostingCost = 0;
        $icannFees = 0;
        $totalDiscount = 0;
        
        foreach ($cartItems as $item) {
            $years = $item->registration_years ?? 1;
            
            $tldWithoutDot = substr($item->tld, 1);
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
            $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
            
            if ($years == 1) {
                $domainCost += $registrationPrice;
            } else {
                $domainCost += $registrationPrice + (($years - 1) * $renewalPrice);
            }
            
            $icannFees += 0.18 * $years;
            
            if ($item->hosting_price) {
                $hostingCost += $item->hosting_price * 12;
            }
            
            $totalDiscount += $item->discount_amount ?? 0;
        }
        
        $total = $domainCost + $icannFees + $hostingCost - $totalDiscount;
        
        // Check if wallet has sufficient balance
        if ($wallet->current_balance < $total) {
            return back()->withErrors([
                'payment_method' => 'Insufficient wallet balance. Current balance: $' . number_format($wallet->current_balance, 2) . ', Required: $' . number_format($total, 2)
            ])->withInput();
        }
    }

    // Get cart items (again for main processing)
    $cartItems = \App\Models\Cart::where('user_id', \Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        // Calculate totals using registration + renewal pricing (same as checkout display)
        $domainCost = 0;
        $hostingCost = 0;
        $icannFees = 0;
        $totalDiscount = 0;
        
        foreach ($cartItems as $item) {
            $years = $item->registration_years ?? 1;
            
            // Fetch current prices from domain_prices table
            $tldWithoutDot = substr($item->tld, 1);
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            // Use current prices (fallback to stored if not found)
            $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
            $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
            
            // Calculate domain price: registration for 1st year + renewal for additional years
            if ($years == 1) {
                $domainCost += $registrationPrice;
            } else {
                $domainCost += $registrationPrice + (($years - 1) * $renewalPrice);
            }
            
            // Calculate ICANN fees per year
            $icannFees += 0.18 * $years;
            
            // Add hosting cost (monthly * 12)
            if ($item->hosting_price) {
                $hostingCost += $item->hosting_price * 12;
            }
            
            // Sum discounts
            $totalDiscount += $item->discount_amount ?? 0;
        }
        
        // Calculate totals
        $domainTotal = $domainCost + $icannFees;
        $subtotal = $domainCost + $hostingCost;
        $total = $domainTotal + $hostingCost - $totalDiscount;

        // Prepare billing info
        $billingInfo = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['country_code'] . ' ' . $validated['phone'],
            'address' => $validated['address'],
            'address_2' => $request->input('address_2'),
            'city' => $validated['city'],
            'state' => $validated['state'],
            'zip_code' => $validated['zip_code'],
            'country' => $validated['country'],
        ];

        // Create order
        $order = \App\Models\Order::create([
            'user_id' => \Auth::id(),
            'order_number' => \App\Models\Order::generateOrderNumber(),
            'status' => 'pending_payment', // Initially pending until payment is confirmed
            'subtotal' => $subtotal,
            'domain_cost' => $domainCost,
            'hosting_cost' => $hostingCost,
            'domain_total' => $domainTotal,
            'icann_fees' => $icannFees,
            'hosting_total' => $hostingCost,
            'discount' => $totalDiscount,
            'total' => $total,
            'payment_method' => $validated['payment_method'],
            'billing_info' => json_encode($billingInfo),
            'notes' => $request->input('notes'),
            'checkout_date' => now(),
        ]);

        // Create order items
        foreach ($cartItems as $cartItem) {
            // If cart item has both domain and hosting, create two separate order items
            if ($cartItem->domain && $cartItem->hosting_plan) {
                // Create domain item
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'type' => 'domain',
                    'item_name' => $cartItem->domain,
                    'years' => $cartItem->registration_years ?? 1,
                    'price' => $cartItem->price - ($cartItem->hosting_price ?? 0), // Subtract hosting price
                    'discount_amount' => $cartItem->discount_amount ?? 0,
                ]);
                
                // Create hosting addon item
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'type' => 'hosting',
                    'item_name' => $cartItem->hosting_plan,
                    'years' => $cartItem->registration_years ?? 1,
                    'price' => $cartItem->hosting_price ?? 0,
                    'discount_amount' => 0,
                ]);
            } else {
                // Single item (domain only or hosting only)
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'type' => $cartItem->hosting_plan ? 'hosting' : 'domain',
                    'item_name' => $cartItem->hosting_plan ?? $cartItem->domain,
                    'years' => $cartItem->registration_years ?? 1,
                    'price' => $cartItem->price,
                    'discount_amount' => $cartItem->discount_amount ?? 0,
                ]);
            }
        }

        // Mark order as paid (simulating successful payment)
        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        
        // Create notification for domain purchase (every time, not just first)
        $domainItems = $order->items()->where('type', 'domain')->get();
        if ($domainItems->count() > 0) {
            $notificationService = app(\App\Services\NotificationService::class);
            
            // Check if this is user's first domain
            $previousPaidOrders = \App\Models\Order::where('user_id', \Auth::id())
                ->where('status', 'paid')
                ->where('id', '!=', $order->id)
                ->whereHas('items', function($query) {
                    $query->where('type', 'domain');
                })
                ->count();
            
            $isFirstDomain = ($previousPaidOrders === 0);
            
            // Create notification for each domain
            foreach ($domainItems as $domain) {
                if ($isFirstDomain && $domainItems->first()->id === $domain->id) {
                    // First domain ever - special congratulations message
                    $notificationService->createFirstDomainNotification(
                        \Auth::id(),
                        $domain->item_name
                    );
                } else {
                    // Regular domain purchase notification
                    \App\Models\Notification::create([
                        'user_id' => \Auth::id(),
                        'type' => 'domain_purchased',
                        'title' => 'Domain Purchased Successfully! 🎉',
                        'message' => "Congratulations! {$domain->item_name} is now yours until " . now()->addYears($domain->years ?? 1)->format('M d, Y'),
                        'data' => [
                            'domain' => $domain->item_name,
                            'years' => $domain->years ?? 1,
                        ],
                    ]);
                }
            }
        }

        // Create hosting accounts for purchased hosting (only after payment is successful)
        foreach ($cartItems as $cartItem) {
            if ($cartItem->hosting_plan) {
                \App\Models\Hosting::create([
                    'user_id' => \Auth::id(),
                    'domain' => $cartItem->domain ?? 'N/A',
                    'plan' => $cartItem->hosting_plan,
                    'status' => 'active',
                    'billing_cycle' => 'monthly',
                    'price' => $cartItem->hosting_price ?? $cartItem->price,
                    'next_due_date' => now()->addMonth(),
                    'expiry_date' => now()->addYear(),
                    'created_at' => now(),
                ]);
            }
        }

        // Clear cart
        \App\Models\Cart::where('user_id', \Auth::id())->delete();

        // Process wallet payment if applicable
        if ($paymentMethod === 'wallet') {
            $user = \Auth::user();
            $wallet = $user->wallet;
            
            // Deduct amount from wallet
            $wallet->current_balance -= $total;
            $wallet->save();
            
            // Create wallet transaction
            \App\Models\WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'amount' => $total,
                'balance_after' => $wallet->current_balance,
                'description' => 'Payment for Order #' . $order->order_number,
                'reference' => 'order',
                'reference_id' => $order->id,
            ]);
            
            // Update order status to completed
            $order->update(['status' => 'completed']);
            
            // Create notification
            \App\Models\Notification::create([
                'user_id' => \Auth::id(),
                'type' => 'success',
                'title' => 'Payment Successful! 💰',
                'message' => "Your order #{$order->order_number} has been paid using your wallet. Amount: \${$total}",
                'data' => [
                    'order_number' => $order->order_number,
                    'amount' => $total,
                ],
            ]);
        } elseif (in_array($paymentMethod, ['visa', 'mastercard', 'amex'])) {
            // Card payment successful - update order status
            $order->update(['status' => 'completed']);
            
            // Create notification
            \App\Models\Notification::create([
                'user_id' => \Auth::id(),
                'type' => 'success',
                'title' => 'Payment Successful! 💳',
                'message' => "Your order #{$order->order_number} has been paid successfully using " . ucfirst($paymentMethod) . ". Amount: \${$total}",
                'data' => [
                    'order_number' => $order->order_number,
                    'amount' => $total,
                ],
            ]);
        }

        // Redirect to success page with order info
        return redirect()->route('checkout.success', ['order' => $order->order_number]);
    }
    
    /**
     * Show checkout success page
     */
    public function success(Request $request)
    {
        $orderNumber = $request->query('order');
        
        if (!$orderNumber) {
            return redirect()->route('cart');
        }
        
        // Get order details
        $order = \App\Models\Order::where('order_number', $orderNumber)
            ->where('user_id', \Auth::id())
            ->with('items')
            ->first();
        
        if (!$order) {
            return redirect()->route('cart');
        }
        
        return view('checkout-success', compact('order'));
    }
}
