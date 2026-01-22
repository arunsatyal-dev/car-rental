# Bean & Bloom Coffee (Laravel + MySQL + Tailwind)

Modern, cozy coffee shop experience built on Laravel 12, MySQL, Blade, and Tailwind CSS v4. Includes public site, mock checkout with cart + pickup times, contact logging with email stub, and simple admin for menu + contact submissions.

## Stack
- Laravel 12 (PHP 8.2+), MySQL 8
- Tailwind CSS v4 + Vite
- Blade components for Navbar, Footer, Button, Card, Modal, FormField, Toast
- Session-based admin guard (separate `admins` table), Mailer defaults to log

## Features
- Home, Menu (search + dietary filter + detail modal), Order (cart, quantity controls, pickup time, mock checkout), Locations & Hours (map embed + holiday notice), Contact (saves to DB + emails via configured mailer or logs).
- Admin login + CRUD for menu items (featured/active toggles, dietary tags, images) and view/resolve contact submissions.
- Seed data for categories, menu items, and admin user; theme tuned for “modern cozy, premium, warm” with focus + hover states and mobile-first layout.

## Setup
Requirements: PHP 8.2+, Composer, Node 18+, MySQL 8. (Optional: Docker + Sail for MySQL/Redis/Mailpit in `compose.yaml`.)

1) Copy env and set DB creds:
```bash
cp .env.example .env
# update DB_* for your MySQL; default user/password: root/password, DB: bean_bloom
```
2) Install backend deps & app key:
```bash
composer install
php artisan key:generate
```
3) Migrate & seed (categories, menu, admin user):
```bash
php artisan migrate --seed
```
4) Frontend deps and dev server:
```bash
npm install
npm run dev   # Vite
php artisan serve
# App at http://localhost:8000 (Vite at 5173)
```
Production build: `npm run build`.

Sail/Docker option:
```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install && ./vendor/bin/sail npm run dev
```

## Admin access
- URL: `/admin/login`
- Demo creds: `admin@beanbloom.com` / `brewstrong`

## Checkout & email notes
- Checkout is mocked (no Stripe); orders + order items stored with status `paid`.
- Emails use `MAIL_MAILER=log` by default; configure SMTP or use Mailpit from Sail. Contact form always saves to DB.

## Smoke tests
- Add items to cart on `/order`, adjust quantities, submit with pickup time; confirm toast and order stored in DB.
- Use `/contact` to submit a message; see it logged in DB and listed under Admin > Contact submissions; toggle resolved.
- Admin > Menu: create/edit/delete an item, mark featured/active, verify it appears/vanishes on Menu/Order pages.

## Assumptions
- Single Sydney location; timezone set to `Australia/Sydney`.
- MySQL available locally (or via Sail). Payments are simulated; no PCI/Stripe keys needed.
- Mailer may be log-only in local dev; acceptable fallback per requirements.

## Screenshots (manual)
Run `php artisan serve` + `npm run dev`, open `http://localhost:8000`, and use your OS screenshot tool (e.g., `screencapture -i screenshot.png` on macOS).
