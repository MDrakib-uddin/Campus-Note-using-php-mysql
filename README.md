# Campus Note

A lightweight, role-based campus knowledge hub and note-sharing web application built with **PHP 8.1+** and **MySQL** (PDO), with zero external framework or Composer dependencies.

Campus Note enables administrators, teachers, and students to organize academic subjects, publish and search study notes, track recently viewed material, and bookmark favorite notes inside a clean workspace UI.

---

## Features

### Authentication & Role-Based Access
- **First-Time Admin Setup (`public/setup.php`)**: Guided one-time administrator creation when no admin account exists yet (automatically locks once an admin is created).
- **Student Self-Registration (`public/register.php`)**: Students can register an account and optionally link their Department, Program, and Semester.
- **Session Login & Logout (`public/login.php`, `public/logout.php`)**: Password hashing via `password_hash()` / `password_verify()`, session ID regeneration on login, and hardened session cookies (`httponly`, `samesite=Lax`, `secure` on HTTPS).
- **Role Permissions**:
  - **Admin**: Manage campus users (`public/users.php`), manage academic subjects (`public/subjects.php`), and view, edit, or delete any note.
  - **Teacher**: Create, edit, and delete their own notes, and read published campus notes.
  - **Student**: Browse and search published notes, create/manage their own notes, save/remove favorites (`public/favorites.php`, `public/favorite_toggle.php`), and access a **Recently viewed** feed on the dashboard.

### Notes & Workspace
- **Dashboard (`public/index.php`)**: Displays quick stats (visible notes, subjects, campus users for admins, favorite count for students), recent notes, and recently viewed notes for students.
- **Search & Filter (`public/notes.php`)**: Full keyword search across note titles and content, plus filtering by subject.
- **Note Reader (`public/note_view.php`)**: Clean reading view that records view history (`note_views`) and provides favorite toggling for students and edit access for authors/admins.
- **Note Editor (`public/note_form.php`, `public/note_delete.php`)**: Create, update, and delete notes with subject association (automatically linking department, program, semester, and academic session metadata) and visibility controls (`published`, `private`, `draft`).

### Security & Hardening
- **Prepared Statements**: All database queries use PDO with `PDO::ATTR_EMULATE_PREPARES => false`.
- **CSRF Protection**: Every state-changing POST form validates a session-backed token (`csrfToken()` / `verifyCsrf()`).
- **XSS Prevention**: Output is escaped with `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` via `e()`.
- **Web Access Restrictions**: `.htaccess` rules deny direct HTTP access to `.env`, `app/`, `database/`, and `storage/`.

---

## Tech Stack

- **Backend**: PHP 8.1+ (strict types, PDO)
- **Database**: MySQL 8+ (InnoDB, `utf8mb4_unicode_ci`)
- **Frontend**: Server-rendered HTML/PHP with custom CSS (`public/assets/style.css`)
- **PHP Extensions Required**: `pdo_mysql`, `mbstring`

---

## Project Structure

```text
campus-note/
├── .env.example             # Environment variable template
├── .gitignore               # Ignores .env and uploaded files
├── .htaccess                # Blocks direct access to .env files
├── README.md
├── app/
│   ├── .htaccess            # Denies direct HTTP access
│   ├── bootstrap.php        # Env loader, session config, timezone (Asia/Dhaka), PDO setup
│   ├── helpers.php          # Escaping, CSRF, flash messages, auth/role guards
│   └── layout.php           # Shared sidebar, topbar, and HTML layout helpers
├── database/
│   ├── .htaccess            # Denies direct HTTP access
│   └── campus_note.sql      # MySQL schema and seed academic data
├── public/                  # Web root (point virtual host / PHP server here)
│   ├── assets/
│   │   └── style.css
│   ├── favorite_toggle.php
│   ├── favorites.php
│   ├── index.php            # Dashboard
│   ├── login.php
│   ├── logout.php
│   ├── note_delete.php
│   ├── note_form.php
│   ├── note_view.php
│   ├── notes.php
│   ├── register.php
│   ├── setup.php            # First-time admin setup (remove after setup in production)
│   ├── subjects.php         # Admin subject management
│   └── users.php            # Admin user management
└── storage/
    ├── .htaccess            # Denies direct HTTP access
    └── uploads/
        └── .gitkeep
```

