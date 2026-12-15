<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->boot();

use App\Models\Queue;

// Delete all queue data to test empty state
Queue::truncate();

echo "All queues deleted for testing empty state display\n";