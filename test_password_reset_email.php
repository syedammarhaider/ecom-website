<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Str;

// Test password reset email
echo "Testing password reset email...\n";

try {
    $user = User::first();
    
    if (!$user) {
        echo "No users found in database. Please create a user first.\n";
        exit(1);
    }
    
    echo "Found user: {$user->email}\n";
    
    // Generate password reset token
    $token = Str::random(60);
    echo "Generated token: {$token}\n";
    
    // Send password reset notification
    $user->sendPasswordResetNotification($token);
    
    echo "✅ Password reset email sent successfully!\n";
    echo "Check your mailtrap inbox or laravel.log file\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
