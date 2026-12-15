<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Queue;
use Carbon\Carbon;

try {
    echo "Creating test queue data..." . PHP_EOL;

    // Create today's queue data
    $today = Carbon::now();

    // Create some active queues for today
    $queueA1 = Queue::create([
        'jenis_pengujian_id' => 1,
        'type' => 'A',
        'queue_number' => 'A001',
        'is_active' => true,
        'created_at' => $today
    ]);
    echo "Created: " . $queueA1->queue_number . " (active)" . PHP_EOL;

    $queueA2 = Queue::create([
        'jenis_pengujian_id' => 1,
        'type' => 'A',
        'queue_number' => 'A002',
        'is_active' => true,
        'created_at' => $today->copy()->addMinutes(5)
    ]);
    echo "Created: " . $queueA2->queue_number . " (active)" . PHP_EOL;

    $queueB1 = Queue::create([
        'jenis_pengujian_id' => 4,
        'type' => 'B',
        'queue_number' => 'B001',
        'is_active' => true,
        'created_at' => $today->copy()->addMinutes(2)
    ]);
    echo "Created: " . $queueB1->queue_number . " (active)" . PHP_EOL;

    echo "Test data created successfully!" . PHP_EOL;
    echo "Visit http://localhost:8000/antrian to see the display" . PHP_EOL;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo "Stack trace: " . $e->getTraceAsString() . PHP_EOL;
}