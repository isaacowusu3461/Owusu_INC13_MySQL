<?php

// Load the database credentials from a private file.
$config = require "/home/iowusu2/.inc13/db_config.php";

// Report database errors so they can be handled properly.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Connect PHP to the MySQL database.
    $conn = new mysqli(
        $config["host"],
        $config["username"],
        $config["password"],
        $config["database"]
    );

    // Check if the connection was successful.
    if ($conn->connect_error) {
        throw new RuntimeException("Database connection failed.");
    }

    // Use UTF-8 to support different characters in employee names.
    $conn->set_charset("utf8mb4");

} catch (Exception $error) {
    // Log the actual error without exposing private database details.
    error_log($error->getMessage());

    http_response_code(500);

    exit("Database connection failed. Please check the configuration.");
}