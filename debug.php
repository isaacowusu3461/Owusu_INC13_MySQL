<?php

// Check whether PHP can access the database configuration.
$configPath = "/home/iowusu2/.inc13/db_config.php";

header("Content-Type: text/plain");

echo "PHP version: " . PHP_VERSION . "\n";

if (function_exists("posix_geteuid")) {
    echo "PHP process user ID: " . posix_geteuid() . "\n";
}

echo "File owner ID: " . getmyuid() . "\n";

echo "Configuration exists: ";
echo file_exists($configPath) ? "Yes\n" : "No\n";

echo "Configuration readable: ";
echo is_readable($configPath) ? "Yes\n" : "No\n";

echo "Open basedir: ";
echo ini_get("open_basedir") ?: "Not restricted";