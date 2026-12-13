# VoltCart – Smartphones & Laptops Store

Web E-commerce project of team **WEB_2627302_10**.

VoltCart is an online store for smartphones, laptops and accessories. Customers can browse and
filter products, check out as guests without an account, and registered members get a lower
member price. Administrators manage products, categories, orders, coupons and sales reports.

## Team

| Member | Role |
|---|---|
| Nguyễn Công Thành | Team leader, backend core |
| Nguyễn Minh Mẫn | Customer frontend (HTML/CSS) |
| Lương Nhất Khôi | Administrator area |
| Huỳnh Nhật Hòa | Reports, accounts, QA & documentation |

Student IDs and detailed responsibilities: [DOCUMENTATION/STUDENT_INFO.md](DOCUMENTATION/STUDENT_INFO.md).

## Tech stack

- PHP 8.2 or newer (tested on 8.3) + Laravel 11
- Hand-written HTML5 + CSS3 in Blade templates, vanilla JavaScript (`fetch`) for AJAX
- MySQL 8

## Features

**Guests and members**
- Home page, product list by category with search, filters and sorting, product page with images and specifications
- Member price shown everywhere once logged in (lower than the guest price)
- Cart with AJAX: add, change quantity, remove, stock check, coupon code
- Checkout for guests and members, shipping fee, simulated payment (cash on delivery or bank transfer), order confirmation
- Members: register, log in, profile, order history with the current status
- Guests: order lookup by order code and email (M-01)
- Members: chat with the shop (M-13)

**Administrators** (`/admin`)
- Dashboard: orders, revenue, customers, products, revenue of the last 7 days
- Revenue report for any date range, by day, week or month (completed orders only)
- Products with images, guest and member prices, stock and status; categories
- Orders: search, details, status changes; customers and account locking; coupons
- Products running low (M-03); chat inbox

**Security**: CSRF on every form, request limits on login, sign-up, coupon, order lookup and chat,
admin pages for administrators only, error pages without server details.

## Repository structure

```
VoltCart/
├── CODE/            Laravel application source code
├── DATABASE/        schema.sql, sample-database-data.sql, ERD
├── DATA/            sample product/category data (and CSV files if implemented)
├── DOCUMENTATION/   STUDENT_INFO.md, SETUP.md, TEST_CASES.xlsx, FINAL_REPORT.pdf, checkpoints
├── VIDEO/           DEMO_LINK.txt
└── README.md
```

## Where to find things

| I want to… | Open |
|---|---|
| Install and run the website | [DOCUMENTATION/SETUP.md](DOCUMENTATION/SETUP.md) |
| Put the website online (Railway) | [DOCUMENTATION/DEPLOY_RAILWAY.md](DOCUMENTATION/DEPLOY_RAILWAY.md) |
| See the features, actors and business rules | [DOCUMENTATION/analysis/BUSINESS_ANALYSIS.md](DOCUMENTATION/analysis/BUSINESS_ANALYSIS.md) |
| See the business diagrams (use case, order flow, ERD…) | [DOCUMENTATION/analysis/diagrams/](DOCUMENTATION/analysis/diagrams/) |
| Understand what each code folder is for | [DOCUMENTATION/guides/CODE_MAP.md](DOCUMENTATION/guides/CODE_MAP.md) |
| Add a new page or feature | [DOCUMENTATION/guides/HOW_TO_ADD_FEATURE.md](DOCUMENTATION/guides/HOW_TO_ADD_FEATURE.md) |
| Know who is in the team and who does what | [DOCUMENTATION/STUDENT_INFO.md](DOCUMENTATION/STUDENT_INFO.md) |
| Read the checkpoint reports | [DOCUMENTATION/checkpoints/](DOCUMENTATION/checkpoints/) |
| Read the final report | [DOCUMENTATION/FINAL_REPORT.pdf](DOCUMENTATION/FINAL_REPORT.pdf) |
| See the test cases | [DOCUMENTATION/TEST_CASES.xlsx](DOCUMENTATION/TEST_CASES.xlsx) |
| Watch the demo video | [VIDEO/DEMO_LINK.txt](VIDEO/DEMO_LINK.txt) |

## Code organisation

The application is split into three areas. Controllers, views and routes use the same area name.

| Area | For | Controllers | Views | Routes |
|---|---|---|---|---|
| Shop | Guests and members: home, products, search, cart, checkout, chat | `app/Http/Controllers/Shop` | `resources/views/shop` | `routes/shop.php` |
| Account | Members: register, login, profile, order history | `app/Http/Controllers/Account` | `resources/views/account` | `routes/account.php` |
| Admin | Administrators: products, orders, customers, coupons, reports | `app/Http/Controllers/Admin` | `resources/views/admin` | `routes/admin.php` |

Business rules (pricing, stock, coupons, order status) are written once in `app/Services`.

## Running the tests

```
cd CODE
php artisan test
```

The tests use a separate MySQL database, `voltcart_testing` (see `DOCUMENTATION/SETUP.md`).

## Workflow

- `main`: stable code, updated at each checkpoint (tags `cp2`, `v1.0`).
- `develop`: integration branch.
- `feature/<name>`: one branch per task (e.g. `feature/cart-ajax`), merged into `develop` via a pull request reviewed by another member.
- Each member commits their own work with their own GitHub account.
- Never commit `.env`, `vendor/` or `node_modules/`.
