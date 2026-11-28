# Otlob Online

An online store written in plain PHP and MySQL (2018–2019). It has a customer-facing shop with accounts, cart and orders, an admin panel for managing the catalogue and orders, and a "coming soon" countdown landing page.

## Built on

- **Storefront:** the "OurStore" multipurpose eCommerce Bootstrap HTML template (third-party; its documentation is in `beta/documentation/`)
- **Admin panel:** [AdminLTE](https://adminlte.io) 2.4 (MIT, © Almsaeed Studio), in `beta/admin/`, with its front-end libraries installed by Bower
- **Landing page:** an "App Launch Countdown Widget" HTML template, with Moment.js and Moment Timezone

The custom PHP application and MySQL schema that turn these templates into a working store were developed by Mohamad Kabalan. The storefront, admin panel and landing page use the third-party templates listed above.

## What it contains

**Storefront (`beta/`)**
- Product listing, product detail, brand carousel, slider and blog/gallery pages fed from MySQL
- Customer sign-up and login (`login.php`), "My orders" page and header mini cart
- Add to order / remove from order (`AddToOrder.php`, `deleteItemFromOrder.php`)
- Contact form (`contact-us.php` → `mail.php`)

**Admin (`beta/admin/`)**
- Admin login
- CRUD pages for items, categories and sub-categories, brands, slider banners and clients
- Order list, status changes and order deletion

**Database (`database/schema.sql`)**
- MySQL schema for items (with images, colours, sizes, reviews, offers), categories, brands, banners, clients, orders and order items, posts, comments, maintenance requests, users and roles, plus a `rate_limits` table for login and form throttling

**Landing page (root `index.html`)**
- Countdown timer page announcing the launch

## Stack

PHP 8.2+ (mysqli, mbstring), MySQL 5.7+ or MariaDB 10.3+, jQuery, Bootstrap 3, AdminLTE 2. PHPUnit for tests.

## Running locally

1. Install the tools: PHP 8.2+ with the `mysqli` and `mbstring` extensions, Composer, Node.js (for `npx`) and MySQL or MariaDB.
2. Install dependencies:
   ```sh
   composer install                      # PHPUnit (dev only)
   (cd beta/admin && npx bower install)  # admin panel front-end libraries into beta/admin/bower_components/
   ```
3. Create a database, import `database/schema.sql` (tables only, no data) and create an admin user. The script asks for the password, which is stored hashed:
   ```sh
   mysql -u root -p -e 'CREATE DATABASE otlobOnline CHARACTER SET utf8mb4'
   mysql -u root -p otlobOnline < database/schema.sql
   php scripts/create-admin.php you@example.com "First" "Last"
   ```
4. Copy `.env.example` to `.env` in the project root and fill in the database login, the contact-form addresses and the Maps key. `.env` is git-ignored, and `.htaccess` stops the web server from serving it.
5. Serve the repository root with a PHP-enabled web server. With PHP's built-in server, use the router so the `.htaccess` rules and 404s apply:
   ```sh
   php -S localhost:8000 scripts/dev-router.php
   ```
   Open `/beta/` for the store and `/beta/admin/` for the admin panel. Under Apache, `AllowOverride All` (or at least `FileInfo AuthConfig Limit Options`) is needed for the `.htaccess` files.

## Tests

```sh
composer test        # unit tests; integration tests are skipped without the settings below
composer lint        # php -l on every project PHP file
```

The integration tests drive the real pages over HTTP and check the database. They **drop and recreate every table** in the test database, so give them a database of their own. Start the app against that database, then run PHPUnit with the same settings:

```sh
DB_DATABASE=otlob_test DB_USERNAME=... DB_PASSWORD=... php -S 127.0.0.1:8765 scripts/dev-router.php &
TEST_BASE_URL=http://127.0.0.1:8765 TEST_DB_HOST=127.0.0.1 TEST_DB_PORT=3306 \
TEST_DB_DATABASE=otlob_test TEST_DB_USERNAME=... TEST_DB_PASSWORD=... vendor/bin/phpunit
```

## Security notes

- Every admin page and endpoint goes through `beta/admin/auth.php`. Pages redirect to the login form, and AJAX endpoints answer 401.
- State-changing requests must be POST and carry the session's CSRF token, as a `_token` form field or an `X-CSRF-Token` header. The pages set the header on every jQuery request through `csrf_script()`.
- All SQL uses prepared statements (`db_query()` in `beta/app.php`). Inline admin edits are limited to the fields listed in `beta/admin/editable_fields.php`.
- Uploads must be real JPEG/PNG/GIF/WebP images up to 5 MB. They get random names in fixed folders under `beta/admin/images/`, and that folder's `.htaccess` stops anything there from running as code.
- Passwords are hashed with `password_hash()`. Admin and customer logins, sign-up, the email-exists check and the contact form are rate limited per IP (and per account for logins).
- Customer accounts created before hashing was introduced cannot log in until their password is reset.

## Structure

```
index.html, js/, css/      Countdown landing page
beta/                      Storefront PHP pages and template assets
beta/app.php               Bootstrap: settings, DB, session, CSRF, escaping, uploads, rate limits
beta/env.php               Loads settings from .env
beta/admin/                Admin panel (AdminLTE + PHP CRUD pages and AJAX endpoints)
beta/admin/auth.php        Admin access checks
beta/admin/dist/js/        Admin page scripts (categories, items, orders, ...)
database/schema.sql        MySQL schema (structure only)
scripts/create-admin.php   Create or reset an admin user
scripts/dev-router.php     Router for `php -S` that mirrors the .htaccess rules
tests/                     PHPUnit unit and HTTP integration tests
```
