<?php

// Escape values before displaying them on a web page.
function escape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Create a token to protect forms from unwanted requests.
function csrfToken()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Check that a submitted form contains the correct token.
function verifyCsrfToken()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $token = $_POST["csrf_token"] ?? "";

    return is_string($token)
        && isset($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $token);
}

// Validate employee information before saving it.
function validateEmployee($data)
{
    $errors = [];

    $requiredFields = [
        "emp_name" => "Employee name",
        "job_name" => "Job title",
        "hire_date" => "Hire date",
        "salary" => "Salary",
        "department_id" => "Department ID",
        "department_name" => "Department name",
        "department_location" => "Department location"
    ];

    foreach ($requiredFields as $field => $label) {
        if (trim($data[$field] ?? "") === "") {
            $errors[] = $label . " is required.";
        }
    }

    // These fields must fit inside the database columns.
    $textFields = [
        "emp_name",
        "job_name",
        "department_name",
        "department_location"
    ];

    foreach ($textFields as $field) {
        if (strlen($data[$field] ?? "") > 100) {
            $errors[] = $requiredFields[$field]
                . " cannot exceed 100 bytes.";
        }
    }

    // Salary must fit inside DECIMAL(10,2).
    $salary = $data["salary"] ?? "";

    if (
        !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $salary)
        || (float) $salary <= 0
    ) {
        $errors[] = "Enter a valid positive salary.";
    }

    // Department IDs must be positive integers.
    if (
        filter_var(
            $data["department_id"] ?? "",
            FILTER_VALIDATE_INT,
            [
                "options" => [
                    "min_range" => 1,
                    "max_range" => 2147483647
                ]
            ]
        ) === false
    ) {
        $errors[] = "Department ID must be a positive integer.";
    }

    // Make sure the hire date is a real calendar date.
    $hireDate = $data["hire_date"] ?? "";

    $date = DateTime::createFromFormat("!Y-m-d", $hireDate);

    if (!$date || $date->format("Y-m-d") !== $hireDate) {
        $errors[] = "Enter a valid hire date.";
    }

    return $errors;
}

// Collect employee information from a submitted form.
function getEmployeeInput()
{
    $fields = [
        "emp_name",
        "job_name",
        "hire_date",
        "salary",
        "department_id",
        "department_name",
        "department_location"
    ];

    $employee = [];

    foreach ($fields as $field) {
        $value = $_POST[$field] ?? "";

        $employee[$field] = is_string($value)
            ? trim($value)
            : "";
    }

    return $employee;
}

// Display the same header and navigation on every page.
function renderHeader($title)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">

        <meta name="viewport"
              content="width=device-width, initial-scale=1.0">

        <title><?= escape($title) ?> | Employee Management</title>

        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>

        <header class="site-header">
            <div class="container">
                <h1>Employee Management System</h1>
                <p>INC 13 - MySQL | CSC 6370</p>
            </div>
        </header>

        <nav class="navigation">
            <div class="container nav-links">
                <a href="index.php">Home</a>
                <a href="create_employee.php">Add Employee</a>
                <a href="read_employees.php">View Employees</a>
                <a href="sql_lab.php">SQL Lab</a>
                <a href="test_conn.php">Connection Test</a>
            </div>
        </nav>

        <main class="container main-content">

    <?php
}

// Display the same footer on every page.
function renderFooter()
{
    ?>
        </main>

        <footer class="site-footer">
            <p>Isaac Owusu | CSC 6370 - Web Programming</p>
            <p>INC 13 - MySQL</p>
        </footer>

    </body>
    </html>
    <?php
}

// Display validation errors in one place.
function renderErrors($errors)
{
    if (empty($errors)) {
        return;
    }

    ?>
    <div class="error-message" role="alert">
        <strong>Please correct the following:</strong>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

// Reuse the employee form for both create and update pages.
function renderEmployeeForm($employee, $buttonText)
{
    $fields = [
        "emp_name" => ["Employee Name", "text"],
        "job_name" => ["Job Title", "text"],
        "hire_date" => ["Hire Date", "date"],
        "salary" => ["Salary ($)", "number"],
        "department_id" => ["Department ID", "number"],
        "department_name" => ["Department Name", "text"],
        "department_location" => ["Department Location", "text"]
    ];

    ?>
    <form method="POST" class="employee-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(csrfToken()) ?>">

        <div class="form-grid">

            <?php foreach ($fields as $name => $field): ?>

                <div class="form-group">

                    <label for="<?= escape($name) ?>">
                        <?= escape($field[0]) ?>
                    </label>

                    <input
                        type="<?= escape($field[1]) ?>"
                        id="<?= escape($name) ?>"
                        name="<?= escape($name) ?>"
                        value="<?= escape($employee[$name] ?? "") ?>"

                        <?php if ($name === "salary"): ?>
                            min="0.01"
                            max="99999999.99"
                            step="0.01"
                        <?php elseif ($name === "department_id"): ?>
                            min="1"
                            max="2147483647"
                            step="1"
                        <?php elseif ($field[1] === "text"): ?>
                            maxlength="100"
                        <?php endif; ?>

                        required
                    >

                </div>

            <?php endforeach; ?>

        </div>

        <div class="form-actions">
            <button type="submit" class="button">
                <?= escape($buttonText) ?>
            </button>

            <a href="read_employees.php"
               class="button button-secondary">
                Cancel
            </a>
        </div>

    </form>
    <?php
}