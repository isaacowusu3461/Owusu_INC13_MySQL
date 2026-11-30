<?php

// Use the reusable database connection file.
require_once "db.php";

// Get the server information after connecting successfully.
$serverInfo = $conn->server_info;

// Close the connection because the test is complete.
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MySQL Connection Test</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main class="connection-container">

        <section class="connection-card">

            <h1>MySQL Connection Test</h1>

            <p>INC 13 - MySQL</p>

            <div class="success-message">
                Connection successful
            </div>

            <p>
                MySQL Server:
                <?php echo htmlspecialchars(
                    $serverInfo,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>
            </p>

            <p>
                PHP successfully connected to the MySQL database.
            </p>

            <hr>

            <p>Isaac Owusu</p>

            <p>CSC 6370 - Web Programming</p>

        </section>

    </main>

</body>

</html>