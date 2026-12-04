# Product stock list

A single page for keeping track of products. A small form takes a product name,
the quantity in stock and the price per item. Submitting the form adds a row to the
table underneath it without reloading the page, and every row can be edited in place.

The submitted products are stored as JSON in `storage/app/data/products.json`. The
default Laravel tables are still part of the project, so run the migrations once
before using the app (see below).

## Requirements

PHP 8.2 or newer with the usual Laravel extensions.

## Installing

The `vendor` folder and the `.env` file are included, so the app can be started
straight away. Run the migrations first, then start the server:

```
php artisan migrate
php artisan serve
```

Then open http://127.0.0.1:8000 in a browser.

If the app is served from a web root, point it at the `public` folder. Make sure
the web server can write to `storage` and `bootstrap/cache`.

If you prefer a fresh install instead of the bundled vendor folder:

```
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
