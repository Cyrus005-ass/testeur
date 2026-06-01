# Forge

Forge is a premium SaaS-style feedback collection platform built with PHP 8+, PostgreSQL, Tailwind CSS, vanilla JavaScript, HTML5, and CSS3.

## Features

- Premium landing page with dark and light mode
- Secure register and login flow using PHP sessions and `password_hash()`
- Dashboard with statistics, recent campaigns, and feedback summaries
- Campaign creation with project name, description, demo URL, cover image, and link lifetime
- Temporary review links that expire after time limit or after a single submission
- Split-screen tester portal for structured feedback collection
- PostgreSQL storage for users, campaigns, invitations, and feedback
- PDF report export using `dompdf`
- Email notification support using `PHPMailer`
- Prepared statements, CSRF protection, input validation, sanitized output, and token validation

## Quick setup

1. Create a PostgreSQL database named `proofloop`.
2. Import the schema from [database/schema.sql](database/schema.sql).
3. Copy [.env.example](.env.example) into your server environment values or export the same variables manually.
4. Install dependencies with `composer install`.
5. Serve the app from your web root or run `php -S 127.0.0.1:8088 -t .`.

The application reads server environment variables with `getenv()`. It does not automatically parse a local `.env` file unless your web server or hosting layer loads it.

## Default configuration values

You can override these using server environment variables:

- `APP_URL`
- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `MAIL_HOST`
- `MAIL_PORT`
- `MAIL_USER`
- `MAIL_PASS`
- `MAIL_FROM`
- `MAIL_FROM_NAME`
- `MAIL_ENCRYPTION`
- `LOGIN_MAX_ATTEMPTS`
- `LOGIN_DECAY_SECONDS`
- `MOCK_AUTH_ENABLED`
- `MOCK_USER_EMAIL`
- `MOCK_USER_PASSWORD`

When `APP_ENV=production`, `APP_URL` must be set to a valid `http` or `https` URL.

## Local demo account

When `APP_ENV=local`, the app enables a mock account by default so you can explore the dashboard without PostgreSQL:

- Email: `demo@forge.test`
- Password: `password123`

Set `MOCK_AUTH_ENABLED=false` when you want registration and login to use only the configured PostgreSQL database.

## Smoke checks

Run the lightweight PHP checks with:

```bash
composer smoke
```

After PostgreSQL is configured and [database/schema.sql](database/schema.sql) has been imported, run:

```bash
composer smoke:db
```

## Notes

- The landing page is available without a database connection.
- Authenticated areas require PostgreSQL to be configured correctly.
- PDF export requires the installed Composer dependencies already included through `composer.lock` and `vendor/` once installed.
- Email notifications only work after SMTP credentials are configured.

## French note

Le projet est concu pour une presentation SaaS professionnelle, sans style gadget, avec une experience bilingue FR/EN sur les textes principaux et une base propre pour le deploiement.
