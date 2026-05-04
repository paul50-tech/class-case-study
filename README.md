# Greenfield Institute Course Registration

This project implements the case study as a three-tier web application:

- Presentation layer: HTML, CSS, and JavaScript in `public/`
- Business logic layer: PHP modules in `app/`
- Data layer: MySQL schema and seed data in `database.sql`
- Structured data: XML course sample in `data/courses.xml`

## Features

- Student account creation and secure login
- Password hashing with PHP `password_hash` / `password_verify`
- Course search and department filtering
- Student course registration and drop workflow
- Duplicate registration prevention
- Course capacity checks before enrollment
- Admin course creation, editing, and deletion
- Admin registration monitor showing enrollment totals
- CSRF token validation for form submissions
- Responsive layout for desktop and mobile

## Setup

1. Install a PHP/MySQL stack such as XAMPP, WAMP, MAMP, or LAMP.
2. Create the database by importing `database.sql` into MySQL:

   ```bash
   mysql -u root -p < database.sql
   ```

3. Update database credentials in `app/config.php` if your MySQL user, password, or host differ.
4. Serve the `public/` directory with PHP. From the project folder:

   ```bash
   php -S localhost:8000 -t public
   ```

5. Open `http://localhost:8000`.

## Demo Accounts

Both seeded demo accounts use the password `password`.

- Admin: `admin@greenfield.test`
- Student: `student@greenfield.test`

## Suggested Screenshots

Capture these screens for submission:

- Login interface: `public/index.php?page=login`
- Course listing page: `public/index.php?page=courses`
- Student registered courses page: `public/index.php?page=my-courses`
- Admin dashboard: `public/index.php?page=admin`
- Database structure from phpMyAdmin or MySQL Workbench

Place screenshots in the `screenshots/` folder.
