<?php

require_once "db.php";
require_once "functions.php";

// Get the search value from the URL.
$search = $_GET["search"] ?? "";

$search = is_string($search) ? trim($search) : "";

// Search by employee name, job title, or department.
$searchValue = "%" . $search . "%";

$sql = "SELECT
            emp_id,
            emp_name,
            job_name,
            hire_date,
            salary,
            department_id,
            department_name,
            department_location
        FROM employees
        WHERE emp_name LIKE ?
           OR job_name LIKE ?
           OR department_name LIKE ?
        ORDER BY emp_id DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $searchValue,
    $searchValue,
    $searchValue
);

$stmt->execute();

$result = $stmt->get_result();

// Store the results before closing the database connection.
$employees = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();

// Only display messages from this approved list.
$messages = [
    "created" => "Employee added successfully.",
    "updated" => "Employee updated successfully.",
    "deleted" => "Employee deleted successfully."
];

$status = $_GET["status"] ?? "";

$message = is_string($status)
    ? ($messages[$status] ?? "")
    : "";

renderHeader("View Employees");

?>

<section class="page-heading">

    <h2>Employee Records</h2>

    <p>View and manage employee information.</p>

</section>

<?php if ($message !== ""): ?>

    <div class="success-message" role="status">
        <?= escape($message) ?>
    </div>

<?php endif; ?>

<section class="panel">

    <div class="table-toolbar">

        <form method="GET" class="search-form">

            <label for="search">Search employees</label>

            <div class="search-controls">

                <input
                    type="search"
                    id="search"
                    name="search"
                    placeholder="Name, job, or department"
                    value="<?= escape($search) ?>"
                >

                <button type="submit" class="button">
                    Search
                </button>

                <a href="read_employees.php"
                   class="button button-secondary">
                    Clear
                </a>

            </div>

        </form>

        <a href="create_employee.php" class="button">
            Add Employee
        </a>

    </div>

    <p class="record-count">
        Records found: <?= count($employees) ?>
    </p>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Employee Name</th>
                    <th scope="col">Job Title</th>
                    <th scope="col">Hire Date</th>
                    <th scope="col">Salary</th>
                    <th scope="col">Department ID</th>
                    <th scope="col">Department</th>
                    <th scope="col">Location</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($employees)): ?>

                    <tr>
                        <td colspan="9" class="empty-state">
                            No employee records found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($employees as $employee): ?>

                        <tr>

                            <td>
                                <?= escape($employee["emp_id"]) ?>
                            </td>

                            <td>
                                <?= escape($employee["emp_name"]) ?>
                            </td>

                            <td>
                                <?= escape($employee["job_name"]) ?>
                            </td>

                            <td>
                                <?= escape($employee["hire_date"]) ?>
                            </td>

                            <td>
                                $<?= number_format(
                                    (float) $employee["salary"],
                                    2
                                ) ?>
                            </td>

                            <td>
                                <?= escape($employee["department_id"]) ?>
                            </td>

                            <td>
                                <?= escape($employee["department_name"]) ?>
                            </td>

                            <td>
                                <?= escape($employee["department_location"]) ?>
                            </td>

                            <td class="action-links">

                                <a class="button button-small"
                                   href="update_employee.php?id=<?= (int) $employee["emp_id"] ?>">
                                    Edit
                                </a>

                                <a class="button button-danger button-small"
                                   href="delete_employee.php?id=<?= (int) $employee["emp_id"] ?>">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php renderFooter(); ?>