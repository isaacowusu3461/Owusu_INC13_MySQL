-- INC 13 - MySQL
-- Author: Isaac Owusu

-- Query 1: Check the structure of the employees table.
DESCRIBE employees;

-- Query 2: Display all employee records.
SELECT
    emp_id,
    emp_name,
    job_name,
    hire_date,
    salary,
    department_id,
    department_name,
    department_location
FROM employees;

-- Query 3: Find employees earning more than $70,000.
SELECT emp_id, emp_name, job_name, salary
FROM employees
WHERE salary > 70000
ORDER BY salary DESC;

-- Query 4: Display employees from a specific department.
SELECT emp_name, job_name, salary, department_name
FROM employees
WHERE department_id = 1
ORDER BY salary DESC;

-- Query 5: Count the total number of employees.
SELECT COUNT(*) AS total_employees
FROM employees;

-- Query 6: Calculate employee salary statistics.
SELECT
    COUNT(*) AS total_employees,
    ROUND(AVG(salary), 2) AS average_salary,
    MIN(salary) AS minimum_salary,
    MAX(salary) AS maximum_salary,
    SUM(salary) AS total_salary
FROM employees;

-- Query 7: Count employees in each department.
SELECT
    department_id,
    department_name,
    COUNT(*) AS employee_count
FROM employees
GROUP BY department_id, department_name;

-- Query 8: Calculate salaries after a possible 5% increase.
SELECT
    emp_name,
    salary,
    ROUND(salary * 1.05, 2) AS projected_salary
FROM employees;

-- Query 9: Combine employee names and job titles.
SELECT
    CONCAT(job_name, ' - ', emp_name) AS employee_description
FROM employees;

-- Query 10: Convert employee names to lowercase.
SELECT
    emp_name,
    LOWER(emp_name) AS lowercase_name
FROM employees;

-- Query 11: Display employees hired in the current year.
SELECT emp_name, job_name, hire_date
FROM employees
WHERE YEAR(hire_date) = YEAR(CURDATE());

-- Query 12: Display employees from highest to lowest salary.
SELECT emp_name, job_name, salary
FROM employees
ORDER BY salary DESC;

-- Query 13: Display the highest-paid employee.
SELECT emp_name, job_name, salary
FROM employees
ORDER BY salary DESC
LIMIT 1;

-- Query 14: Display average salary by department.
SELECT
    department_name,
    ROUND(AVG(salary), 2) AS average_salary
FROM employees
GROUP BY department_name;