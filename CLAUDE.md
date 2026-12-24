# Rent a Car Gashi

## Project overview

This is a Laravel 12 / PHP 8.4 rent-a-car application. The interface is in Albanian.
It includes a public vehicle catalog and booking flow, customer authentication, an
admin dashboard, vehicle and booking management, and JSON vehicle endpoints.

## Local development

- Start the app from this directory with `php artisan serve --host=127.0.0.1 --port=8080`.
- Open `http://127.0.0.1:8080`.
- Run migrations and demo data with `php artisan migrate:fresh --seed`.
- Run the automated suite with `php artisan test`.
- Clear compiled Blade views with `php artisan view:clear`.

The default development database is SQLite. MySQL setup notes are in
`database/mysql-setup.sql` and `.env.mysql.example`.

## Main paths

- `routes/web.php`: public, admin, authentication, and API routes
- `app/Http/Controllers`: request handling and validation
- `app/Models`: Eloquent models and relationships
- `database/migrations`: schema definitions
- `resources/views`: Blade templates
- `public/css/app.css` and `public/js/app.js`: application styles and behavior
- `tests/Feature`: application behavior tests
- `documentation`: technical report, diagrams, and screenshots

## Working guidelines

- Preserve the Albanian user interface and existing Laravel patterns.
- Validate all user input server-side; keep admin mutations behind authentication
  and the `admin` middleware.
- Never put API keys, passwords, or other secrets in tracked files. Use `.env`.
- Do not run destructive migrations against data the user needs. Confirm before
  changing or deleting production data.
- After application changes, run the focused relevant tests; run `php artisan test`
  for broader changes.
