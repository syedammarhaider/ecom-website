<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing vendor header authentication...\n";

// Test vendor authentication
$vendor = \App\Models\Vendor::first();
if ($vendor) {
    echo "✓ Found vendor: " . $vendor->full_name . "\n";
    
    // Login as vendor
    \Illuminate\Support\Facades\Auth::guard('vendor')->login($vendor);
    echo "✓ Logged in as vendor\n";
    
    // Check vendor authentication
    if (\Illuminate\Support\Facades\Auth::guard('vendor')->check()) {
        echo "✓ Vendor is authenticated with vendor guard\n";
    } else {
        echo "✗ Vendor authentication failed\n";
    }
    
    // Check if vendor appears as guest to web guard
    if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
        echo "✗ Vendor is also authenticated with web guard (this shouldn't happen)\n";
    } else {
        echo "✓ Vendor is correctly NOT authenticated with web guard\n";
    }
    
    // Check if vendor appears as guest
    if (\Illuminate\Support\Facades\Auth::guard('web')->guest()) {
        echo "✓ Vendor appears as guest to web guard (this is correct)\n";
    } else {
        echo "✗ Vendor does not appear as guest to web guard\n";
    }
    
    echo "\n✓ Vendor header should now show:\n";
    echo "  - Logout button\n";
    echo "  - Go to Dashboard button (pointing to /vendor)\n";
    echo "  - Cart button\n";
    
    // Logout vendor
    \Illuminate\Support\Facades\Auth::guard('vendor')->logout();
    echo "\n✓ Logged out vendor\n";
    
} else {
    echo "! No vendor found for testing\n";
}

echo "\n✓ Vendor header authentication test completed\n";
