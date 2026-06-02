# School Management System

A PHP and MySQL web application for managing school administration records. The system includes authentication, role-based access, an admin dashboard, CRUD modules, attendance tracking, teacher login accounts, activity logs, image uploads, and a Bootstrap/JavaScript interface.

## Project Idea

The project solves a common school administration problem: student, teacher, class, subject, attendance, and guardian records are often managed manually or across separate files. This system keeps those records in one secure web application with clear permissions for administrators, teachers, and normal users.

## Features

- Admin dashboard with school record summaries
- Register, login, and logout
- Sessions and cookie support
- Role-based permissions: `admin`, `teacher`, and `user`
- Student management with image upload
- Teacher management with linked login accounts
- Class management
- Subject management
- Class-subject-teacher assignments
- Student guardian management
- Attendance management
- User management
- Activity logs
- JavaScript table search, image preview, password toggle, attendance filtering, and modals
- Midnight Academy dark UI theme

## Technologies

- PHP
- MySQL
- HTML/CSS
- Bootstrap
- Bootstrap Icons
- JavaScript

## Requirements

- PHP 8+
- MySQL 8+
- A local MySQL server such as DBngin, XAMPP, WAMP, or similar
- Browser

## Database Setup

Import `database.sql` into MySQL. The file creates the database:

```text
school_management_system
```

If using PowerShell and the MySQL CLI is available:

```powershell
Get-Content -Raw "database.sql" | mysql -h 127.0.0.1 -P 3306 -u root
```

If using TablePlus:

1. Connect to MySQL with host `127.0.0.1`, port `3306`, user `root`, and an empty password unless you changed it.
2. Open a SQL query tab.
3. Paste the contents of `database.sql`.
4. Run the query.

## Configuration

Check `config/database.php` and update the values if your MySQL settings are different:

```php
$dbHost = '127.0.0.1';
$dbName = 'school_management_system';
$dbUser = 'root';
$dbPass = '';
```

## Running The Project

From the project folder:

```powershell
php -S 127.0.0.1:8000
```

Then open:

```text
http://127.0.0.1:8000
```

## Test Login Accounts

| Role | Username | Password | Permissions |
| --- | --- | --- | --- |
| Admin | `admin` | `admin123` | Full access |
| User | `user` | `User123` | Limited access |
| Teacher | `mona.teacher` | `teacher123` | Teacher account |
| Teacher | `omar.teacher` | `teacher123` | Teacher account |

## Notes

- Runtime uploaded images are ignored by Git.
- Re-importing `database.sql` drops and recreates the project tables, so it resets local sample data.
- Passwords in the database are stored as hashes.