---

## Database Schema

Importing [`database/campus_note.sql`](database/campus_note.sql) creates the relational schema and seeds initial academic structure:

- **Core tables used in the current build**: `departments`, `programs`, `academic_sessions`, `semesters`, `users`, `subjects`, `notes`, `favorites`, `note_views`
- **Extended schema tables included for future expansion**: `teacher_subject_assignments`, `note_categories`, `note_attachments`, `tags`, `note_tags`, `downloads`, `announcements`, `announcement_reads`, `notifications`, `note_approval_history`, `activity_logs`, `system_settings`, `password_resets`
- **Seed data**:
  - Departments: `CSE` (Computer Science & Engineering), `BBA` (Business Administration)
  - Programs: `BSC-CSE`, `BBA`
  - Academic session: `2026-2027` (`1st Semester`, `3rd Semester`)
  - Sample subjects: `CSE-301` (Database Management Systems), `BBA-101` (Principles of Management)

> **Note:** The SQL file does not contain `CREATE DATABASE` or `USE` statements, making it compatible with shared hosting environments (such as InfinityFree) where database names carry an account prefix.

---

## Local Setup

### Prerequisites
- PHP 8.1 or higher with `pdo_mysql` and `mbstring` enabled
- MySQL 8+ (or MariaDB compatible with the schema)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/MDrakib-uddin/campus-note-php-mssql.git
   cd campus-note-php-mssql
   ```

2. **Create the MySQL database and import the schema**
   ```sql
   CREATE DATABASE campus_note CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   On Linux / macOS:
   ```bash
   mysql -u root -p campus_note < database/campus_note.sql
   ```

   On Windows (PowerShell / CMD):
   ```powershell
   cmd /c "mysql -u root -p campus_note < database\campus_note.sql"
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your local database credentials and generate a random `APP_KEY`:
   ```bash
   php -r "echo bin2hex(random_bytes(32)) . PHP_EOL;"
   ```

4. **Start the built-in PHP development server**
   ```bash
   php -S localhost:8000 -t public
   ```

5. **Create the first administrator**
   Open [http://localhost:8000/setup.php](http://localhost:8000/setup.php) in your browser and submit the administrator registration form. Once created, sign in at [http://localhost:8000/login.php](http://localhost:8000/login.php).

> **Note on SQL Server:** Although the project folder name references `mssql`, the current codebase runs exclusively on PHP and MySQL (`pdo_mysql`). Any previous SQL Server database is not modified or migrated automatically—existing accounts, subjects, and notes must be exported and imported separately if needed.

---

## Environment Variables

Configure these keys in `.env` (see [`.env.example`](.env.example)):

| Variable | Description | Example |
| :--- | :--- | :--- |
| `APP_NAME` | Application title shown in page headers | `"Campus Note"` |
| `APP_ENV` | Runtime environment (`local` or `production`) | `local` |
| `APP_KEY` | 64-character hex secret key | `replace-this-with-a-long-random-secret` |
| `APP_URL` | Base URL of the application | `http://localhost:8000` |
| `DB_HOST` | MySQL server hostname | `localhost` |
| `DB_PORT` | MySQL server port | `3306` |
| `DB_NAME` | MySQL database name | `campus_note` |
| `DB_USER` | MySQL username | `campus_note_app` |
| `DB_PASS` | MySQL password | `replace-with-a-strong-password` |

Never commit `.env` or real database credentials to version control.

---

## InfinityFree Deployment Guide

> This guide applies to the current PHP/MySQL build (login, student registration, user/subject management, notes, favorites, and recently viewed).

### 1. Prepare InfinityFree Hosting and Domain

1. Create an account in the InfinityFree Client Area and set up a hosting account and domain/subdomain.
2. In the Hosting Control Panel, select PHP **8.3** if available (check your current panel version; this project requires PHP 8.1+ with `pdo_mysql` and `mbstring`).

### 2. Create and Import the MySQL Database

