<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use App\Notifications\VerifyAdminEmail;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Get all data from database
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        $totalDomains = \App\Models\OrderItem::where('type', 'domain')->count();
        $totalHosting = \App\Models\OrderItem::where('type', 'hosting')->count();
        $totalOrders = \App\Models\Order::count();
        
        // Calculate revenue from paid orders
        $totalRevenue = \App\Models\Order::where('status', 'paid')->sum('total');
        
        // Get pending orders
        $pendingOrders = \App\Models\Order::whereIn('status', ['pending', 'pending_payment'])->count();
        
        // Get active domains (not expired)
        $activeDomains = \App\Models\OrderItem::where('type', 'domain')
            ->whereHas('order', function($query) {
                $query->where('status', 'paid');
            })
            ->count();
        
        // Get active hosting
        $activeHosting = \App\Models\OrderItem::where('type', 'hosting')
            ->whereHas('order', function($query) {
                $query->where('status', 'paid')
                      ->where('status', '!=', 'suspended');
            })
            ->count();
        
        // Get recent orders
        $recentOrders = \App\Models\Order::with('user')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function($order) {
                return [
                    'order_number' => $order->order_number,
                    'customer' => $order->user->username,
                    'amount' => $order->total,
                    'status' => ucfirst($order->status),
                    'date' => $order->created_at->format('M d, Y'),
                ];
            });
        
        $stats = [
            'users' => $totalUsers,
            'domains' => $totalDomains,
            'hosting' => $totalHosting,
            'orders' => $totalOrders,
            'revenue' => $totalRevenue,
            'pending_orders' => $pendingOrders,
            'active_domains' => $activeDomains,
            'active_hosting' => $activeHosting,
        ];
        
        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
    
    /**
     * Dashboard method (alias for index)
     */
    public function dashboard()
    {
        return $this->index();
    }
    
    
    public function users()
    {
        // Get all users from database (excluding admins and suspended users)
        $allUsers = User::where('role', '!=', 'admin')
            ->whereNull('suspended_at')
            ->get();
        
        // Calculate stats
        $activeUsers = $allUsers->filter(function($user) {
            return $user->isActive();
        });
        
        $inactiveUsers = $allUsers->filter(function($user) {
            return !$user->isActive();
        });
        
        $paidUsers = $allUsers->filter(function($user) {
            return $user->isPaidUser();
        });
        
        $freeUsers = $allUsers->filter(function($user) {
            return !$user->isPaidUser();
        });
        
        $suspendedCount = User::where('role', '!=', 'admin')
            ->whereNotNull('suspended_at')
            ->count();
        
        $userStats = [
            'total' => $allUsers->count(),
            'active' => $activeUsers->count(),
            'inactive' => $inactiveUsers->count(),
            'suspended' => $suspendedCount,
            'paid' => $paidUsers->count(),
            'free' => $freeUsers->count(),
        ];
        
        // Format users data
        $users = $allUsers->map(function($user) {
            return [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'status' => $user->isActive() ? 'Active' : 'Inactive',
                'user_type' => $user->isPaidUser() ? 'Paid' : 'Free',
                'joined' => $user->created_at->format('M d, Y'),
            ];
        });

        return view('admin.users', compact('userStats', 'users'));
    }


    /**
     * Show the domains page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function domains()
    {
        // Get all domain order items with user and order relationships
        $domainItems = \App\Models\OrderItem::where('type', 'domain')
            ->with(['order.user'])
            ->get();
        
        // Calculate stats
        $total = $domainItems->count();
        $active = 0;
        $expired = 0;
        $expiringSoon = 0;
        
        // Format domains data
        $domains = $domainItems->map(function($item) use (&$active, &$expired, &$expiringSoon) {
            $user = $item->order->user;
            
            // Calculate expiry date (register date + years)
            $registerDate = $item->created_at;
            $expiryDate = $registerDate->copy()->addYears($item->years ?? 1);
            
            // Determine status
            $now = now();
            if ($expiryDate->isPast()) {
                $status = 'Expired';
                $expired++;
            } else {
                $status = 'Active';
                $active++;
                
                // Check if expiring soon (within 1 month = 30 days)
                $daysUntilExpiry = $now->diffInDays($expiryDate, false);
                if ($daysUntilExpiry <= 30 && $daysUntilExpiry > 0) {
                    $expiringSoon++;
                }
            }
            
            return [
                'domain' => $item->item_name,
                'customer' => $user->username,
                'register_date' => $registerDate->format('M d, Y'),
                'expiry' => $expiryDate->format('M d, Y'),
                'status' => $status,
            ];
        });
        
        $domainStats = [
            'total' => $total,
            'active' => $active,
            'expiring' => $expiringSoon,
            'expired' => $expired,
        ];
        
        return view('admin.domains', compact('domainStats', 'domains'));
    }
    
    /**
     * Show the hosting page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function hosting()
    {
        // Get all hosting accounts with user relationship
        $hostingAccounts = \App\Models\Hosting::with('user')->latest()->get();
        
        $total = $hostingAccounts->count();
        $active = 0;
        $suspended = 0;
        $expired = 0;
        
        // Format hosting data
        $hosting = $hostingAccounts->map(function($account) use (&$active, &$suspended, &$expired) {
            // Status is automatically calculated by the model based on expiry_date
            $status = $account->status;
            
            // Count statuses
            if ($status === 'active') $active++;
            elseif ($status === 'suspended') $suspended++;
            elseif ($status === 'expired') $expired++;
            
            // Determine hosting type from plan name
            $packageName = $account->plan;
            $hostingType = (stripos($packageName, 'dedicated') !== false) ? 'Dedicated' : 'Shared';
            
            return [
                'id' => $account->id,
                'domain' => $account->domain,
                'package' => $packageName,
                'customer' => $account->user->username,
                'status' => ucfirst($status),
                'price' => number_format($account->price, 2),
                'billing_cycle' => ucfirst($account->billing_cycle),
                'next_due' => $account->next_due_date ? $account->next_due_date->format('M d, Y') : 'N/A',
                'expiry_date' => $account->expiry_date ? $account->expiry_date->format('M d, Y') : 'N/A',
                'hosting_type' => $hostingType,
            ];
        });
        
        $hostingStats = [
            'total' => $total,
            'active' => $active,
            'suspended' => $suspended,
            'expired' => $expired,
        ];
        
        return view('admin.hosting', compact('hostingStats', 'hosting'));
    }
    
    /**
     * Suspend a hosting package
     */
    public function suspendHosting($id)
    {
        try {
            $hostingItem = \App\Models\OrderItem::findOrFail($id);
            $order = $hostingItem->order;
            
            // Update order status to suspended
            $order->status = 'suspended';
            $order->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Hosting package suspended successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to suspend hosting: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
    public function orders()
    {
        // Get all orders from database
        $allOrders = \App\Models\Order::with('user')->latest()->get();
        
        // Calculate stats
        $total = $allOrders->count();
        $pending = $allOrders->where('status', 'pending')->count();
        $paid = $allOrders->where('status', 'paid')->count();
        $cancelled = $allOrders->where('status', 'cancelled')->count();
        
        $orderStats = [
            'total' => $total,
            'pending' => $pending,
            'paid' => $paid,
            'cancelled' => $cancelled,
        ];
        
        // Format orders data
        $orders = $allOrders->map(function($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer' => $order->user->username, // Show username instead of name
                'total' => '$' . number_format($order->total, 2),
                'status' => ucfirst($order->status), // Pending, Paid, Cancelled, etc.
                'date' => $order->created_at->format('M d, Y'),
            ];
        });
        
        return view('admin.orders', compact('orderStats', 'orders'));
    }
    
    /**
     * Get order details
     */
    public function getOrderDetails($id)
    {
        try {
            $order = \App\Models\Order::with('user', 'items')->findOrFail($id);
            
            // Group items - domains with their hosting addons
            $groupedItems = [];
            $orderItems = $order->items;
            
            foreach ($orderItems as $item) {
                if ($item->type === 'domain') {
                    $groupedItems[] = [
                        'name' => $item->item_name,
                        'type' => 'Domain',
                        'years' => $item->years ?? 1,
                        'price' => $item->price,
                        'addons' => []
                    ];
                }
            }
            
            // Add hosting as addons to domains, or as standalone if no domain
            foreach ($orderItems as $item) {
                if ($item->type === 'hosting') {
                    $added = false;
                    // Try to add as addon to a domain with same years
                    foreach ($groupedItems as &$groupedItem) {
                        if ($groupedItem['type'] === 'Domain' && $groupedItem['years'] === ($item->years ?? 1)) {
                            $groupedItem['addons'][] = [
                                'name' => $item->item_name,
                                'price' => $item->price,
                            ];
                            $groupedItem['price'] += $item->price; //Add hosting price to total
                            $added = true;
                            break;
                        }
                    }
                    
                    // If not added as addon, add as standalone
                    if (!$added) {
                        $groupedItems[] = [
                            'name' => $item->item_name,
                            'type' => 'Hosting',
                            'years' => $item->years ?? 1,
                            'price' => $item->price,
                            'addons' => []
                        ];
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer' => $order->user->username,
                    'email' => $order->user->email,
                    'domain_cost' => $order->domain_cost ?? 0,
                    'hosting_cost' => $order->hosting_cost ?? 0,
                    'domain_total' => $order->domain_total ?? 0,
                    'icann_fees' => $order->icann_fees ?? 0,
                    'hosting_total' => $order->hosting_total ?? 0,
                    'subtotal' => $order->subtotal,
                    'discount' => $order->discount,
                    'total' => $order->total,
                    'status' => ucfirst($order->status),
                    'payment_method' => $order->payment_method,
                    'checkout_date' => $order->checkout_date ? $order->checkout_date->format('M d, Y H:i A') : $order->created_at->format('M d, Y H:i A'),
                    'items' => $groupedItems,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch order details: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Show the invoices page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function invoices()
    {
        // Get all orders (each order is essentially an invoice)
        $allOrders = \App\Models\Order::with('user', 'items')->latest()->get();
        
        // Calculate stats
        $total = $allOrders->count();
        $paid = $allOrders->where('status', 'paid')->count();
        $unpaid = $allOrders->whereIn('status', ['pending', 'pending_payment'])->count();
        $totalPaidAmount = $allOrders->where('status', 'paid')->sum('total');
        
        $invoiceStats = [
            'total' => $total,
            'paid' => $totalPaidAmount,
            'unpaid' => $unpaid,
            'overdue' => 0, // You can add logic for overdue later
        ];
        
        // Format invoices data
        $invoices = $allOrders->map(function($order) {
            // Determine status
            $status = ($order->status === 'paid') ? 'Paid' : 'Unpaid';
            
            // Group items - domains with their hosting addons
            $groupedItems = [];
            $orderItems = $order->items;
            
            foreach ($orderItems as $item) {
                if ($item->type === 'domain') {
                    $groupedItems[] = [
                        'name' => $item->item_name,
                        'type' => 'domain',
                        'price' => $item->price,
                        'years' => $item->years ?? 1,
                        'addons' => []
                    ];
                }
            }
            
            // Add hosting as addons to domains, or as standalone if no domain
            foreach ($orderItems as $item) {
                if ($item->type === 'hosting') {
                    $added = false;
                    foreach ($groupedItems as &$groupedItem) {
                        if ($groupedItem['type'] === 'domain' && $groupedItem['years'] === ($item->years ?? 1)) {
                            $groupedItem['addons'][] = [
                                'name' => $item->item_name,
                                'price' => $item->price,
                            ];
                            $groupedItem['price'] += $item->price;
                            $added = true;
                            break;
                        }
                    }
                    
                    if (!$added) {
                        $groupedItems[] = [
                            'name' => $item->item_name,
                            'type' => 'hosting',
                            'price' => $item->price,
                            'years' => $item->years ?? 1,
                            'addons' => []
                        ];
                    }
                }
            }
            
            return [
                'id' => $order->id,
                'invoice_number' => $order->order_number,
                'customer' => $order->user->username,
                'amount' => $order->total,
                'domain_cost' => $order->domain_cost ?? 0,
                'hosting_cost' => $order->hosting_cost ?? 0,
                'domain_total' => $order->domain_total ?? 0,
                'icann_fees' => $order->icann_fees ?? 0,
                'hosting_total' => $order->hosting_total ?? 0,
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'issue_date' => $order->created_at->format('M d, Y'),
                'due_date' => $order->created_at->addDays(30)->format('M d, Y'),
                'status' => $status,
                'items' => $groupedItems,
            ];
        });
        
        return view('admin.invoices', compact('invoiceStats', 'invoices'));
    }
    
    /**
     * Download invoice as PDF
     */
    public function downloadInvoice($id)
    {
        try {
            $order = \App\Models\Order::with('user', 'items')->findOrFail($id);
            
            // Format invoice data
            $invoice = [
                'id' => $order->id,
                'invoice_number' => $order->order_number,
                'customer' => $order->user->username,
                'email' => $order->user->email,
                'amount' => $order->total,
                'domain_cost' => $order->domain_cost ?? 0,
                'hosting_cost' => $order->hosting_cost ?? 0,
                'domain_total' => $order->domain_total ?? 0,
                'icann_fees' => $order->icann_fees ?? 0,
                'hosting_total' => $order->hosting_total ?? 0,
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'issue_date' => $order->created_at->format('M d, Y'),
                'due_date' => $order->created_at->addDays(30)->format('M d, Y'),
                'status' => ($order->status === 'paid') ? 'Paid' : 'Unpaid',
                'items' => $order->items->map(function($item) {
                    return [
                        'name' => $item->item_name,
                        'type' => $item->type,
                        'price' => $item->price,
                        'years' => $item->years ?? 1,
                    ];
                }),
            ];
            
            // Generate PDF
            $pdf = \PDF::loadView('admin.invoice-pdf', compact('invoice'));
            
            // Download PDF
            return $pdf->download('invoice-' . $order->order_number . '.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download invoice: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Resend invoice to user
     */
    public function resendInvoice($id)
    {
        try {
            $order = \App\Models\Order::with('user', 'items')->findOrFail($id);
            
            // Here you would send an email with the invoice
            // For now, just return success
            
            return response()->json([
                'success' => true,
                'message' => 'Invoice resent successfully to ' . $order->user->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to resend invoice: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function support()
    {
        $ticketStats = [
            'new' => 8,
            'awaiting' => 2,
            'high_priority' => 3,
            'closed' => 2,
        ];
        
        $tickets = [
            ['id' => 'TKT- 001', 'subject' => 'Cannot access cPanel', 'customer' => 'John Smith', 'priority' => 'High', 'assigned' => 'Support Team', 'last_reply' => '2 hours ago', 'status' => 'Open'],
            ['id' => 'TKT- 002', 'subject' => 'Domain transfer issue', 'customer' => 'Sarah Wilson', 'priority' => 'Medium', 'assigned' => 'Billing Team', 'last_reply' => '1 day ago', 'status' => 'Pending'],
            ['id' => 'TKT- 003', 'subject' => 'SSL certificate help', 'customer' => 'Mike Johnson', 'priority' => 'Low', 'assigned' => 'Technical Support', 'last_reply' => '3 hours ago', 'status' => 'Open'],
            ['id' => 'TKT- 004', 'subject' => 'Billing inquiry', 'customer' => 'Emily Brown', 'priority' => 'Medium', 'assigned' => 'Billing Team', 'last_reply' => '2 days ago', 'status' => 'Closed'],
            ['id' => 'TKT- 005', 'subject' => 'Server performance issues', 'customer' => 'Alex Turner', 'priority' => 'High', 'assigned' => 'Technical Support', 'last_reply' => '30 mins ago', 'status' => 'Open'],
            ['id' => 'TKT- 006', 'subject' => 'Email not working', 'customer' => 'Lisa Chen', 'priority' => 'High', 'assigned' => 'Support Team', 'last_reply' => '5 hours ago', 'status' => 'Pending'],
        ];
        
        return view('admin.support', compact('ticketStats', 'tickets'));
    }
    
    public function settings()
    {
        // Get actual admin users from database
        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        
        // Transform admin data for display
        $adminUsers = $adminUsers->map(function ($admin) {
            // Determine if admin is currently active (logged in and not logged out)
            $isActive = false;
            
            if ($admin->last_login_at && $admin->last_logout_at) {
                // Ensure both are Carbon instances
                $lastLogin = $admin->last_login_at instanceof \Carbon\Carbon 
                    ? $admin->last_login_at 
                    : \Carbon\Carbon::parse($admin->last_login_at);
                    
                $lastLogout = $admin->last_logout_at instanceof \Carbon\Carbon 
                    ? $admin->last_logout_at 
                    : \Carbon\Carbon::parse($admin->last_logout_at);
                    
                $isActive = $lastLogin->greaterThan($lastLogout);
            } elseif ($admin->last_login_at && !$admin->last_logout_at) {
                // Logged in but never logged out - consider active
                $isActive = true;
            }
            
            $admin->is_active = $isActive;
            return $admin;
        });
        
        return view('admin.settings', compact('adminUsers'));
    }
    
    
    public function createAdminUser(Request $request)
    {
        // Check if current user is super admin
        if (!auth()->user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super administrators can create new admin users.'
            ], 403);
        }
        
        // Validate the input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);
        
        // Split name into first and last name
        $nameParts = explode(' ', $validated['username'], 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';
        
        // 1. Admin/User Record එක Database එකට Save කිරීම
        // Created admins are normal admins (is_super_admin = false)
        $user = \App\Models\User::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Hash::make() භාවිත කිරීම
            'role' => 'admin',
            'is_super_admin' => false, // Normal admin
            'email_verified_at' => null, 
        ]);
        
       
        $token = Str::random(60);

        
        DB::table('email_verification_tokens')->insert([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => Carbon::now()->addMinutes(20),
            'created_at' => Carbon::now(),
        ]);

        // 4. Custom Verification Email එක යැවීම
        $user->notify(new VerifyAdminEmail($token));

        
        return response()->json([
            'success' => true,
            'message' => "Admin user created successfully! A verification link has been sent to {$user->name}",
            'user' => [
                'id' => $user->id,
                'username' => $user->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'last_active' => $user->updated_at->diffForHumans(),
                'is_active' => false, // New admin hasn't logged in yet
            ]
        ]);
    }
    
    public function updateAdminUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Validate the input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|min:8',
        ]);
        
        // Split name into first and last name
        $nameParts = explode(' ', $validated['username'], 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';
        
        // Update user data
        $user->first_name = $firstName;
        $user->last_name = $lastName;
        $user->name = $validated['username'];
        
        // Update password if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Admin user updated successfully!',
            'user' => [
                'id' => $user->id,
                'username' => $user->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'last_active' => $user->updated_at->diffForHumans(),
            ]
        ]);
    }
    
    public function deleteAdminUser($id)
    {
        try {
            $user = \App\Models\User::findOrFail($id);
            
            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account!'
                ], 403);
            }
            
            // Delete the user
            $user->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Admin user deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete admin user: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get customer details with all orders, domains, and hosting
     */
    public function getCustomerDetails($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Get all orders with items
            $orders = \App\Models\Order::where('user_id', $id)
                ->with('items')
                ->latest()
                ->get();
            
            // Get all domains
            $domains = \App\Models\OrderItem::whereIn('order_id', $orders->pluck('id'))
                ->where('type', 'domain')
                ->get()
                ->map(function($item) {
                    return [
                        'name' => $item->item_name,
                        'years' => $item->years,
                        'price' => $item->price,
                    ];
                });
            
            // Get all hosting plans
            $hostingPlans = \App\Models\OrderItem::whereIn('order_id', $orders->pluck('id'))
                ->where('type', 'hosting')
                ->get()
                ->map(function($item) {
                    return [
                        'plan' => $item->item_name,
                        'price' => $item->price,
                    ];
                });
            
            return response()->json([
                'success' => true,
                'customer' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'phone' => $user->phone,
                    'country' => $user->country,
                    'joined' => $user->created_at->format('M d, Y'),
                    'email_verified' => $user->email_verified_at ? true : false,
                ],
                'orders' => $orders->map(function($order) {
                    return [
                        'order_number' => $order->order_number,
                        'total' => $order->total,
                        'status' => $order->status,
                        'date' => $order->created_at->format('M d, Y'),
                        'items_count' => $order->items->count(),
                    ];
                }),
                'domains' => $domains,
                'hosting_plans' => $hostingPlans,
                'total_spent' => $orders->where('status', 'paid')->sum('total'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load customer details: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete customer
     */
    public function deleteCustomer($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent deleting admin users
            if ($user->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete admin users from here!'
                ], 403);
            }
            
            // Delete the user (cascade will delete orders and items)
            $user->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Send email to a user
     */
    public function sendEmailToUser(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);
            
            $user = User::findOrFail($id);
            
            // Send email using Laravel's mail system
            \Mail::raw($validated['message'], function ($message) use ($user, $validated) {
                $message->to($user->email)
                    ->subject($validated['subject']);
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Email sent successfully to ' . $user->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Suspend a user (delete from database)
     */
    public function suspendUser($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent suspending admin users
            if ($user->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot suspend admin users!'
                ], 403);
            }
            
            // Delete user from database
            $user->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to suspend user: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get user details
     */
    public function getUserDetails($id)
    {
        try {
            $user = User::with('orders.items')->findOrFail($id);
            
            // Get all orders
            $orders = $user->orders->map(function($order) {
                return [
                    'order_number' => $order->order_number,
                    'total' => $order->total,
                    'status' => $order->status,
                    'date' => $order->created_at->format('M d, Y'),
                    'items_count' => $order->items->count(),
                ];
            });
            
            // Get all domains
            $domains = \App\Models\OrderItem::whereIn('order_id', $user->orders->pluck('id'))
                ->where('type', 'domain')
                ->get()
                ->map(function($item) {
                    return [
                        'name' => $item->item_name,
                        'years' => $item->years,
                        'price' => $item->price,
                    ];
                });
            
            // Get all hosting plans
            $hostingPlans = \App\Models\OrderItem::whereIn('order_id', $user->orders->pluck('id'))
                ->where('type', 'hosting')
                ->get()
                ->map(function($item) {
                    return [
                        'plan' => $item->item_name,
                        'price' => $item->price,
                    ];
                });
            
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'phone_number' => $user->phone_number,
                    'country' => $user->country,
                    'city' => $user->city,
                    'state' => $user->state,
                    'postcode' => $user->postcode,
                    'street_address' => $user->street_address,
                    'street_address_2' => $user->street_address_2,
                    'joined' => $user->created_at->format('M d, Y'),
                    'last_login' => $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never',
                    'status' => $user->isActive() ? 'Active' : 'Inactive',
                    'user_type' => $user->isPaidUser() ? 'Paid' : 'Free',
                    'email_verified' => $user->email_verified_at ? true : false,
                ],
                'orders' => $orders,
                'domains' => $domains,
                'hosting_plans' => $hostingPlans,
                'total_spent' => $user->orders->where('status', 'paid')->sum('total'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load user details: ' . $e->getMessage()
            ], 500);
        }
    }
}