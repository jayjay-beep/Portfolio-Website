# GOODCUTS — Laravel portfolio

## Run locally

The Laravel application now lives directly in this folder. Start MySQL in Laragon, verify `.env` has the Laragon MySQL settings (`portfolio_website`, `root`, usually blank password), then run these commands here:

```sh
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Routes are `/`, `/work`, `/work/{slug}`, `/about`, and `/contact`. Contact inquiries are stored in `contact_messages`; projects are loaded from `portfolio_projects`.

The two seeded projects are sample concepts. Place personal photos in `public/images/` using the filenames documented in `public/images/README.md`. The old plain-PHP copy has been removed; portfolio pages are Laravel Blade views in `resources/views/pages/`.

## Production deployment

This application does not assume a hosting provider. Use a host that supports PHP 8.3 or newer, Composer, Node.js 22 or newer for asset builds, and the PHP extensions required by Laravel (including `pdo_mysql` for MySQL or `pdo_sqlite` for SQLite). Configure the web server document root to `public/`; never expose the repository root. Persist writable `storage/` and `bootstrap/cache/` directories.

Before deploying, configure the production environment outside source control:

- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the HTTPS site URL, and generate a unique `APP_KEY` with `php artisan key:generate` on the host. Keep the key stable across deployments and backups.
- Configure a production database and credentials. The included migrations create the project, contact-message, cache, session, and queue tables. Back up the database before applying migrations.
- Use HTTPS and set `SESSION_SECURE_COOKIE=true`. Keep `.env` private and grant the application write access only to the required storage/cache directories.
- Configure production logging and a real mail transport if you later add outbound notifications. Contact form submissions currently persist in `contact_messages`; they do not send email.

Build and activate a release from the application root:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan migrate --force
php artisan optimize
```

Do not run the demo seeder in production unless its sample portfolio projects are wanted. Confirm the deployment with `php artisan about`, `php artisan route:list`, and the `/up` health endpoint. Run `php artisan optimize:clear` when rolling back or diagnosing stale cached configuration/routes.
