<?php

require_once "db.php";
require_once "functions.php";

csrfToken();

$errors = [];

// Make sure the selected employee ID is valid.
$empId = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

if (!$empId) {

    $conn->close();

    http_response_code(400);

    renderHeader("Invalid Employee");

    echo "<p class='error-message'>Invalid employee ID.</p>";

    renderFooter();
    exit;
}

// Retrieve the selected employee for confirmation.
$stmt = $conn->prepare(
    "SELECT emp_id, emp_name, job_name, salary
     FROM employees
     WHERE emp_id = ?"
);

$stmt->bind_param("i", $empId);

$stmt->execute();

$employee = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$employee) {

    $conn->close();

    http_response_code(404);

    renderHeader("Employee Not Found");

    echo "<p class='error-message'>Employee not found.</p>";

    renderFooter();
    exit;
}

// Delete only after the user submits the confirmation form.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCsrfToken()) {

        $errors[] = "Invalid form request. Please try again.";

    } else {

        try {

            // Always include WHERE to avoid deleting every employee.
            $stmt = $conn->prepare(
                "DELETE FROM employees WHERE emp_id = ?"
            );

            $stmt->bind_param("i", $empId);

            $stmt->execute();

            $deletedRows = $stmt->affected_rows;

            $stmt->close();

            if ($deletedRows === 1) {

                $conn->close();

                header("Location: read_employees.php?status=deleted");
                exit;
            }

            $errors[] = "The employee no longer exists.";

        } catch (mysqli_sql_exception $error) {

            error_log($error->getMessage());

            $errors[] = "Unable to delete the employee.";
        }
    }
}

$conn->close();

renderHeader("Delete Employee");

?>

<section class="page-heading">

    <h2>Delete Employee</h2>

    <p>Confirm the selected employee before deleting.</p>

</section>

<section class="panel">

    <?php renderErrors($errors); ?>

    <div class="warning-message">

        <strong>Warning:</strong>

        This action permanently removes the employee record.

    </div>

    <dl class="employee-details">

        <dt>Employee ID</dt>
        <dd><?= escape($employee["emp_id"]) ?></dd>

        <dt>Employee Name</dt>
        <dd><?= escape($employee["emp_name"]) ?></dd>

        <dt>Job Title</dt>
        <dd><?= escape($employee["job_name"]) ?></dd>

        <dt>Salary</dt>
        <dd>
            $<?= number_format((float) $employee["salary"], 2) ?>
        </dd>

    </dl>

    <form method="POST" class="form-actions">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(csrfToken()) ?>">

        <button type="submit" class="button button-danger">
            Confirm Delete
        </button>

        <a href="read_employees.php"
           class="button button-secondary">
            Cancel
        </a>

    </form>

</section>

<?php renderFooter(); ?>