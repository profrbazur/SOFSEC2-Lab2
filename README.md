# SOFSEC2 Lab Activity 02 / Simulation
## Benilde SecureLab Portal

This is an intentionally vulnerable PHP + MySQL + Tailwind web application for classroom use.

## Program Name
**Benilde SecureLab Portal**

## Recommended Lab Title
**SOFSEC2 Lab Activity 02: Web Application Vulnerability Assessment Simulation**

## Stack
- PHP
- MySQL
- Tailwind CSS CDN
- Optional JavaScript
- Laragon recommended

## Setup Using Laragon
1. Copy the folder `sofsec2_lab02_vulnportal` to Laragon `www` directory.
2. Start Apache and MySQL in Laragon.
3. Open phpMyAdmin or Laragon Terminal.
4. Import or run `database.sql`.
5. Visit:
   `http://localhost/sofsec2lab2/`

## Demo Accounts
| Role | Email | Password |
|---|---|---|
| Admin | admin@benilde.edu.ph | admin123 |
| Student | juan@student.benilde.edu.ph | student123 |
| Student | maria@student.benilde.edu.ph | password123 |
| Student | alex@student.benilde.edu.ph | qwerty2024 |

## Built-In Vulnerabilities for Students to Find
1. SQL Injection in `login.php`
2. SQL Injection in `search.php`
3. Stored XSS in `comments.php`
4. Plaintext password storage in `users` table
5. Broken authorization in `admin.php`
6. IDOR / weak access control in `profile.php?id=`
7. Sensitive data exposure through displayed passwords and API keys
8. Sensitive data leakage in `logs/app.log`
9. Weak logout/session handling in `logout.php`
10. Verbose error/debug output in `login.php` and `search.php`

## Safe Classroom Testing Notes
Use only inside localhost or classroom-controlled environment.
Do not deploy this project publicly without securing it first.

## Suggested Student Deliverable
Students should submit a vulnerability assessment report containing:
- Vulnerability name
- Affected file/page
- Evidence or screenshot
- Risk explanation
- Recommended mitigation
- Secure coding improvement
