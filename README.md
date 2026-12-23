# Help Desk

Help Desk is a Laravel 13 local service marketplace for customers, service providers, and administrators.

## Features

- Role-based customer, provider, and admin dashboards
- Service categories and marketplace search/filtering
- Customer requirement posting with secure image uploads
- Provider quotations and customer quotation acceptance
- Booking lifecycle and status history
- Razorpay test-mode order creation and server-side signature verification
- Support tickets and replies
- MySQL/MariaDB migrations and demo seed data
- Responsive Blade frontend

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- MySQL or MariaDB

## Installation

1. Copy `.env.example` to `.env`.
2. Create MySQL database `help_desk`.
3. Configure MySQL credentials in `.env`.
4. Run `composer install`.
5. Run `npm install`.
6. Run `php artisan key:generate`.
7. Run `php artisan migrate:fresh --seed`.
8. Run `npm run build`.
9. Run `php artisan serve`.

## Demo Accounts

All seeded demo accounts use password `password`.

- Admin: `admin@helpdesk.test`
- Customer: `customer@helpdesk.test`
- Provider: `provider@helpdesk.test`

## Razorpay Test Mode

Set test credentials in `.env`:

```env
RAZORPAY_KEY_ID=rzp_test_...
RAZORPAY_KEY_SECRET=...
PLATFORM_COMMISSION_PERCENT=10
```

Payment success is accepted only after server-side HMAC signature verification and a Razorpay API check confirms the payment is captured for the expected order, amount, and currency.

## Testing

```bash
php artisan test
php artisan route:list
php artisan view:cache
npm run build
```

## Deployment

- Set `APP_ENV=production`, `APP_DEBUG=false`, and a secure `APP_URL`.
- Configure production database credentials and persistent storage.
- Run `php artisan migrate --force`.
- Run `php artisan config:cache route:cache view:cache`.
- Configure HTTPS, SMTP, queues, and Razorpay webhooks as needed.

## Render deployment

Render does not provide a native Laravel runtime, so deploy this project as a Docker web service. The repository must include `Dockerfile` and `.dockerignore`; select **Docker** as the environment and leave the build and start commands empty. The Docker image builds frontend assets, installs production Composer dependencies, and runs migrations when the service starts.

Render does not provide MySQL for this service. Set `DB_CONNECTION=mysql` and the `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values for an external MySQL server that allows connections from Render. Also set a unique `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, and the service's `APP_URL`. Never import the local `.env` file.

Generate a deployment key locally with `php artisan key:generate --show`, then set the complete `base64:...` value as the Render `APP_KEY` environment variable. Store the same key across deploys to keep encrypted sessions and cookies valid.

Render's free service filesystem is ephemeral, so uploaded files are not durable across redeploys or restarts. Use persistent object storage for user uploads before relying on them in production.

## InfinityFree deployment notes

InfinityFree advertises PHP 8.4 and MySQL on its free plan. This project's locked dependencies require PHP 8.4.1 or newer, so confirm the selected PHP patch version in the control panel before uploading. The free-host feature list does not guarantee Laravel/Artisan shell access; verify that first, since migrations and cache commands need a PHP CLI.

If the account supports the required PHP version and file layout:

1. Create a hosting account/site and a MySQL database in the control panel. Keep the database host, name, username, and password private.
2. Build production assets locally with `npm run build`.
3. Prepare the Composer dependencies locally with `composer install --no-dev --optimize-autoloader`; upload the resulting `vendor` directory with the application.
4. Upload the Laravel project files to `htdocs`, but do not upload the local `.env`, `.git`, `node_modules`, or test files.
5. Copy `deploy/infinityfree-root.htaccess` to `htdocs/.htaccess`. Keep Laravel's existing `public/.htaccess` and `public/index.php`.
6. Create a production `.env` on the host. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `APP_KEY`, MySQL values, and any payment credentials. Never reuse the local `.env`.
7. Run migrations using the hosting terminal if available. If there is no terminal/Artisan access, stop before taking the site live; the database schema must be imported safely through phpMyAdmin first.
8. Test registration, login, file uploads, and the requirement-to-booking flow on the hosted URL before sharing it.

This hosting template has not been tested against an InfinityFree account. Do not upload until the account confirms the required PHP version, writable Laravel storage/cache directories, and a safe way to run/import migrations.
"# helpdesk" 
