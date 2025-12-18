<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the user dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get user's paid orders to calculate statistics
        $paidOrders = \App\Models\Order::where('user_id', $user->id)
            ->where('status', 'paid')
            ->with('items')
            ->get();
        
        // Count domains and hosting from order items
        $totalDomains = 0;
        $totalHosting = 0;
        
        foreach ($paidOrders as $order) {
            foreach ($order->items as $item) {
                if ($item->type === 'domain') {
                    $totalDomains++;
                } elseif ($item->type === 'hosting') {
                    $totalHosting++;
                }
            }
        }
        
        // Calculate portfolio value (total amount spent on all paid orders)
        $portfolioValue = $paidOrders->sum('total');
        
        // Count total paid invoices
        $totalInvoices = $paidOrders->count();
        
        // Get upcoming renewals (domains expiring within 30 days)
        $upcomingRenewals = [];
        $renewalsTotal = 0;
        $now = now();
        $thirtyDaysFromNow = now()->addDays(30);
        
        foreach ($paidOrders as $order) {
            $checkoutDate = $order->checkout_date ?? $order->created_at;
            
            foreach ($order->items as $item) {
                if ($item->type === 'domain') {
                    // Calculate expiry date: checkout_date + years
                    $expiryDate = $checkoutDate->copy()->addYears($item->years);
                    
                    // Check if expiry is within next 30 days
                    if ($expiryDate->between($now, $thirtyDaysFromNow)) {
                        // Get renewal price from domain_prices table
                        $tld = substr(strstr($item->item_name, '.'), 1); // Extract TLD (remove dot)
                        $domainPrice = \App\Models\DomainPrice::where('tld', $tld)->first();
                        $renewalPrice = $domainPrice ? $domainPrice->renewal_price : $item->price;
                        
                        $upcomingRenewals[] = [
                            'domain' => $item->item_name,
                            'expiry_date' => $expiryDate,
                            'renewal_price' => $renewalPrice,
                        ];
                        
                        $renewalsTotal += $renewalPrice;
                    }
                }
            }
        }
        
        // Sort by expiry date (soonest first)
        usort($upcomingRenewals, function($a, $b) {
            return $a['expiry_date'] <=> $b['expiry_date'];
        });
        
        return view('user.dashboard', compact(
            'totalDomains',
            'totalHosting',
            'portfolioValue',
            'totalInvoices',
            'upcomingRenewals',
            'renewalsTotal'
        ));
    }

    /**
 * Show the user domains page.
 *
 * @return \Illuminate\Contracts\Support\Renderable
 */
public function domains()
{
    $user = auth()->user();
    
    // Get user's paid orders with domain items
    $paidOrders = \App\Models\Order::where('user_id', $user->id)
        ->where('status', 'paid')
        ->with('items')
        ->get();
    
    $domains = [];
    $now = now();
    $thirtyDaysFromNow = now()->addDays(30);
    
    foreach ($paidOrders as $order) {
        $checkoutDate = $order->checkout_date ?? $order->created_at;
        
        foreach ($order->items as $item) {
            if ($item->type === 'domain') {
                // Calculate expiry date
                $expiryDate = $checkoutDate->copy()->addYears($item->years);
                
                // Determine status
                $status = 'Active';
                $statusClass = 'status-active';
                
                if ($expiryDate->isPast()) {
                    $status = 'Expired';
                    $statusClass = 'status-expired';
                } elseif ($expiryDate->between($now, $thirtyDaysFromNow)) {
                    $status = 'Expiring Soon';
                    $statusClass = 'status-expiring';
                }
                
                // Extract domain name and TLD
                $fullDomain = $item->item_name;
                $parts = explode('.', $fullDomain, 2);
                $domainName = $parts[0];
                $tld = isset($parts[1]) ? '.' . $parts[1] : '';
                
                $domains[] = [
                    'full_name' => $fullDomain,
                    'name' => $domainName,
                    'tld' => $tld,
                    'expiry_date' => $expiryDate,
                    'status' => $status,
                    'status_class' => $statusClass,
                    'order_id' => $order->id,
                ];
            }
        }
    }
    
    return view('user.domains', compact('domains'));
}

    /**
     * Show the user hosting page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function hosting()
    {
        return view('user.hosting');
    }

    /**
 * Show the user invoices page.
 *
 * @return \Illuminate\Contracts\Support\Renderable
 */
