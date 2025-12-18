<?php

use Illuminate\Support\Facades\DB;

// Update admin@wizname.com to super admin
$updated = DB::table('users')
    ->where('email', 'admin@wizname.com')
    ->update(['is_super_admin' => 1]);

if ($updated) {
    echo "✓ Super admin updated successfully!\n";
    
    // Show result
    $user = DB::table('users')
        ->where('email', 'admin@wizname.com')
        ->first(['email', 'role', 'is_super_admin']);
    
    echo "Email: {$user->email}\n";
    echo "Role: {$user->role}\n";
    echo "Is Super Admin: " . ($user->is_super_admin ? 'Yes' : 'No') . "\n";
} else {
    echo "✗ No user found with email admin@wizname.com\n";
}
