# Personal Budget & Expense Tracker

SENG 362 Group Project, Option 2 (Banking domain).

A small dynamic web application where a user registers, logs in, and manages personal expenses (add, view, edit, delete), with monthly totals and spending by category.

## Features
- Register, log in, and log out (passwords hashed with `password_hash`, session-based login)
- Full CRUD on the main resource (**expenses**)
- Filter expenses by category, with summary totals (this month, all time, per category)
- Responsive front end (HTML, CSS, mobile-first layout; the table turns into cards on phones)
- JavaScript validation on every form, repeated on the server in PHP
- Security: prepared statements (SQL injection), output escaping (XSS), CSRF tokens on all forms, users can only see their own data

## Tech stack
| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, JavaScript |
| Server side | PHP 8 (no framework) |
| Database | MySQL / MariaDB (via PDO) |
| Tools | Git and GitHub (feature branches + pull requests), Figma (wireframes), Lighthouse |

## Architecture: MVC
```
Browser ──> public/index.php (front controller / router)
                 │
                 ▼
            controllers/   AuthController, ExpenseController   (handle requests, validate input)
                 │
                 ▼
            models/        User, Expense                        (all SQL lives here)
                 │
                 ▼
            MySQL database budget_tracker (users, expenses)

            views/         HTML templates returned to the browser
```

## Folder structure
```
budget-tracker/
├── config/config.php          Database settings and categories
├── core/Database.php          PDO connection
├── core/helpers.php           Escaping, CSRF, flash messages, view rendering
├── models/                    User.php, Expense.php
├── controllers/               AuthController.php, ExpenseController.php
├── views/                     layout/, auth/, expenses/
├── public/                    index.php, css/, js/   (the only folder the browser opens)
└── database/schema.sql        Creates the database, tables and demo data
```

## Setup steps (XAMPP on Windows)
1. Install **XAMPP** from https://www.apachefriends.org and open the **XAMPP Control Panel**.
2. Start **Apache** and **MySQL**.
3. Copy the `budget-tracker` folder into `C:\xampp\htdocs\`.
4. Open http://localhost/phpmyadmin, go to the **Import** tab, choose `database/schema.sql` and click **Go**.
5. Open http://localhost/budget-tracker/public/ in your browser.
6. Log in with the demo account: **demo@example.com** / **Demo@1234**, or register a new account.

If your MySQL user or password is not the XAMPP default (`root` with an empty password), change it in `config/config.php`.

## Database script
`database/schema.sql` creates:
- `users` (id, name, email, password_hash, created_at)
- `expenses` (id, user_id → users.id, title, amount, category, expense_date, note, created_at)
- a demo user with sample expenses