1. Open **MySQL Databases** in the Hosting Control Panel.
2. Create a database and note the full database name, username, and hostname shown (names typically include an account prefix).
3. Use the exact MySQL password and hostname provided in the Control Panel/Client Area—do **not** use `localhost`.
4. Open **phpMyAdmin** from the Control Panel, select your database, go to the **Import** tab, and upload `database/campus_note.sql`.

The SQL file does not contain `CREATE DATABASE` or `USE campus_note`, so it imports directly into your prefixed hosting database.

### 3. Upload Project Files

Find your FTP credentials in the **FTP Details** section of the Client Area (InfinityFree's official guide lists `ftpupload.net` as the FTP host) and connect using FileZilla or another FTP client.

Create a `campus-note` directory inside your site's `htdocs` folder and upload all project directories and files (`app`, `database`, `public`, `storage`, `.htaccess`, `.env.example`, etc.) into it. Do **not** move the contents of `public/` into the project root.

Folder layout:

```text
htdocs/
└── campus-note/
    ├── .htaccess
    ├── app/
    ├── database/
    ├── public/
    └── storage/
```

Your site URL will be:

```text
https://YOUR-DOMAIN/campus-note/public/
```

Keep the root `.htaccess` (which blocks `.env`) and the `.htaccess` files inside `app/`, `database/`, and `storage/`.

### 4. Create the Production `.env`

Do not upload your local `.env` file. Using `.env.example` as a template, create a new `.env` inside `htdocs/campus-note/` on the server:

```ini
APP_NAME="Campus Note"
APP_ENV=production
APP_KEY=PASTE_A_RANDOM_SECRET_HERE
APP_URL=https://YOUR-DOMAIN/campus-note/public
DB_HOST=MYSQL_HOSTNAME_FROM_CONTROL_PANEL
DB_PORT=3306
DB_NAME=FULL_DATABASE_NAME_FROM_CONTROL_PANEL
DB_USER=MYSQL_USERNAME_FROM_CONTROL_PANEL
DB_PASS=MYSQL_PASSWORD_FROM_CLIENT_AREA
```

Generate your own `APP_KEY` (for example: `php -r "echo bin2hex(random_bytes(32));"`). Never expose database credentials in READMEs, screenshots, or public repositories.

### 5. Create the First Admin and Test the Site

1. Open `https://YOUR-DOMAIN/campus-note/public/setup.php` to create the first administrator.
2. Sign in as admin and add teacher/student accounts from `https://YOUR-DOMAIN/campus-note/public/users.php` (students can also self-register via `register.php`).
3. Verify login, note creation/reading, favorites, and subjects.
4. Delete `htdocs/campus-note/public/setup.php` via FTP after creating the administrator.

### 6. Migrating Local Data (Optional)

`database/campus_note.sql` creates only the schema and sample academic structure—it does not include your local users, passwords, or notes. To copy local data, export a backup from your local database via phpMyAdmin/MySQL Workbench, strip any database-specific `CREATE DATABASE` / `USE` statements, and import it into the hosting database via phpMyAdmin.

### Troubleshooting

- **Database connection error:** Verify `DB_HOST` uses the `sql...infinityfree.com` hostname from the Control Panel, not `localhost`.
- **404 / default welcome page:** Confirm files are inside the domain's `htdocs/campus-note/` folder and the URL ends with `/campus-note/public/`.
- **`.env` not found:** Enable hidden files in your FTP client and confirm `.env` is in `htdocs/campus-note/`.
- **500 error:** Check the PHP version, `pdo_mysql`/`mbstring` extensions, `.env` values, and hosting error logs. Keep error display disabled in production.

InfinityFree official guides: [FTP upload](https://forum.infinityfree.com/t/how-to-upload-files-with-ftp/49306) · [MySQL database setup](https://forum.infinityfree.com/t/how-to-setup-a-new-mysql-database/49342) · [MySQL connection details](https://forum.infinityfree.com/t/how-to-connect-with-mysql/49340) · [Database import](https://forum.infinityfree.com/t/how-to-import-a-mysql-database-backup/49341) · [PHP 8.3 announcement](https://forum.infinityfree.com/t/free-hosting-is-now-upgraded-to-php-8-3/109714)
