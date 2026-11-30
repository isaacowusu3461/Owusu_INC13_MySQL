# INC 13 - Employee Management System

## Student Information

- Name: Isaac Owusu
- Course: CSC 6370 - Web Programming
- Assignment: INC 13 - MySQL
- Semester: Fall 2026

## Project Overview

This project is a database-driven employee management system built using PHP, MySQL, HTML, and CSS.

The purpose of the assignment is to demonstrate database connectivity, SQL queries, CRUD operations, input validation, and secure database interaction.

## Live Application

The application is hosted on the Georgia State University codd server.

- [Homepage](https://codd.cs.gsu.edu/~iowusu2/WP/INC/inc13/index.php)
- [Database Connection Test](https://codd.cs.gsu.edu/~iowusu2/WP/INC/inc13/test_conn.php)
- [Create Employee](https://codd.cs.gsu.edu/~iowusu2/WP/INC/inc13/create_employee.php)
- [View Employees](https://codd.cs.gsu.edu/~iowusu2/WP/INC/inc13/read_employees.php)
- [SQL Practice Lab](https://codd.cs.gsu.edu/~iowusu2/WP/INC/inc13/sql_lab.php)

The update and delete pages can be accessed through the employee records table.

Access to the live application may require access to the GSU codd environment.

## Features

- Employee dashboard with database statistics.
- Create new employee records.
- View existing employee records.
- Update employee information.
- Delete employees with confirmation.
- Search employees by name, job title, or department.
- SQL practice lab with query results.
- Client-side and server-side validation.
- Responsive layout.
- Consistent navigation and feedback messages.

## Technologies Used

- PHP
- MySQL / MariaDB
- MySQLi
- HTML5
- CSS3
- Git and GitHub
- GSU codd server

## Project Structure

```text
inc13_owusu/
├── .gitignore
├── db.php
├── functions.php
├── index.php
├── test_conn.php
├── create_employee.php
├── read_employees.php
├── update_employee.php
├── delete_employee.php
├── sql_lab.php
├── css/
│   └── style.css
├── sql/
│   ├── schema.sql
│   └── queries.sql
├── screenshots/
│   └── 01-connection-success.png
├── sql-notes.txt
├── README.md
└── TEST_LOG.md
```

## Database Structure

The application uses an employees table containing the following fields:

| Column | Data Type |
|---|---|
| emp_id | INT, Primary Key, Auto Increment |
| emp_name | VARCHAR(100) |
| job_name | VARCHAR(100) |
| hire_date | DATE |
| salary | DECIMAL(10,2) |
| department_id | INT |
| department_name | VARCHAR(100) |
| department_location | VARCHAR(100) |

The employee ID uniquely identifies each employee record.

## Database Setup

Log into MySQL or MariaDB using your assigned credentials.

```bash
mysql -u YOUR_USERNAME -p
```

Select your assigned database.

```sql
USE YOUR_DATABASE;
```

Execute the commands in sql/schema.sql to create the employees table and insert the starter records.

The sql/queries.sql file contains additional SQL practice queries.

## Database Configuration

The application loads database credentials from a private configuration file outside the public web directory.

The configuration file is not included in this repository.

The configuration path in db.php must match the private configuration file on the hosting environment.

The configuration file returns an array containing the database host, username, password, and database name.

## CRUD Operations

| Operation | PHP File | SQL Command |
|---|---|---|
| Create | create_employee.php | INSERT |
| Read | read_employees.php | SELECT |
| Update | update_employee.php | UPDATE |
| Delete | delete_employee.php | DELETE |

Prepared statements are used for database operations that accept user input.

Update and delete operations use the employee ID in a WHERE clause to target individual records.

## SQL Practice Lab

The SQL practice lab allows users to execute predefined SELECT queries and view their results.

The available queries demonstrate:

- Retrieving records.
- Filtering records.
- Sorting records.
- Aggregate functions.
- Grouping records.
- Numeric expressions.
- String functions.
- Date functions.

The application does not allow users to submit arbitrary SQL commands.

## Security

The following security measures were implemented:

- MySQLi prepared statements.
- Parameter binding.
- Server-side input validation.
- Output escaping using htmlspecialchars().
- CSRF protection.
- POST requests for data-changing operations.
- Employee ID validation.
- Deletion confirmation.
- Private database configuration.
- Generic database error messages.

The application is intended for educational purposes and does not implement user authentication or authorization. Only fictional employee information should be used.

## Database Connection Evidence

The PHP and MariaDB connection was successfully established on the codd server.

![Successful database connection](screenshots/01-connection-success.png)

## Testing

The application was tested on the GSU codd server.

| Testing Phase | Result |
|---|---|
| Database connection | Passed |
| Database schema and SQL queries | Passed |
| CRUD operations - 9 tests | Passed |
| Security and data integrity - 9 tests | Passed |
| UI/UX and accessibility - 6 tests | Passed |

All temporary employee records created during testing were removed.

The original two employee records were preserved.

Detailed test results are available in TEST_LOG.md.

## Final Database State

| Statistic | Value |
|---|---:|
| Total employees | 2 |
| Total departments | 2 |
| Average salary | $70,500.00 |
| Highest salary | $73,000.00 |

## Learning Outcomes

Through this assignment, I learned how to connect PHP to a MySQL database and perform CRUD operations using prepared statements.

I also gained experience with SQL filtering, sorting, aggregate functions, input validation, output sanitization, and database security.

Testing the application helped me understand the importance of verifying database operations and maintaining data integrity.


