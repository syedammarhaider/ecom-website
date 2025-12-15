<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== CREATING TEST USER ===\n\n";

try {
    // Create or update test user
    $user = User::updateOrCreate(
        ['email' => 'user@gmail.com'],
        [
            'name' => 'Test User',
            'password' => Hash::make('password123'),
            'phone' => '1234567890',
            'is_login' => false
        ]
    );
    
    echo "✅ Test user created/updated:\n";
    echo "ID: {$user->id}\n";
    echo "Email: {$user->email}\n";
    echo "Name: {$user->name}\n";
    echo "Phone: {$user->phone}\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
