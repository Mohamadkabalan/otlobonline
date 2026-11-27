# Otlob Online

An online store written in plain PHP and MySQL (2018–2019). It has a customer-facing shop with accounts, cart and orders, an admin panel for managing the catalogue and orders, and a "coming soon" countdown landing page.

## Built on

- **Storefront:** the "OurStore" multipurpose eCommerce Bootstrap HTML template (third-party; its documentation is in `beta/documentation/`)
- **Admin panel:** [AdminLTE](https://adminlte.io) (MIT, © Almsaeed Studio), in `beta/admin/` with its Bower components and plugins
- **Landing page:** an "App Launch Countdown Widget" HTML template, with Moment.js and Moment Timezone

The custom work is the PHP pages and MySQL schema that turn these templates into a working store.

## What it contains

**Storefront (`beta/`)**
- Product listing, product detail, brand carousel, slider and blog/gallery pages fed from MySQL
- Customer sign-up and login (`login.php`), "My account" and "My orders" pages
- Add to order / remove from order (`AddToOrder.php`, `deleteItemFromOrder.php`), shopping cart and order fetch endpoints
- Contact form (`mail.php`)

**Admin (`beta/admin/`)**
- Admin login
- CRUD pages for items, categories and sub-categories, brands, banners and clients
- Order list and order deletion

**Database (`database/schema.sql`)**
- MySQL schema for items (with images, colours, sizes, reviews, offers), categories, brands, banners, clients, orders and order items, posts, comments, maintenance requests, users and roles

**Landing page (root `index.html`)**
- Countdown timer page announcing the launch

## Stack

PHP (mysqli), MySQL/MariaDB, jQuery, Bootstrap, AdminLTE.

## Running locally

1. Create a MySQL database and import the structure from `database/schema.sql` (tables only, no data).
2. Copy `.env.example` to `.env` in the project root and fill in the database login and API keys. `.env` is git-ignored, and `.htaccess` stops the web server from serving it.
3. Serve the repository with a PHP-enabled web server (for example `php -S localhost:8000`) and open `/beta/` for the store or `/beta/admin/` for the admin panel.

## Structure

```
index.html, js/, css/    Countdown landing page
beta/                    Storefront PHP pages and template assets
beta/admin/              Admin panel (AdminLTE + PHP CRUD pages)
beta/env.php             Loads settings from .env
database/schema.sql      MySQL schema (structure only)
```
