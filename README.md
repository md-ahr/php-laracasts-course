# hello-php

Small PHP practice app: front controller, router, sessions, validation, and user-scoped notes backed by MySQL. No full framework—just enough structure to feel like a real web app.

## Requirements

- **PHP** 8.3+ with extensions: `pdo_mysql`
- **Composer** 2.x
- **MySQL** 8.x (or compatible)

## Quick start

```bash
git clone <your-repo-url> hello-php
cd hello-php
composer install
```

1. Create a MySQL database (default local name in config is `myapp`).
2. Apply the schema below (adjust database name if needed).
3. If your DB user/password differ from the defaults in `config.php`, set environment variables (see [Configuration](#configuration)) or edit `config.php` for local-only use.
4. From the project root, serve the **`public`** directory:

```bash
php -S localhost:8000 -t public
```

Open [http://localhost:8000](http://localhost:8000). Register a user, then use **Notes** from the nav.

> Use `-t public` (not the project root) so requests hit `public/index.php`.

## Database schema

The app expects at least `users` and `notes` with a foreign key from `notes.user_id` to `users.id`. Example:

```sql
CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  body VARCHAR(500) NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_notes_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Configuration

`config.php` loads database settings from the environment when present, otherwise uses local defaults.

| Variable | Used when | Purpose |
|----------|-------------|---------|
| `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD` | Hosting (e.g. [Railway MySQL](https://docs.railway.com/databases/mysql)) | Injected when the MySQL service is linked to your app |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Any host | Manual overrides |

If none of these are set, the app falls back to `127.0.0.1:3306`, database `myapp`, user `root`, and the password defined in `config.php` for local development.

## Project layout

| Path | Role |
|------|------|
| `public/index.php` | Front controller: session, autoload, router, validation exception handling |
| `routes.php` | HTTP routes and middleware (`auth` / `guest`) |
| `Http/controllers/` | Page and action controllers |
| `Http/Forms/` | Form validation (e.g. login, registration) |
| `Core/` | Router, container, DB, session, auth, middleware |
| `views/` | PHP templates |

## Features (high level)

- **Router** with GET/POST/PATCH/DELETE and optional middleware.
- **Auth**: register, log in, log out; session stores `email` and `id`.
- **Guest** routes redirect signed-in users; **auth** routes require a session.
- **Notes**: list (per user), show, create, edit, update, delete; body length validated server-side.
- **Validation errors**: thrown as `ValidationException`, flashed to the session, redirect back to the form (same pattern as login).

## Tests

```bash
composer install   # includes dev dependencies
vendor/bin/pest
```

## Deploying (Docker / Railway)

A `Dockerfile` is included: it installs production Composer dependencies, enables `pdo_mysql`, and runs PHP’s built-in server on **`$PORT`** with document root **`public/`** (suitable for demos and small traffic).

On [Railway](https://railway.app): create a project from this repo, add a **MySQL** service, link it so `MYSQL*` variables are available to the web service, run the SQL schema on that database, then deploy. See `Dockerfile` and `.dockerignore` for build details.

## Author

Abdul Halim — [ahr.web.pro@gmail.com](mailto:ahr.web.pro@gmail.com)
