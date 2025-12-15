<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "=== USERS TABLE ANALYSIS ===\n\n";

try {
    // Check if users table exists
    if (!Schema::hasTable('users')) {
        echo "❌ Users table does not exist!\n";
        exit(1);
    }
    
    echo "✅ Users table exists\n";
    
    // Get all columns
    $columns = Schema::getColumnListing('users');
    echo "Columns: " . implode(', ', $columns) . "\n\n";
    
    // Check for email column
    $hasEmail = Schema::hasColumn('users', 'email');
    echo "Email column exists: " . ($hasEmail ? 'YES' : 'NO') . "\n";
    
    // Check for name column  
    $hasName = Schema::hasColumn('users', 'name');
    echo "Name column exists: " . ($hasName ? 'YES' : 'NO') . "\n";
    
    // Check for password column
    $hasPassword = Schema::hasColumn('users', 'password');
    echo "Password column exists: " . ($hasPassword ? 'YES' : 'NO') . "\n";
    
    // Show sample data
    $users = DB::table('users')->limit(3)->get();
    echo "\nSample data:\n";
    foreach ($users as $user) {
        echo "User: " . json_encode($user) . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
