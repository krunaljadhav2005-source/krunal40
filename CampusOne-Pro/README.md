# CampusOne — College Management Portal

A responsive PHP 8 + MySQL college-management application with secure sign-in, self-registration, administrator-created accounts, five roles, role-based module access, record CRUD, audit events, and a modern animated dashboard.

## Stack

- PHP 8.1+ (PDO, password hashing, sessions)
- MySQL 5.7.8+ / MariaDB supported by current XAMPP
- HTML, CSS and vanilla JavaScript
- Chart.js from CDN for the dashboard chart

## Run locally with XAMPP (Windows)

1. Install and open **XAMPP**. Start **Apache** and **MySQL**.
2. Copy the extracted `CampusOne-Pro` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Choose **Import**, select `CampusOne-Pro/database/schema.sql`, and run it. This creates the `campusone` database and its tables.
5. In phpMyAdmin, select the new `campusone` database, choose **Import**, select `CampusOne-Pro/database/seed.sql`, and run it. This creates the initial administrator and sample module records.
6. Check `CampusOne-Pro/config/config.php`. The default XAMPP MySQL settings are `root` with an empty password. If you set a MySQL password, update it here.
7. Open `http://localhost/CampusOne-Pro/public/`.

## Initial administrator login

- Username: `admin`
- Email: `admin@campusone.local`
- Temporary password: `ChangeMe@123`

**Important:** This is a development-only starter credential. Sign in and change it before using real personal or college data. Do not expose this local setup to the public internet.

## Account creation and roles

- Sign-in accepts either username **or** email plus password.
- Public self-registration is limited to **Student** and **Parent/Guardian** accounts. This prevents someone from granting themselves Admin, Teacher or Accountant access.
- Admins can create all five account types from **User accounts** in the sidebar.
- Passwords are stored using PHP `password_hash()`; the app never stores plain-text passwords.
- Sessions use HttpOnly and SameSite cookies; state-changing forms use CSRF tokens; SQL uses PDO prepared statements.

## Role access matrix

| Module | Admin | Teacher | Student | Accountant | Parent/Guardian |
|---|:---:|:---:|:---:|:---:|:---:|
| Departments | Manage | — | — | — | — |
| Students | Manage | Manage | Own record | View | Linked child |
| Guardians | Manage | Manage | — | View | Own contact |
| Courses | Manage | Manage | View | View | View |
| Teachers | Manage | View | — | — | — |
| Subjects | Manage | Manage | View | — | View |
| Enrollments | Manage | Manage | — | View | — |
| Attendance | Manage | Manage | Linked records | — | Linked child |
| Exams | Manage | Manage | View | — | View |
| Results | Manage | Manage | Linked records | — | Linked child |
| Fees | Manage | — | Linked records | Manage | Linked child |
| Payments | Manage | — | Linked records | Manage | Linked child |
| Classrooms | Manage | Manage | — | — | — |
| Timetables | Manage | Manage | View | — | View |
| Assignments | Manage | Manage | View | — | View |
| Student Activities | Manage | Manage | View | — | View |

For student/parent views, basic record filtering uses the account email matched to the Student email or Guardian email, then the Student ID/name link. Enter matching values in the Students and Guardians modules for linked data to appear. This is a useful starter-level relationship model, not a substitute for a fully audited production privacy design.

## Modules included

1. Departments  2. Students  3. Guardians  4. Courses  5. Teachers  6. Subjects
7. Enrollments  8. Attendance  9. Exams  10. Results  11. Fees  12. Payments
13. Classrooms  14. Timetables  15. Assignments  16. Student Activities

All 16 modules have database-backed list, add, edit and delete workflows according to the signed-in role's permissions. Data is stored in the `module_records` MySQL table as structured JSON, with module keys, user ownership, timestamps and indexes. Authentication, users, notifications and audit logs have their own tables.

## VS Code terminal commands

Open PowerShell in VS Code and run:

```powershell
cd C:\xampp\htdocs\CampusOne-Pro
code .
```

Start Apache and MySQL in XAMPP Control Panel, then browse to:

```text
http://localhost/CampusOne-Pro/public/
```

PHP's built-in server can also be used if PHP and MySQL are already installed and configured:

```powershell
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000`.

## Before production use

This is a local project starter, not a certified production campus platform. Before hosting real student data, add enforced email verification and password reset delivery, MFA for privileged roles, account lockout/rate limiting, stronger parent-child enrollment verification, field-level permissions, encrypted backups, HTTPS, environment-based secrets, privacy/legal review, and security testing. Configure a non-root MySQL user. The current demo uses a shared generic JSON record store for the 16 module payloads; migrate high-value workflows to normalized relational tables and foreign keys before large-scale deployment.