public function invoices()
{
    $user = auth()->user();
    
    // Get all user orders
    $orders = \App\Models\Order::where('user_id', $user->id)
        ->with('items')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Calculate statistics
    $totalRevenue = $orders->where('status', 'paid')->sum('total');
    $paidInvoicesTotal = $orders->where('status', 'paid')->sum('total');
    $pendingCount = $orders->where('status', 'pending')->count();
    $totalInvoices = $orders->count();
    
    // Format invoices for display
    $invoices = $orders->map(function($order) {
        // Group items by type
        $items = $order->items->groupBy('type')->map(function($group) {
            return $group->count();
        });
        
        // Create description
        $descriptions = [];
        if (isset($items['domain'])) {
            $descriptions[] = $items['domain'] . ' domain' . ($items['domain'] > 1 ? 's' : '');
        }
        if (isset($items['hosting'])) {
            $descriptions[] = $items['hosting'] . ' hosting';
        }
        
        $description = implode(', ', $descriptions);
        
        // Status mapping
        $statusMap = [
            'paid' => ['label' => 'Paid', 'class' => 'status-paid'],
            'pending' => ['label' => 'Pending', 'class' => 'status-pending'],
            'cancelled' => ['label' => 'Cancelled', 'class' => 'status-cancelled'],
        ];
        
        $status = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'status-pending'];
        
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'description' => $description,
            'date' => $order->created_at->format('M d, Y'),
            'due_date' => $order->created_at->addDays(30)->format('M d, Y'),
            'amount' => $order->total,
            'status_label' => $status['label'],
            'status_class' => $status['class'],
        ];
    });
    
    return view('user.invoices', compact(
        'invoices',
        'totalRevenue',
        'paidInvoicesTotal',
        'pendingCount',
        'totalInvoices'
    ));
}

    /**
     * Show the user offers page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function offers()
    {
        return view('user.offers');
    }

    /**
 * Show the user billing page.
 *
 * @return \Illuminate\Contracts\Support\Renderable
 */
public function billing()
{
    $user = auth()->user();
    
    // Get or create wallet for user
    $wallet = \App\Models\Wallet::firstOrCreate(
        ['user_id' => $user->id],
        ['current_balance' => 0.00]
    );
    
    // Get recent transactions
    $transactions = \App\Models\WalletTransaction::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    return view('user.billing', compact('wallet', 'transactions'));
}

    /**
     * Show the user notifications page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function notifications()
    {
        return view('user.notifications');
    }

    /**
     * Show the user settings page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function settings()
    {
        return view('user.settings');
    }

    /**
     * Show the user help page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function help()
    {
        return view('user.help');
    }

    /**
 * Search for a domain in Wizname database
 *
 * @param Request $request
 * @return \Illuminate\Http\JsonResponse
 */
