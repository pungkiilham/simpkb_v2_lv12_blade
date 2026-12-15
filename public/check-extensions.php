<?php
/**
 * Check required PHP extensions for SIM-PKB
 * Access: http://your-domain.com/check-extensions.php
 */

$required = [
    'gd' => 'Image processing (compress foto)',
    'pdo' => 'Database connection',
    'mbstring' => 'String handling',
    'openssl' => 'Encryption',
    'fileinfo' => 'File type detection',
    'curl' => 'HTTP requests',
    'zip' => 'Compression',
];

echo "<!DOCTYPE html>
<html>
<head>
    <title>PHP Extension Check - SIM-PKB</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .ok { color: green; }
        .missing { color: red; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h1>PHP Extension Check</h1>
    <p>PHP Version: <strong>" . phpversion() . "</strong></p>
    
    <table>
        <tr>
            <th>Extension</th>
            <th>Status</th>
            <th>Purpose</th>
        </tr>";

foreach ($required as $ext => $purpose) {
    $loaded = extension_loaded($ext);
    $status = $loaded ? '<span class="ok">✓ Installed</span>' : '<span class="missing">✗ MISSING</span>';
    echo "<tr>
        <td>{$ext}</td>
        <td>{$status}</td>
        <td>{$purpose}</td>
    </tr>";
}

echo "    </table>
    
    <h2>GD Extension Functions</h2>";

if (extension_loaded('gd')) {
    echo "<p class='ok'>GD is installed!</p>";
    echo "<ul>";
    $gdFunctions = ['imagecreatefromjpeg', 'imagecreatefrompng', 'imagecreatefromgif', 'imagejpeg', 'imagedestroy'];
    foreach ($gdFunctions as $func) {
        $exists = function_exists($func);
        $status = $exists ? '✓' : '✗';
        echo "<li>{$status} {$func}()</li>";
    }
    echo "</ul>";
    
    echo "<h3>GD Info:</h3><pre>";
    print_r(gd_info());
    echo "</pre>";
} else {
    echo "<p class='missing'>GD Extension is NOT installed!</p>";
    echo "<p><strong>Fix for Ubuntu/Debian:</strong></p>";
    echo "<pre>sudo apt-get install php" . PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION . "-gd\nsudo systemctl restart php-fpm</pre>";
}

echo "</body></html>";
