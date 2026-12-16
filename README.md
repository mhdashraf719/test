# Nicky Collections by Nimzana — demo store

A small e-commerce storefront built with **CodeIgniter 4.7.7** (PHP 8.2) and **SQLite**.
It sells sample South Asian boutique pieces: kurtas, dresses, bags and jewellery.

> **Demo only.** Checkout does not take real payment and sends no email. Placing an order saves it in the local database and shows a confirmation page.

## What it does

- Home page with hero, featured pieces, categories and brand story.
- Shop page with category filter, search and sorting.
- Product page with details, stock state, quantity picker and related pieces.
- Session shopping bag: add, update quantity, remove, stock and per-line limits.
- Checkout with validation, standard/express shipping, free standard shipping over $150.00, and a saved order.
- Order confirmation page (`/order/NC-YYMMDD-XXXXXX`).
- Help pages: Shipping & Returns, Size Guide. Custom 404 page.
- CSRF protection on every POST form.

## Requirements

- PHP 8.2+ with `intl`, `mbstring`, `pdo_sqlite` and `sqlite3` extensions.
- Composer (only needed to reinstall dependencies).

## Run it

From the project folder:

```bash
php spark migrate
php spark db:seed ProductSeeder
php spark serve --host 127.0.0.1 --port 8080
```

Then open <http://127.0.0.1:8080>.

The SQLite database file is `writable/nicky_store.sqlite`. Delete it and run the two commands again for a fresh start.

If you change the host or port, also change `app.baseURL` in `.env`.

## Reset sample data

```bash
php spark db:seed ProductSeeder
```

This replaces the 10 sample products (stock is reset). Orders stay in the database unless you delete the SQLite file.

## Where things live

| Path | Purpose |
| --- | --- |
| `app/Config/Store.php` | Brand name, currency, shipping methods, categories, countries |
| `app/Config/Routes.php` | All store routes and the 404 override |
| `app/Controllers/` | `Shop`, `Cart`, `Checkout`, `Pages` |
| `app/Libraries/ShoppingCart.php` | Session cart logic |
| `app/Database/Migrations/` | `products`, `orders`, `order_items` tables |
| `app/Database/Seeds/ProductSeeder.php` | 10 sample products |
| `app/Views/` | Layout, pages and partials |
| `public/assets/css/store.css` | All styles |
| `public/assets/js/store.js` | Menu, search, toast, quantity controls, checkout totals, scroll reveal |
| `public/assets/images/` | Product, hero and story photos |

## Sample photos

Photos are stock images from Unsplash and Pexels, stored locally in `public/assets/images/`.
They are placeholders for the demo. Replace them with your own product photos before any real use.
