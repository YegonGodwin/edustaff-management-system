<?php
echo "<h1>Debug Info</h1>";
echo "<strong>Server Info:</strong><br>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'not set') . "<br>";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'not set') . "<br>";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'not set') . "<br>";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'not set') . "<br>";
echo "<br><strong>Path Info:</strong><br>";
echo "__DIR__: " . __DIR__ . "<br>";
echo "dirname(__DIR__): " . dirname(__DIR__) . "<br>";
echo "<br><strong>File Checks:</strong><br>";
echo "vendor/autoload.php exists: " . (file_exists(dirname(__DIR__) . '/vendor/autoload.php') ? 'Yes' : 'No') . "<br>";
echo "routes/web.php exists: " . (file_exists(dirname(__DIR__) . '/routes/web.php') ? 'Yes' : 'No') . "<br>";