public function searchDomain(Request $request)
{
    $domain = $request->input('domain');
    
    // Check Wizname database (hostings table) with user relationship
    $hosting = \App\Models\Hosting::with('user')->where('domain', strtolower($domain))->first();
    
    if ($hosting) {
        // Domain found in Wizname database
        return response()->json([
            'found' => true,
            'source' => 'wizname',
            'data' => [
                'domain' => $hosting->domain,
                'price' => $hosting->price,
                'owner_name' => $hosting->user->first_name . ' ' . $hosting->user->last_name,
                'owner_country' => $hosting->user->country ?? 'N/A',
                'owner_email' => $hosting->user->email,
                'status' => $hosting->status,
                'billing_cycle' => $hosting->billing_cycle
            ]
        ]);
    }
    
    // If not found in Wizname DB, check Sedo
    $sedoService = app(\App\Services\SedoService::class);
    $sedoResult = $sedoService->checkDomainAvailability($domain);
    
    if ($sedoResult && $sedoResult['forSale']) {
        return response()->json([
            'found' => true,
            'source' => 'sedo',
            'data' => $sedoResult
        ]);
    }
    
    return response()->json([
        'found' => false,
        'message' => 'Domain not available'
    ]);
}

    /**
     * Submit an offer for a domain
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitOffer(Request $request)
    {
        $validated = $request->validate([
            'domain' => 'required|string',
            'offer_price' => 'required|numeric|min:1',
            'message' => 'nullable|string',
            'source' => 'required|in:wizname,sedo'
        ]);
        
        if ($validated['source'] === 'wizname') {
            // Find the hosting/domain
            $hosting = \App\Models\Hosting::where('domain', strtolower($validated['domain']))->first();
            
            if (!$hosting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Domain not found'
                ], 404);
            }
            
            // Create the offer
            $offer = \App\Models\Offer::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $hosting->user_id,
                'hosting_id' => $hosting->id,
                'domain' => $validated['domain'],
                'offer_price' => $validated['offer_price'],
                'message' => $validated['message'] ?? '',
                'status' => 'pending',
                'source' => 'wizname'
            ]);
            
            // Create notification for domain owner
            $notificationService = app(\App\Services\NotificationService::class);
            $senderName = auth()->user()->first_name . ' ' . auth()->user()->last_name;
            $notificationService->createOfferReceivedNotification(
                $hosting->user_id,
                $validated['domain'],
                $validated['offer_price'],
                $senderName
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Offer submitted successfully',
                'offer_id' => $offer->id
            ]);
        }
        
        if ($validated['source'] === 'sedo') {
            // Submit to Sedo API
            $sedoService = app(\App\Services\SedoService::class);
            $result = $sedoService->submitOffer(
                $validated['domain'],
                $validated['offer_price'],
                $validated['message'] ?? '',
                [
                    'username' => auth()->user()->name,
                    'email' => auth()->user()->email
                ]
            );
            
            return response()->json($result);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Invalid source'
        ], 400);
    }

    /**
 * Get received offers for the current user
 *
 * @return \Illuminate\Http\JsonResponse
 */
public function getReceivedOffers()
{
    $user = auth()->user();
    
    // Fetch offers where current user is the receiver (domain owner)
    $offers = \App\Models\Offer::with(['sender', 'hosting'])
        ->where('receiver_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Format offers for display
    $formattedOffers = $offers->map(function($offer) {
        return [
            'id' => $offer->id,
            'domain' => $offer->domain,
            'from_name' => $offer->sender->first_name . ' ' . $offer->sender->last_name,
            'from_email' => $offer->sender->email,
            'from_country' => $offer->sender->country ?? 'N/A',
            'asking_price' => $offer->hosting->price ?? 0,
            'offer_amount' => $offer->offer_price,
            'message' => $offer->message,
            'status' => $offer->status,
            'received_at' => $offer->created_at->diffForHumans()
        ];
    });
    
    return response()->json($formattedOffers);
}


    /**
     * Update user profile
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . auth()->id(),
        ]);
        
        $user = auth()->user();
        $user->username = $validated['username'];
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    /**
     * Update user password
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        $user = auth()->user();
        
        // Check if current password is correct
        if (!\Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }
        
        // Update password
        $user->password = \Hash::make($validated['new_password']);
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }

    /**
     * Update user currency and language preferences
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'required|in:USD,EUR,GBP,JPY,CAD,AUD,CHF,CNY,INR,BRL,MXN,SGD,HKD,NZD,SEK',
            'language' => 'required|in:en,es,fr,de,zh',
        ]);
        
        $user = auth()->user();
        $user->currency = $validated['currency'];
        $user->language = $validated['language'];
        $user->save();
        
        // Update session
        session(['currency' => $validated['currency']]);
        session(['language' => $validated['language']]);
        
        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully',
            'currency' => $validated['currency'],
            'language' => $validated['language']
        ]);
    }
}
