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

## Vercel Deployment

This project can be deployed to Vercel using the community PHP runtime configured in `vercel.json`.

Before deploying:

1. Create a hosted MySQL database with a provider such as Railway, PlanetScale, Aiven, TiDB Cloud, or another MySQL host.
2. Import `database.sql` into the hosted database.
3. Add these environment variables in the Vercel project settings:

   ```text
   DB_HOST=your_remote_mysql_host
   DB_NAME=greenfield_registration
   DB_USER=your_database_user
   DB_PASS=your_database_password
   ```

The app still works locally with the default database settings in `app/config.php`. For deployment, Vercel uses the environment variables above.

## Demo Accounts

Both seeded demo accounts use the password `password`.

- Admin: `admin@greenfield.test`
- Student: `student@greenfield.test`

## Included Report and Screenshots

The short report is available in multiple formats:

- `docs/report.pdf`
- `docs/report.docx`
- `docs/report.md`

The required screenshots are included in `screenshots/`:

- `01-login.png`: login interface
- `02-course-listing.png`: course listing page
- `03-my-courses.png`: student registered courses page
- `04-admin-dashboard.png`: admin dashboard
- `05-database-structure.png`: database structure
