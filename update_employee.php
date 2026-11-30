<?php

require_once "db.php";
require_once "functions.php";

csrfToken();

$errors = [];

// Validate the employee ID from the URL.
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

// Retrieve only the employee selected for editing.
$stmt = $conn->prepare(
    "SELECT emp_id, emp_name, job_name, hire_date,
            salary, department_id, department_name,
            department_location
     FROM employees
     WHERE emp_id = ?"
);

$stmt->bind_param("i", $empId);

$stmt->execute();

$employee = $stmt->get_result()->fetch_assoc();

$stmt->close();

// Handle an ID that does not exist.
if (!$employee) {
    $conn->close();

    http_response_code(404);

    renderHeader("Employee Not Found");

    echo "<p class='error-message'>Employee not found.</p>";

    renderFooter();
    exit;
}

// Save the updated information when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $employee = getEmployeeInput();

    $errors = validateEmployee($employee);

    if (!verifyCsrfToken()) {
        $errors[] = "Invalid form request. Please try again.";
    }

    if (empty($errors)) {

        try {

            // The WHERE clause ensures only one employee is targeted.
            $sql = "UPDATE employees
                    SET emp_name = ?,
                        job_name = ?,
                        hire_date = ?,
                        salary = ?,
                        department_id = ?,
                        department_name = ?,
                        department_location = ?
                    WHERE emp_id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssdissi",
                $employee["emp_name"],
                $employee["job_name"],
                $employee["hire_date"],
                $employee["salary"],
                $employee["department_id"],
                $employee["department_name"],
                $employee["department_location"],
                $empId
            );

            $stmt->execute();

            $stmt->close();
            $conn->close();

            header("Location: read_employees.php?status=updated");
            exit;

        } catch (mysqli_sql_exception $error) {

            error_log($error->getMessage());

            $errors[] = "Unable to update the employee.";
        }
    }
}

$conn->close();

renderHeader("Update Employee");

?>

<section class="page-heading">

    <h2>Update Employee</h2>

    <p>
        Editing employee ID: <?= escape($empId) ?>
    </p>

</section>

<section class="panel">

    <?php renderErrors($errors); ?>

    <?php renderEmployeeForm($employee, "Update Employee"); ?>

</section>

<?php renderFooter(); ?>