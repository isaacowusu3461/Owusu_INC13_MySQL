<?php

require_once "db.php";
require_once "functions.php";

// Get summary information for the dashboard.
$result = $conn->query(
    "SELECT
        COUNT(*) AS total_employees,
        COUNT(DISTINCT department_id) AS total_departments,
        COALESCE(AVG(salary), 0) AS average_salary,
        COALESCE(MAX(salary), 0) AS highest_salary
     FROM employees"
);

$stats = $result->fetch_assoc();

$conn->close();

renderHeader("Home");

?>

<section class="page-heading">

    <h2>Employee Dashboard</h2>

    <p>
        Manage employee records using PHP and MySQL.
    </p>

</section>

<section class="stats-grid">

    <article class="stat-card">

        <h3>Total Employees</h3>

        <p><?= escape($stats["total_employees"]) ?></p>

    </article>

    <article class="stat-card">

        <h3>Departments</h3>

        <p><?= escape($stats["total_departments"]) ?></p>

    </article>

    <article class="stat-card">

        <h3>Average Salary</h3>

        <p>
            $<?= number_format((float) $stats["average_salary"], 2) ?>
        </p>

    </article>

    <article class="stat-card">

        <h3>Highest Salary</h3>

        <p>
            $<?= number_format((float) $stats["highest_salary"], 2) ?>
        </p>

    </article>

</section>

<section class="feature-grid">

    <article class="panel">

        <h3>Create Employee</h3>

        <p>Add a new employee and department information.</p>

        <a href="create_employee.php" class="button">
            Add Employee
        </a>

    </article>

    <article class="panel">

        <h3>View Employees</h3>

        <p>Search, update, and delete existing employee records.</p>

        <a href="read_employees.php" class="button">
            View Records
        </a>

    </article>

    <article class="panel">

        <h3>SQL Practice Lab</h3>

        <p>Explore filtering, sorting, and aggregate queries.</p>

        <a href="sql_lab.php" class="button">
            Open SQL Lab
        </a>

    </article>

    <article class="panel">

        <h3>Database Connection</h3>

        <p>Verify the connection between PHP and MySQL.</p>

        <a href="test_conn.php" class="button">
            Test Connection
        </a>

    </article>

</section>

<section class="panel implementation-summary">

    <h2>About This Assignment</h2>

    <p>
        This project demonstrates how PHP communicates with a
        MySQL database to manage employee information.
        It implements the four CRUD operations: Create,
        Read, Update, and Delete.
    </p>

    <p>
        Prepared statements are used to protect SQL queries,
        while htmlspecialchars is used to safely display
        employee information in the browser.
    </p>

</section>

<?php renderFooter(); ?>