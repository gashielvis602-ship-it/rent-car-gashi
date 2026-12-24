# Rent a Car Gashi

Aplikacion Full-Stack për menaxhimin e flotës, rezervimeve dhe klientëve.

## Teknologjitë

- Laravel 12 dhe PHP 8.4
- HTML5, CSS3 dhe JavaScript
- SQLite për zhvillim lokal
- REST API në format JSON
- Eloquent ORM dhe migrations

## Nisja

1. `php artisan migrate:fresh --seed`
2. `php artisan serve --host=127.0.0.1 --port=8080`
3. Hapni `http://127.0.0.1:8080`

## Kredencialet demo

- Administratori: `admin@gashi.rent`
- Fjalëkalimi: `admin123`

## Konfigurimi MySQL

Në `.env` mund të ndryshohen:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rent_a_car_gashi
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Pastaj ekzekutoni `php artisan migrate:fresh --seed`.

## Siguria

- Fjalëkalimet ruhen me hash
- CSRF protection aktiv
- Role-based authorization për zonën administrative
- Validim server-side për formularë dhe API

## API

- `GET /api/vehicles`
- `GET /api/vehicles/{vehicle}`
- `POST /api/vehicles` (admin)
- `PUT /api/vehicles/{vehicle}` (admin)
- `DELETE /api/vehicles/{vehicle}` (admin)

## MySQL

1. Start MySQL 8.4.
2. Run `database/mysql-setup.sql` from a MySQL administrative account.
3. Copy `.env.mysql.example` values into `.env` and replace the password.
4. Run `php artisan migrate:fresh --seed`.

## Testimi

Ekzekutoni `php artisan test` për testet e login-it, autorizimit, API-së dhe rezervimeve.
