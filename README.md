# Clinic Appointment Booking

SENG 362 group project: a small dynamic web application for booking clinic appointments.

## Features
- Register / login / logout (passwords hashed with `password_hash`)
- Two roles: **patient** and **admin**
- Patients: book, view, edit (while pending) and cancel their appointments
- Admins: view all appointments, confirm, reject or delete
- Double-booking protection (same doctor, same date and time)
- Client-side validation (JavaScript) and server-side validation (PHP)
- Responsive layout, CSRF protection on forms, prepared statements (PDO)

## Tech stack
HTML, CSS, JavaScript, PHP 8, MySQL / MariaDB (XAMPP)

## Architecture (simple MVC)
```
config/        database connection and helper functions
models/        User, Doctor, Appointment (database access)
controllers/   AuthController, AppointmentController (logic)
views/         HTML templates
public/        entry points (login.php, book.php, ...), css/, js/
database.sql   database schema and sample doctors
```

## Setup
1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\clinic`.
3. Open `http://localhost/phpmyadmin`, go to **Import**, choose `database.sql` and click **Go**.
   This creates the `clinic_db` database, the tables and 4 sample doctors.
4. If your MySQL user or password is not the XAMPP default (`root`, empty password), edit `config/db.php`.
5. Open `http://localhost/clinic/public/register.php` and create an account.

## Creating an admin account
Register a normal account, then run this in phpMyAdmin (SQL tab):
```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

## Quick checks
- `http://localhost/clinic/public/test.php` shows "Connection OK" and the doctors list.

## Team
| Name | Contribution |
|abdulaziz nukhilan|--------------|
|      |              |
