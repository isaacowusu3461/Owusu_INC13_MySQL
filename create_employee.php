<?php

require_once "db.php";
require_once "functions.php";

// Start the session before displaying any HTML.
csrfToken();

$errors = [];

// Keep the form empty when the page is first opened.
$employee = [
    "emp_name" => "",
    "job_name" => "",
    "hire_date" => "",
    "salary" => "",
    "department_id" => "",
    "department_name" => "",
    "department_location" => ""
];

// Only insert data when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $employee = getEmployeeInput();

    // Validate the submitted employee information.
    $errors = validateEmployee($employee);

    if (!verifyCsrfToken()) {
        $errors[] = "Invalid form request. Please try again.";
    }

    if (empty($errors)) {

        try {

            // Use placeholders instead of putting input directly into SQL.
            $sql = "INSERT INTO employees (
                        emp_name,
                        job_name,
                        hire_date,
                        salary,
                        department_id,
                        department_name,
                        department_location
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssdiss",
                $employee["emp_name"],
                $employee["job_name"],
                $employee["hire_date"],
                $employee["salary"],
                $employee["department_id"],
                $employee["department_name"],
                $employee["department_location"]
            );

            $stmt->execute();

            $stmt->close();
            $conn->close();

            // Redirect to prevent duplicate inserts on refresh.
            header("Location: read_employees.php?status=created");
            exit;

        } catch (mysqli_sql_exception $error) {

            error_log($error->getMessage());

            $errors[] = "Unable to create the employee. Please try again.";
        }
    }
}

$conn->close();

renderHeader("Add Employee");

?>

<section class="page-heading">
    <h2>Add New Employee</h2>

    <p>
        Enter the employee and department information below.
        All fields are required.
    </p>
</section>

<section class="panel">

    <?php renderErrors($errors); ?>

    <?php renderEmployeeForm($employee, "Save Employee"); ?>

</section>

<?php renderFooter(); ?>