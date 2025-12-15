<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUG MAIL CONFIGURATION ===\n\n";

echo "APP_ENV: " . env('APP_ENV') . "\n";
echo "MAIL_MAILER: " . env('MAIL_MAILER', 'NOT_SET') . "\n";
echo "MAIL_HOST: " . env('MAIL_HOST', 'NOT_SET') . "\n";
echo "MAIL_PORT: " . env('MAIL_PORT', 'NOT_SET') . "\n";
echo "MAIL_USERNAME: " . (env('MAIL_USERNAME') ? 'SET' : 'NOT_SET') . "\n";
echo "MAIL_PASSWORD: " . (env('MAIL_PASSWORD') ? 'SET' : 'NOT_SET') . "\n";
echo "MAIL_FROM_ADDRESS: " . env('MAIL_FROM_ADDRESS', 'NOT_SET') . "\n";
echo "MAIL_FROM_NAME: " . env('MAIL_FROM_NAME', 'NOT_SET') . "\n";

echo "\n=== CONFIG VALUES ===\n";
echo "config('mail.default'): " . config('mail.default') . "\n";
echo "config('mail.mailers.smtp.host'): " . config('mail.mailers.smtp.host') . "\n";
echo "config('mail.from.address'): " . config('mail.from.address') . "\n";

echo "\n=== TESTING PASSWORD RESET ===\n";
use Illuminate\Support\Facades\Password;
use App\Models\User;

try {
    $email = 'user@gmail.com';
    echo "Testing email: $email\n";
    
    $status = Password::sendResetLink(['email' => $email]);
    
    echo "Status result: " . $status . "\n";
    echo "Status message: " . trans($status) . "\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
