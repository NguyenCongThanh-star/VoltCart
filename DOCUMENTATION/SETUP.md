# Setup Instructions

## Requirements

- PHP 8.2+ (tested with PHP 8.3)
- Composer 2
- MySQL 8
- Git

Recommended on Windows: [Laragon](https://laragon.org/) (includes PHP, Composer and MySQL).
Start Laragon and click **Start All** so that MySQL is running, then use the Laragon terminal
(**Menu → Terminal**) for the commands below.

## Steps

1. Clone the repository and open the `CODE` folder:

   ```bash
   git clone https://github.com/NguyenCongThanh-star/VoltCart.git
   cd VoltCart/CODE
   ```

2. Install the PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and the application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create an empty MySQL database named `voltcart` (HeidiSQL in Laragon, or the command below).
   The default `.env` uses user `root` with an empty password, which matches Laragon;
   change `DB_USERNAME` / `DB_PASSWORD` in `.env` if your MySQL is different.

   ```bash
   mysql -u root -e "CREATE DATABASE voltcart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

5. Create the tables and load sample data (this also creates the `public/storage` link automatically if needed):

   ```bash
   php artisan migrate:fresh --seed
   ```

   If images do not show on Windows, run `php artisan storage:link` once in `CODE/`.
   You can also import `DATABASE/sample-database-data.sql` directly into the `voltcart` database.

6. Start the application and open http://127.0.0.1:8000:

   ```bash
   php artisan serve
   ```

No Node.js or npm build step is needed: the CSS and JavaScript are hand-written files in
`CODE/public`.

## After pulling new code

```bash
composer install
php artisan migrate:fresh --seed
```

Since week 7 the site is in Vietnamese: set `APP_LOCALE=vi` in your own `.env` (it is already in `.env.example`),
otherwise the default form errors stay in English.

For the demo and for any shared server, set `APP_DEBUG=false` in `.env`: a server error then shows the plain
"Đã có lỗi xảy ra" page instead of the code, the SQL and the settings.

## Running the tests

The tests use their own database, `voltcart_testing` (set in `CODE/phpunit.xml`), and rebuild it
on every run, so your `voltcart` data is never touched. Create it once, then run the tests:

```bash
mysql -u root -e "CREATE DATABASE voltcart_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

```bash
php artisan config:clear
php artisan test
```

`config:clear` matters: with a cached config the test settings are ignored and the tests would
rebuild the `voltcart` database instead.

## Test accounts

Seeded passwords follow the site password rules (8–64 characters, upper-case, lower-case, number, symbol, and no common weak words).

| Role | Full name | Email | Password |
|---|---|---|---|
| **Administrator** | Admin VoltCart | `admin@voltcart.vn` | `Sgn#Tech2026!` |
| Member | Huỳnh Nhật Hòa | `hoa.member@example.com` | `Hoa#Dev2026!` |
| Member | Nguyễn Công Thành | `thanh.member@example.com` | `Thanh#Lead2026!` |
| Member | Lê Hoàng Nam | `nam.le@example.com` | `Nam#Buy2026!` |
| Member | Phạm Gia Huy | `huy.pham@example.com` | `Huy#Shop2026!` |

## Sample coupon

| Code | Discount | Minimum subtotal | Status |
|---|---|---|---|
| `VOLT200K` | 200,000 VND | 3,000,000 VND | Active |
