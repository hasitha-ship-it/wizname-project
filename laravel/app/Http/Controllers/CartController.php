<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        try {
            // Log incoming request
            Log::info('Cart add request received', [
                'data' => $request->all(),
                'user_id' => Auth::id(),
                'session_id' => session()->getId()
            ]);

            $validated = $request->validate([
                'domain' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
            ]);

            $domain = strtolower(trim($validated['domain']));
            $domain = $validated['domain'];
            $price = $validated['price'];
            $tld = '.' . substr($domain, strrpos($domain, '.') + 1);
            
            // Get user ID and session ID
            $userId = Auth::id(); // Will be null if not logged in
            $sessionId = session()->getId();

            Log::info('Processing cart add', [
                'domain' => $domain,
                'price' => $price,
                'tld' => $tld,
                'user_id' => $userId,
                'session_id' => $sessionId
            ]);

            // Check if domain already in cart
            $existing = Cart::where('domain', $domain)
                ->where(function($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })
                ->first();

            if ($existing) {
                Log::info('Domain already in cart', ['domain' => $domain]);
                return response()->json([
                    'success' => false,
                    'message' => 'This domain is already in your cart'
                ], 400);
            }

            // Get TLD without dot for database lookup
            $tldWithoutDot = substr($tld, 1); // Remove the dot
            
            // Fetch domain prices from domain_prices table
            $domainPrice = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            if (!$domainPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Domain price not found for this extension'
                ], 404);
            }
            
            // Add to cart - set user_id to null if user is not logged in
            $cartItem = Cart::create([
                'user_id' => $userId, // This will be NULL for guests
                'session_id' => $sessionId,
                'domain' => $domain,
                'price' => $domainPrice->registration_price, // Registration price from DB
                'renewal_price' => $domainPrice->renewal_price, // Renewal price from DB
                'tld' => $tld,
            ]);

            Log::info('Cart item created', ['id' => $cartItem->id]);

            // Get updated cart summary
            $summary = $this->getCartSummary($userId, $sessionId);

            Log::info('Cart summary', $summary);

            return response()->json([
                'success' => true,
                'message' => 'Domain added to cart successfully',
                'cart' => $summary
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Cart validation error', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid data provided',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Cart add error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart'
            ], 500);
        }
    }

    /**
     * Get cart summary (for AJAX requests)
     */
    public function summary(Request $request)
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();
        
        $summary = $this->getCartSummary($userId, $sessionId);
        
        return response()->json($summary);
    }

    /**
     * View full cart page
     */
    public function index()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();

        $cartItems = Cart::query()
            ->with('promoCode') // Eager load promo code relationship
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate total using current prices from domain_prices table
        $total = $cartItems->sum(function($item) {
            $years = $item->registration_years ?? 1;
            
            // Fetch current prices from domain_prices table
            $tldWithoutDot = substr($item->tld, 1);
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            // Use current prices (fallback to stored if not found)
            $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
            $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
            
            if ($years == 1) {
                return $registrationPrice;
            } else {
                return $registrationPrice + (($years - 1) * $renewalPrice);
            }
        });

        return view('cart', [
            'cartItems' => $cartItems,
            'total' => $total,
            'count' => $cartItems->count()
        ]);
    }

    /**
     * View item details page with pricing breakdown
     */
    public function viewItem()
    {
        // Store previous URL in session for "Continue Shopping" button
        if (request()->headers->get('referer')) {
            session(['previous_url' => request()->headers->get('referer')]);
        }
        
        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();

        $cartItems = Cart::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
            ->orderBy('created_at', 'desc')
            ->get();

        // Enrich cart items with calculated values and current prices
        $enrichedItems = $cartItems->map(function($item) {
            $years = $item->registration_years ?? 1;
            
            // Fetch CURRENT prices from domain_prices table
            $tldWithoutDot = substr($item->tld, 1); // Remove the dot from .com -> com
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            // Use current prices if available, fallback to stored prices
            if ($currentPrices) {
                $item->current_registration_price = $currentPrices->registration_price;
                $item->current_renewal_price = $currentPrices->renewal_price;
                $item->current_icann_fee = $currentPrices->icann_fee ?? 0.18;
                
                // Calculate domain total with current prices
                if ($years == 1) {
                    $item->domain_total = $currentPrices->registration_price;
                } else {
                    $item->domain_total = $currentPrices->registration_price + (($years - 1) * $currentPrices->renewal_price);
                }
                
                // ICANN fee multiplied by years
                $item->icann_fee = ($currentPrices->icann_fee ?? 0.18) * $years;
                $item->icann_fee_per_year = $currentPrices->icann_fee ?? 0.18;
            } else {
                // Fallback to stored prices
                $item->current_registration_price = $item->registration_price ?? $item->price;
                $item->current_renewal_price = $item->renewal_price ?? $item->price;
                $item->current_icann_fee = 0.18;
                
                $item->domain_total = $item->price * $years;
                $item->icann_fee = 0.18 * $years;
                $item->icann_fee_per_year = 0.18;
            }
            
            return $item;
        });

        // Calculate order summary
        $subtotal = $enrichedItems->sum('domain_total');
        $totalIcannFees = $enrichedItems->sum('icann_fee');
        $grandTotal = $subtotal + $totalIcannFees;

        return view('view-item', [
            'cartItems' => $enrichedItems,
            'subtotal' => $subtotal,
            'totalIcannFees' => $totalIcannFees,
            'grandTotal' => $grandTotal,
            'count' => $cartItems->count()
        ]);
    }

    /**
     * Get list of domain names in cart (for checking already added domains)
     */
    public function getCartDomains()
    {
        $items = $this->getCartItems();
        $domains = array_map(function($item) {
            return $item->domain;
        }, $items);
        
        return response()->json([
            'domains' => $domains
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        try {
            $userId = Auth::id();
            $sessionId = $userId ? null : session()->getId();

            $cartItem = Cart::where('id', $id)
                ->where(function($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })
                ->first();

            if (!$cartItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            $cartItem->delete();

            // Get updated cart summary
            $summary = $this->getCartSummary($userId, $sessionId);

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart' => $summary
            ]);

        } catch (\Exception $e) {
            Log::error('Cart remove error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item from cart'
            ], 500);
        }
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        try {
            $userId = Auth::id();
            $sessionId = $userId ? null : session()->getId();

            Cart::query()
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully',
                'cart' => [
                    'count' => 0,
                    'total' => 0
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Cart clear error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart'
            ], 500);
        }
    }

    /**
     * Helper method to get cart summary
     */
    private function getCartSummary($userId, $sessionId)
    {
        $count = Cart::getCount($userId, $sessionId);
        $total = Cart::getTotal($userId, $sessionId);

        return [
            'count' => $count,
            'total' => number_format($total, 2),
            'total_raw' => $total
        ];
    }

    /**
     * Get cart count (for header badge)
     */
    public function getCount()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();
        
        $items = Cart::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
            ->get();

        $count = $items->count();
        
        // Calculate total
        $total = $items->sum(function($item) {
            $years = $item->registration_years ?? 1;
            
            // Fetch current prices from domain_prices table
            $tldWithoutDot = substr($item->tld, 1);
            $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
            
            // Use current prices (fallback to stored if not found)
            $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
            $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
            
            if ($years == 1) {
                return $registrationPrice;
            } else {
                return $registrationPrice + (($years - 1) * $renewalPrice);
            }
        });
        
        return response()->json([
            'count' => $count,
            'total' => number_format($total, 2, '.', '')
        ]);
    }

    /**
     * Update hosting for cart item
     */
    public function updateHosting(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'hosting_type' => 'nullable|string',
                'hosting_plan' => 'nullable|string',
                'hosting_price' => 'nullable|numeric|min:0',
            ]);

            $userId = Auth::id();
            $sessionId = $userId ? null : session()->getId();

            $cartItem = Cart::where('id', $id)
                ->where(function($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })
                ->firstOrFail();

            $cartItem->update([
                'hosting_type' => $validated['hosting_type'],
                'hosting_plan' => $validated['hosting_plan'],
                'hosting_price' => $validated['hosting_price'],
            ]);

            Log::info('Hosting updated', ['cart_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Hosting plan updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Hosting update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update hosting plan'
            ], 500);
        }
    }

    /**
     * Update registration period
     */
    public function updatePeriod(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'years' => 'required|integer|min:1|max:10',
            ]);

            $userId = Auth::id();
            $sessionId = session()->getId();

            $cartItem = Cart::where('id', $id)
                ->where(function($query) use ($userId, $sessionId) {
                    if ($userId) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->where('session_id', $sessionId);
                    }
                })
                ->firstOrFail();

            $cartItem->update([
                'registration_years' => $validated['years'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Period updated successfully'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Cart item not found: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Period validation error: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Invalid period value'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Period update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update period: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get hosting plans for cart
     */
    public function getHostingPlans($type)
    {
        $plans = \App\Models\HostingPlan::where('type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        return response()->json($plans);
    }

    /**
     * Apply promo code to cart
     */
    public function applyPromoCode(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!auth()->check()) {
                // Store cart page URL (not the API endpoint) for redirect after login
                session()->put('redirect_after_login', url('/cart'));
                
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to apply promo codes',
                    'redirect' => url('/login')
                ], 401);
            }

            $validated = $request->validate([
                'code' => 'required|string'
            ]);

            $userId = auth()->id();
            $sessionId = session()->getId();

            // Find promo code
            $promoCode = \App\Models\PromoCode::where('code', strtoupper($validated['code']))
                ->with('extensions')
                ->first();

            if (!$promoCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid promo code'
                ], 404);
            }

            // Validate promo code
            if (!$promoCode->isValid()) {
                if (!$promoCode->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This promo code is inactive'
                    ], 400);
                }
                
                if (\Carbon\Carbon::parse($promoCode->expire_date)->isPast()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This promo code has expired'
                    ], 400);
                }
                
                if ($promoCode->max_uses && $promoCode->current_uses >= $promoCode->max_uses) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This promo code has reached maximum uses'
                    ], 400);
                }
            }

            // Get cart items
            $cartItems = Cart::where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your cart is empty'
                ], 400);
            }

            // Check if promo code applies to any cart items
            $applicableItems = [];
            $totalDiscount = 0;
            $appliedExtensions = []; // Track which extensions have been discounted

            foreach ($cartItems as $item) {
                // Extract TLD from domain
                $domain = $item->domain;
                $parts = explode('.', $domain);
                $tld = '.' . end($parts);

                // Check if promo code applies to this TLD
                // AND this extension hasn't been discounted yet
                if ($promoCode->appliesToExtension($tld) && !in_array($tld, $appliedExtensions)) {
                    $discount = $promoCode->calculateDiscount($item->price);
                    $totalDiscount += $discount;
                    $applicableItems[] = $item->id;
                    $appliedExtensions[] = $tld; // Mark this extension as discounted
                }
            }

            if (empty($applicableItems)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This promo code doesn\'t apply to your cart items'
                ], 400);
            }

            // Apply promo code to cart items (only one per extension)
            foreach ($cartItems as $item) {
                if (in_array($item->id, $applicableItems)) {
                    $discount = $promoCode->calculateDiscount($item->price);
                    $item->promo_code_id = $promoCode->id;
                    $item->discount_amount = $discount;
                    $item->save();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Promo code applied successfully!',
                'discount' => $totalDiscount,
                'code' => $promoCode->code
            ]);

        } catch (\Exception $e) {
            \Log::error('Promo code application error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to apply promo code'
            ], 500);
        }
    }

    /**
     * Remove promo code from cart
     */
    public function removePromoCode()
    {
        try {
            $userId = auth()->id();
            $sessionId = $userId ? null : session()->getId();

            \Log::info('Removing promo code', [
                'user_id' => $userId,
                'session_id' => $sessionId
            ]);

            // Remove promo code from all cart items
            $updated = Cart::where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->update([
                'promo_code_id' => null,
                'discount_amount' => 0
            ]);

            \Log::info('Promo code removed from items', ['count' => $updated]);

            return response()->json([
                'success' => true,
                'message' => 'Promo code removed'
            ]);

        } catch (\Exception $e) {
            \Log::error('Promo code removal error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove promo code: ' . $e->getMessage()
            ], 500);
        }
    }
}
