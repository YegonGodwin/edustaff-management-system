<?php
echo "Apache and PHP are working!<br>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Public folder exists: " . (is_dir(__DIR__ . '/public') ? 'Yes' : 'No') . "<br>";
echo "Index.php exists: " . (file_exists(__DIR__ . '/public/index.php') ? 'Yes' : 'No') . "<br>";
phpinfo();
