# REM Invest — Setup & Deployment

## Prerequisites

- PHP 8.4+
- Composer
- SQLite (bundled with PHP)

## Local Setup

```bash
cd rem-group
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=InvestSeeder
php artisan serve
```

Portal is available at: `http://127.0.0.1:8000/{locale}/invest/`

Supported locales: `mk` (default), `en`

## Demo Credentials

| Role     | Email                | Password  |
|----------|----------------------|-----------|
| Admin    | admin@rem.mk         | password  |
| Investor | marko.demo@rem.mk    | password  |
| Investor | elena.demo@rem.mk    | password  |
| Investor | demo.b@rem.mk        | password  |

## Key Files

| Path | Purpose |
|------|---------|
| `routes/web.php` | All invest routes under `{locale}/invest/` |
| `app/Http/Middleware/InvestAuth.php` | Investor/admin auth gate |
| `app/Http/Middleware/AdminOnly.php` | Admin-only gate |
| `database/seeders/InvestSeeder.php` | Demo data |
| `public/css/invest/` | Portal CSS (tokens, base, layout) |
| `public/js/invest/plan.js` | Plan builder JS |
| `lang/mk/invest.php` | Macedonian translations |
| `lang/en/invest.php` | English translations |

## Production Deployment

1. Set `APP_ENV=production`, `APP_DEBUG=false` in `.env`
2. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`
3. Point web server document root to `public/`
4. Ensure `storage/` and `bootstrap/cache/` are writable
5. SQLite DB lives at `database/database.sqlite` — back it up regularly
