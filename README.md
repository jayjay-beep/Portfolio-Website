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

The six seeded projects are fictional sample concepts. Place personal photos in `public/images/` using the filenames documented in `public/images/README.md`. The old plain-PHP copy has been removed; portfolio pages are Laravel Blade views in `resources/views/pages/`.
