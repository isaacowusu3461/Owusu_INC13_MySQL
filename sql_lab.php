<?php

require_once "db.php";
require_once "functions.php";

// Keep the available queries fixed instead of accepting raw SQL.
$queries = [

    "all" => [
        "title" => "All Employees",
        "sql" => "SELECT emp_id, emp_name, job_name, salary
                  FROM employees
                  ORDER BY emp_id"
    ],

    "high_salary" => [
        "title" => "Employees Earning Above $70,000",
        "sql" => "SELECT emp_name, job_name, salary
                  FROM employees
                  WHERE salary > 70000
                  ORDER BY salary DESC"
    ],

    "department" => [
        "title" => "Information Technology Department",
        "sql" => "SELECT emp_name, department_name, salary
                  FROM employees
                  WHERE department_id = 1
                  ORDER BY salary DESC"
    ],

    "statistics" => [
        "title" => "Salary Statistics",
        "sql" => "SELECT
                    COUNT(*) AS total_employees,
                    ROUND(AVG(salary), 2) AS average_salary,
                    MIN(salary) AS minimum_salary,
                    MAX(salary) AS maximum_salary,
                    SUM(salary) AS total_salary
                  FROM employees"
    ],

    "grouping" => [
        "title" => "Employees by Department",
        "sql" => "SELECT department_name,
                         COUNT(*) AS employee_count
                  FROM employees
                  GROUP BY department_name"
    ],

    "increase" => [
        "title" => "Projected 5% Salary Increase",
        "sql" => "SELECT emp_name, salary,
                         ROUND(salary * 1.05, 2) AS projected_salary
                  FROM employees"
    ],

    "strings" => [
        "title" => "String Functions",
        "sql" => "SELECT
                    CONCAT(job_name, ' - ', emp_name)
                    AS employee_description
                  FROM employees"
    ],

    "dates" => [
        "title" => "Employees Hired This Year",
        "sql" => "SELECT emp_name, hire_date
                  FROM employees
                  WHERE YEAR(hire_date) = YEAR(CURDATE())"
    ]
];

// Use the selected query only if it exists in the approved list.
$selected = $_GET["query"] ?? "all";

if (!is_string($selected) || !isset($queries[$selected])) {
    $selected = "all";
}

$query = $queries[$selected];

$result = $conn->query($query["sql"]);

$columns = $result->fetch_fields();

$rows = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();

renderHeader("SQL Practice Lab");

?>

<section class="page-heading">

    <h2>SQL Practice Lab</h2>

    <p>
        Explore SQL commands and view their database results.
    </p>

</section>

<section class="panel">

    <form method="GET" class="employee-form">

        <div class="form-group">

            <label for="query">Select a SQL query</label>

            <select name="query" id="query">

                <?php foreach ($queries as $key => $item): ?>

                    <option
                        value="<?= escape($key) ?>"
                        <?= $selected === $key ? "selected" : "" ?>
                    >
                        <?= escape($item["title"]) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit" class="button">
            Run Query
        </button>

    </form>

</section>

<section class="panel">

    <h3><?= escape($query["title"]) ?></h3>

    <p>SQL command:</p>

    <pre class="code-block"><code><?= escape($query["sql"]) ?>;</code></pre>

    <h3>Query Results</h3>

    <p>Rows returned: <?= count($rows) ?></p>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <?php foreach ($columns as $column): ?>

                        <th scope="col">
                            <?= escape($column->name) ?>
                        </th>

                    <?php endforeach; ?>

                </tr>

            </thead>

            <tbody>

                <?php if (empty($rows)): ?>

                    <tr>

                        <td colspan="<?= count($columns) ?>"
                            class="empty-state">

                            No matching records found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($rows as $row): ?>

                        <tr>

                            <?php foreach ($row as $value): ?>

                                <td>
                                    <?= escape($value ?? "NULL") ?>
                                </td>

                            <?php endforeach; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php renderFooter(); ?>