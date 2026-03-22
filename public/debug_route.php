<?php
echo "Before fix:\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'unset') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'unset') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'unset') . "\n";

// Apply the same fix as index.php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
if (str_contains($scriptName, '/public/index.php')) {
    $_SERVER['SCRIPT_NAME'] = str_replace('/public/index.php', '/index.php', $scriptName);
}

echo "\nAfter fix:\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'unset') . "\n";

// Simulate what Laminas does
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = dirname($scriptName);
echo "\nLaminas would compute:\n";
echo "basePath: " . $basePath . "\n";
$path = substr($requestUri, strlen($basePath));
echo "route path: " . $path . "\n";
