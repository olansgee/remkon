<?php
// cashier/stock_updates.php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *');

// Check if Redis is available
if (!class_exists('Redis')) {
    die("data: {\"error\":\"Redis not installed\"}\n\n");
}

try {
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6379);
    
    // Subscribe to stock updates channel
    $redis->subscribe(['stock-updates'], function($redis, $channel, $message) {
        echo "data: $message\n\n";
        ob_flush();
        flush();
    });
} catch (Exception $e) {
    echo "data: {\"error\":\"".addslashes($e->getMessage())."\"}\n\n";
    ob_flush();
    flush();
}