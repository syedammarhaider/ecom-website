<?php

$logFile = __DIR__ . '/storage/logs/laravel.log';

if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
    $lines = explode("\n", $content);
    
    // Get last 30 lines
    $lastLines = array_slice($lines, -30);
    
    echo "=== LAST 30 LINES OF LARAVEL.LOG ===\n\n";
    foreach ($lastLines as $line) {
        echo $line . "\n";
    }
} else {
    echo "Log file does not exist\n";
}
