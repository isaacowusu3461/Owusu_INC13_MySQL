# Test Log - INC 13 MySQL

## Student Information

- Name: Isaac Owusu
- Course: CSC 6370 - Web Programming
- Assignment: INC 13 - MySQL
- Testing Date: November 30, 2026

## Testing Environment

- Hosting server: GSU codd
- Database server: MariaDB 10.3.39
- PHP version: 8.5.13
- Browser: Google Chrome
- Operating system: macOS

## Phase 1 - Database Connection

| ID | Test | Expected Result | Status |
|---|---|---|---|
| P1-T1 | SSH connection | Successfully connect to codd | Passed |
| P1-T2 | MySQL login | Successfully log into MariaDB | Passed |
| P1-T3 | Database selection | Assigned database selected | Passed |
| P1-T4 | PHP connection test | Successful connection message | Passed |

### Evidence

![Database connection success](screenshots/01-connection-success.png)

## Phase 2 - Database Schema and SQL

| ID | Test | Expected Result | Status |
|---|---|---|---|
| P2-T1 | Create employees table | Table created with eight columns | Passed |
| P2-T2 | Insert starter records | Two employee records inserted | Passed |
| P2-T3 | Salary filtering | Ana Lopez returned | Passed |
| P2-T4 | Employee count | Two employees returned | Passed |
| P2-T5 | Aggregate functions | Correct salary statistics | Passed |
| P2-T6 | Department filtering | Correct department records | Passed |

Additional numeric, string, date, grouping, and sorting queries were also tested successfully.

## Phase 3 - CRUD Operations

| ID | Test | Expected Result | Status |
|---|---|---|---|
| P3-T1 | Homepage and dashboard | Correct statistics and navigation | Passed |
| P3-T2 | Create employee | New employee inserted successfully | Passed |
| P3-T3 | Read employees | All employee records displayed | Passed |
| P3-T4 | Update employee | Selected employee updated | Passed |
| P3-T5 | Cancel deletion | Employee record preserved | Passed |
| P3-T6 | Delete employee | Selected employee removed | Passed |
| P3-T7 | Search and filtering | Matching records displayed | Passed |
| P3-T8 | SQL practice lab | Correct query results displayed | Passed |
| P3-T9 | Empty search results | No records found message displayed | Passed |

### CRUD Testing Summary

I created a temporary employee named Sara Cole and verified that the record appeared in the employee table. I then tested updating the employee information and confirmed that the changes were displayed correctly. I tested canceling a deletion before completing the deletion operation. After deleting the temporary employee, I verified that the original employee records remained unchanged.

## Phase 4 - Security and Data Integrity

| ID | Test | Expected Result | Status |
|---|---|---|---|
| P4-T1 | Required fields | Empty form rejected | Passed |
| P4-T2 | Negative salary | Invalid salary rejected | Passed |
| P4-T3 | Invalid department ID | Department ID of zero rejected | Passed |
| P4-T4 | SQL injection input | Input treated as data | Passed |
| P4-T5 | XSS input | Script displayed as ordinary text | Passed |
| P4-T6 | Invalid employee ID | Controlled error displayed | Passed |
| P4-T7 | Nonexistent employee | Employee not found message | Passed |
| P4-T8 | Server-side validation | Invalid request rejected | Passed |
| P4-T9 | Invalid CSRF token | Request rejected without insertion | Passed |

### Security Testing Summary

I tested invalid inputs, SQL injection strings, HTML script input, invalid employee IDs, and invalid CSRF tokens. The application rejected invalid requests and safely displayed user-provided text. Temporary security test records were removed after testing.

## Phase 5 - UI/UX and Accessibility

| ID | Test | Expected Result | Status |
|---|---|---|---|
| P5-T1 | Navigation | All navigation links work | Passed |
| P5-T2 | Visual consistency | Consistent page styling | Passed |
| P5-T3 | Responsive layout | Layout adjusts to mobile screens | Passed |
| P5-T4 | SQL readability | Queries and results displayed clearly | Passed |
| P5-T5 | Keyboard accessibility | Interactive elements receive focus | Passed |
| P5-T6 | Final data integrity | Original records preserved | Passed |

## Final Database Verification

| Statistic | Expected | Actual | Status |
|---|---:|---:|---|
| Employee count | 2 | 2 | Passed |
| Department count | 2 | 2 | Passed |
| Average salary | $70,500.00 | $70,500.00 | Passed |
| Highest salary | $73,000.00 | $73,000.00 | Passed |

## Overall Testing Summary

| Phase | Tests Passed | Tests Failed |
|---|---:|---:|
| Database connection | 4 | 0 |
| Database schema and SQL | 6 | 0 |
| CRUD operations | 9 | 0 |
| Security and data integrity | 9 | 0 |
| UI/UX and accessibility | 6 | 0 |
| Total | 34 | 0 |

All 34 listed tests passed successfully.

## Known Limitations

- The application is designed for educational use.
- User authentication and role-based authorization are not implemented.
- Department information is stored directly in the employees table.
- Pagination is not implemented for large datasets.
- Database configuration permissions depend on the hosting environment.

