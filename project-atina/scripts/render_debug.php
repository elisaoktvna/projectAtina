<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\HarvestMonitor;

$harvest = HarvestMonitor::latest()->first();
$controller = new App\Http\Controllers\Inspektur\MonitoringPanen\HarvestMonitorController();
$ref = new ReflectionMethod($controller, 'prepareMonitoringPdfData');
$ref->setAccessible(true);
$pdfData = $ref->invoke($controller, $harvest);

// Output keys for quick check
echo "pdfData keys: " . implode(', ', array_keys($pdfData)) . PHP_EOL;
echo "data keys: " . implode(', ', array_keys($pdfData['data'])) . PHP_EOL;

$html = view('inspektur.monitoring-panen.pdf.monitoring_report_v2', $pdfData)->render();
$path = storage_path('app/public/debug_monitoring_report_v2.html');
file_put_contents($path, $html);
echo "Saved: " . $path . PHP_EOL;
