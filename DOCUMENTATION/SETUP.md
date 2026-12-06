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

5. Link the public storage folder (used for product images):

   ```bash
   php artisan storage:link
   ```

6. Create the tables and load the sample data (3 categories, 16 brands, 40 products with images and specifications, 5 accounts, and coupon `VOLT200K`):

   ```bash
   php artisan migrate:fresh --seed
   ```

   *(Alternatively, import `DATABASE/sample-database-data.sql` directly into the `voltcart` database.)*

7. Start the application and open http://127.0.0.1:8000:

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

## Test accounts

All seeded passwords comply with the site password policy (8–64 characters, upper-case, lower-case, number, symbol, and no common weak words).

| Role | Full name | Email | Password |
|---|---|---|---|
| **Administrator** | Admin VoltCart | `admin@voltcart.vn` | `Sgn#Tech2026!` |
| Member | Huỳnh Nhật Hòa | `bitmap1701@gmail.com` | `Hoa#Dev2026!` |
| Member | Nguyễn Công Thành | `congthanhthcs@gmail.com` | `Thanh#Lead2026!` |
| Member | Lê Hoàng Nam | `nam.le@gmail.com` | `Nam#Buy2026!` |
| Member | Phạm Gia Huy | `huy.pham@gmail.com` | `Huy#Shop2026!` |

## Sample coupon

| Code | Discount | Minimum subtotal | Status |
|---|---|---|---|
| `VOLT200K` | 200,000 VND | 3,000,000 VND | Active |
