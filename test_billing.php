<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\Billing;

$user = User::firstOrCreate(['phone' => '1234567890'], ['is_login' => true]);
$billing = Billing::create([
    'user_id' => $user->id,
    'full_name' => 'Test User',
    'email' => 'test@example.com',
    'pincode' => '12345',
    'landmark' => 'Test Landmark',
    'city' => 'Test City',
    'state' => 'Test State',
    'address' => 'Test Address'
]);

echo 'User ID: ' . $user->id . ', Billing ID: ' . $billing->id;
