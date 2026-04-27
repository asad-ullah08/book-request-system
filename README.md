# Book Request Management System

A multi-role Book Request Management System built with PHP and MySQL,
integrating the Google Books API to fetch real book data.

## Roles

- **User** — Register, login, browse books by category, submit and cancel requests, view status notifications
- **Admin** — Login and view dashboard statistics (read-only)
- **Super Admin** — Full control over all requests, users, and admins

---

## Requirements

- WAMP (or XAMPP) with PHP 7.4+ and MySQL
- A modern web browser
- Internet connection (for Google Books API)

---

## Installation Steps

### 1. Place the Project

Copy the project folder into your WAMP www directory:
C:\wamp64\www\book-request-system\

> Note: If you have 32-bit WAMP, the path will be `C:\wamp\www\book-request-system\`

### 2. Import the Database

- Start WAMP and make sure Apache and MySQL are running (icon should be green)
- Open phpMyAdmin: `http://localhost/phpmyadmin`
- Click the **Import** tab
- Click **Choose File** and select: `database/book_request_system.sql`
- Click **Go**
- You should see a success message — the database and all tables are created automatically

### 3. Check Database Config

Open `config/db.php` — the default settings work for standard WAMP:

```php
define('DB_USER', 'root');
define('DB_PASS', ''); // Leave empty for default WAMP
```

If you have set a custom MySQL password in WAMP, enter it in `DB_PASS`.

### 4. Run the Project

Open your browser and visit:
http://localhost/book-request-system
You will be redirected to the User Login page automatically.

---

## Default Login Credentials

### Super Admin

- URL: `http://localhost/book-request-system/superadmin/login.php`
- Username: `superadmin`
- Password: `superadmin123`

### Admin

- URL: `http://localhost/book-request-system/admin/login.php`
- Username: `admin`
- Password: `admin123`

### User

- Register a new account at:
  `http://localhost/book-request-system/user/register.php`

---

## Features

### User Panel

- Register and login with hashed password
- Select a book category (App Development, Mobile Development, AI)
- Books are fetched automatically from Google Books API on category selection
- API rate limit: maximum 5 fetches per 24 hours per user
- Submit a book request (no duplicate pending requests allowed)
- Dashboard shows all requests with status badges (Pending / In Progress / Completed)
- Notification shown when request status has been updated
- Cancel any pending request

### Admin Panel

- Separate login for admins
- Dashboard shows 4 stat cards:
  - Total Unique Users
  - Total Book Requests
  - Requests In Progress
  - Completed Requests
- View recent requests table (read-only, no edit or delete)

### Super Admin Panel

- Separate login for super admin
- **Manage Requests** — view all requests, change status, delete any request
- **Manage Users** — view all users, reset passwords, delete user accounts
- **Manage Admins** — view all admins, add new admins, delete admins (Super Admin is protected)

---

## Project Structure

book-request-system/
├── api/
│ └── fetch_books.php # Handles Google Books API calls
├── admin/
│ ├── login.php # Admin login
│ └── dashboard.php # Admin stats dashboard
├── superadmin/
│ ├── login.php # Super admin login
│ ├── dashboard.php # Super admin home
│ ├── manage_requests.php # Edit/delete book requests
│ ├── manage_users.php # Reset passwords, delete users
│ └── manage_admins.php # Add/delete admins
├── user/
│ ├── register.php # User registration
│ ├── login.php # User login
│ ├── dashboard.php # User request dashboard
│ ├── request_book.php # Book request form with API
│ └── cancel_request.php # Cancel pending request
├── config/
│ └── db.php # PDO database connection
├── includes/
│ ├── header.php # Common navbar and styles
│ ├── footer.php # Closing HTML tags
│ └── auth.php # Session/role check helpers
├── database/
│ └── book_request_system.sql # Full database dump
├── index.php # Redirects to user login
├── logout.php # Destroys session completely
└── README.md # This file

---

## Submission

**Student:** Asadullah
**Roll Number:** 22P-9396
