# Event Registration System

Semester Mini Project - Web Engineering
Student: Jaswinder Kour | Roll No: 2361099

A one-stop place to sign up for workshops and sports days.

## Features
- Admin creates events with seat limits
- User sign up, log in and event registration
- Automatic "Event full" handling (seats checked on the server, so the last seat cannot be double-booked)
- "My events" list with cancel option
- Attendee list per event and CSV export (admin)

## Tech
PHP (PDO + SQLite), JavaScript (fetch API), HTML, CSS. No database setup needed.

## How to run locally

### Option 1: PHP built-in server (easiest)
1. Install PHP 7.4 or newer and make sure `php` works in the terminal (`php -v`).
2. Open a terminal inside this folder.
3. Run: `php -S localhost:8000`  (Windows: double-click `start.bat`)
4. Open http://localhost:8000 in your browser.

### Option 2: XAMPP
1. Copy this folder into `C:\xampp\htdocs\`.
2. Start Apache in the XAMPP control panel.
3. Open http://localhost/event-registration-system/

If you get "could not find driver": open php.ini and remove the `;` before `extension=pdo_sqlite` and `extension=sqlite3`, then restart.

## Demo accounts
- Admin: admin@example.com / admin123
- Users: use the Sign up page.

## Folder structure
- index.php - events list and registration
- signup.php, login.php, logout.php - accounts
- my-events.php - user's registered events
- admin.php - create/delete events, view attendees
- export.php - CSV export (admin only)
- api/ - register.php and cancel.php (JSON endpoints used by JavaScript)
- includes/ - database, header, footer, event card
- assets/ - css and js
- data/ - SQLite database (created automatically on first run; delete events.db to reset)
