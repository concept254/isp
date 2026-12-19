# ISP Technologies SA - Laravel 13 + Vue + Tailwind

This folder is an **overlay**: copy it over a fresh Laravel 13 install.

## Local (Herd, SQLite)
```bash
composer create-project laravel/laravel isptech "^13.0"
cp -R /path/to/this-overlay/. isptech/      # overwrite when asked
cd isptech
composer install
# merge .env.example into .env (use DB_CONNECTION=sqlite locally)
php artisan key:generate
php artisan migrate --seed
npm install && npm run dev          # or: npm run build
```
Visit the Herd URL. Admin: `/admin` with ADMIN_EMAIL / ADMIN_PASSWORD from `.env`.

## Shared host (PHP 8.3 + MySQL)
1. Create the DB and user in cPanel; fill `.env` (APP_ENV=production, APP_DEBUG=false, DB_*, MAIL_*).
2. Upload the project (SSH/Git), run `composer install --no-dev --optimize-autoloader`.
3. `php artisan key:generate && php artisan migrate --seed --force`
4. Build assets locally (`npm run build`) and upload `public/build`, or build on the host if Node exists.
5. Point the domain document root at `public/`. Make `storage`, `bootstrap/cache` and `public/uploads` writable (755/775).
6. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
7. Log in as admin and change the password at once.

## Header images
Admin > Content > **Page Header Images**: one row per page type (About, Services, Shop, News, Contact, Account, Login pages, Errors...).
Upload an image, set a custom title/intro (static pages only) and the overlay darkness. Service, product and article
pages use their own image first, then the page-type default. Any image that is empty or fails to load falls back to
generated on-brand artwork, site-wide.

## Notes
- Prices in the shop seed are indicative; replace in Admin > Products. Social links are placeholders (Admin > Settings).
- Payments: `app/Payments/PaymentGateway.php` + `config/shop.php` are the extension point for a future gateway.
