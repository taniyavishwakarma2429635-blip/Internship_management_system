# Internship Management System

A company can register, log in, post internships, view applicants, and edit/delete
listings. All data is stored in a MySQL database that you manage through phpMyAdmin.

## What's inside

```
ims/
├── index.php                 Landing page
├── dashboard.php             Company dashboard (stats + recent internships)
├── add_internship.php        "New Internship" form (matches your template)
├── manage_internships.php    Edit / delete internships
├── view_applicants.php       List of applicants
├── css/style.css             All styling
├── php/
│   ├── config.php            <-- Database connection settings (edit this)
│   ├── register.php          Employer registration form + handler
│   ├── login.php              Login form + handler
│   ├── logout.php
│   └── auth_guard.php        Blocks pages until logged in
└── sql/internship_db.sql     Database schema — import this into phpMyAdmin
```

## Setup (using XAMPP — most common on Windows)

1. **Install XAMPP** (or WAMP/MAMP) if you don't have it: https://www.apachefriends.org
2. **Start Apache and MySQL** from the XAMPP control panel.
3. **Copy the whole `ims` folder** into your XAMPP web root, usually:
   `C:\xampp\htdocs\ims`
4. **Create the database**:
   - Open `http://localhost/phpmyadmin` in your browser.
   - Click the **Import** tab.
   - Choose the file `sql/internship_db.sql` and click **Go**.
   - This creates a database called `internship_db` with three tables:
     `companies`, `internships`, `applicants`.
5. **Check the DB settings** in `php/config.php` — the defaults
   (`localhost` / `root` / empty password) match a fresh XAMPP install, so
   you usually don't need to change anything.
6. **Open the app**: go to `http://localhost/ims/index.php` in your browser.

## How it works

- **Register** (`php/register.php`) → inserts a new row into `companies`.
  Passwords are hashed with `password_hash()`, never stored as plain text.
- **Log in** (`php/login.php`) → checks the email/password against `companies`
  and starts a PHP session (`$_SESSION['company_id']`).
- **Add Internship** (`add_internship.php`) → inserts into `internships`,
  linked to the logged-in company via `company_id`.
- **Modify Internship** (`manage_internships.php`) → update/delete on `internships`.
- **View Applicants** (`view_applicants.php`) → reads from `applicants`,
  joined to `internships` so you only see applicants for *your* postings.

All queries use **prepared statements** (`$conn->prepare(...)`) to protect
against SQL injection.

## Adding an "Apply" page for candidates (optional next step)

Right now the schema and dashboard support applicants, but there's no public
form for a candidate to apply — your template focused on the employer side.
If you want that next, I can add a public `apply.php?internship_id=X` page
that writes into the `applicants` table, plus a public internship listing page.

## Troubleshooting

- **"Database connection failed"** → MySQL isn't running, or the values in
  `php/config.php` don't match your setup.
- **Blank white page** → turn on error display while developing by adding
  this to the very top of `php/config.php`:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```
- **Styles not loading** → make sure the `css` folder sits next to
  `index.php`, `dashboard.php`, etc. (paths in `php/*.php` use `../css/style.css`
  since those files live one folder deeper).
