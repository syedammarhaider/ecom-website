<?php

$logFile = __DIR__ . '/storage/logs/laravel.log';

if (file_exists($logFile)) {
    echo "Log file exists\n";
    echo "Size: " . filesize($logFile) . " bytes\n";
    echo "Last modified: " . date('Y-m-d H:i:s', filemtime($logFile)) . "\n\n";
    
    $content = file_get_contents($logFile);
    if (empty($content)) {
        echo "Log file is empty\n";
    } else {
        echo "Last 10 lines of log:\n";
        $lines = explode("\n", $content);
        $lastLines = array_slice($lines, -10);
        echo implode("\n", $lastLines);
    }
} else {
    echo "Log file does not exist\n";
}
