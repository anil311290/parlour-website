<?php
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'unset') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'unset') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'unset') . "\n";
echo "SCRIPT_FILENAME: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'unset') . "\n";
echo "REDIRECT_URL: " . ($_SERVER['REDIRECT_URL'] ?? 'unset') . "\n";
