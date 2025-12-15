<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Password;
use App\Models\User;

echo "Testing forgot password form functionality...\n";

try {
    // Simulate forgot password form submission
    $email = 'user@gmail.com';
    echo "Testing email: $email\n";
    
    // This is exactly what the PasswordResetLinkController does
    $status = Password::sendResetLink(['email' => $email]);
    
    if ($status == Password::RESET_LINK_SENT) {
        echo "✅ Password reset link sent successfully!\n";
        echo "Status: " . trans($status) . "\n";
    } else {
        echo "❌ Failed to send reset link\n";
        echo "Status: " . trans($status) . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
