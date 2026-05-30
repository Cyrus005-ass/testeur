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
3. Update environment variables or edit the defaults in [includes/config.php](includes/config.php).
4. Install dependencies with `composer install`.
5. Serve the app from your web root or run `php -S 127.0.0.1:8088 -t .`.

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

## Notes

- The landing page is available without a database connection.
- Authenticated areas require PostgreSQL to be configured correctly.
- PDF export requires the installed Composer dependencies already included through `composer.lock` and `vendor/` once installed.
- Email notifications only work after SMTP credentials are configured.

## French note

Le projet est concu pour une presentation SaaS professionnelle, sans style gadget, avec une experience bilingue FR/EN sur les textes principaux et une base propre pour le deploiement.
