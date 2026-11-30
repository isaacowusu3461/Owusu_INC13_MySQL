-- INC 13 - MySQL
-- Author: Isaac Owusu
-- Course: CSC 6370 - Web Programming

-- Create the employees table with employee and department details.
CREATE TABLE IF NOT EXISTS employees (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_name VARCHAR(100) NOT NULL,
    job_name VARCHAR(100) NOT NULL,
    hire_date DATE NOT NULL,
    salary DECIMAL(10, 2) NOT NULL,
    department_id INT NOT NULL,
    department_name VARCHAR(100) NOT NULL,
    department_location VARCHAR(100) NOT NULL
);

-- Add two sample employees for testing.
INSERT INTO employees (
    emp_name,
    job_name,
    hire_date,
    salary,
    department_id,
    department_name,
    department_location
)
VALUES
(
    'Ana Lopez',
    'Developer',
    '2025-09-15',
    73000.00,
    1,
    'Information Technology',
    'Atlanta'
),
(
    'David Kim',
    'Analyst',
    '2025-11-01',
    68000.00,
    2,
    'Finance',
    'Atlanta'
);