<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $store = Illuminate\Support\Facades\Cache::getFacadeRoot();
    $driver = Illuminate\Support\Facades\Cache::getDefaultDriver();
    echo "Default cache driver: {$driver}\n";
    echo "Flushing cache...\n";
    Illuminate\Support\Facades\Cache::flush();
    echo "Flush OK\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
