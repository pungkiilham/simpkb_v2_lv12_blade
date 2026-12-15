<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->boot();

use App\Models\Queue;

echo "Queue Status:\n";
echo "=============\n";

$queues = Queue::all();

foreach ($queues as $q) {
    echo $q->queue_number . ' - ' . $q->service_type . ' - ' . ($q->is_active ? 'Active' : 'Inactive') . "\n";
}

echo "\nCurrent Active Queues:\n";
echo "=====================\n";

$currentQueues = Queue::where('is_active', true)
    ->whereDate('created_at', today())
    ->orderBy('created_at', 'desc')
    ->get()
    ->groupBy('service_type');

foreach (['A', 'B'] as $serviceType) {
    $queue = $currentQueues->get($serviceType)?->first();
    echo "Service " . $serviceType . ": " . ($queue ? $queue->queue_number : 'No queue') . "\n";
}