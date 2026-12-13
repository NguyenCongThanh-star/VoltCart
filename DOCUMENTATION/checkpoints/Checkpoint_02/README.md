# Checkpoint 02 — Session 06: Working Core Flow

Team WEB_2627302_10 · VoltCart – Smartphones & Laptops Store
Repository: https://github.com/NguyenCongThanh-star/VoltCart

| File | Content |
|---|---|
| [`FUNCTIONAL_REQUIREMENTS.md`](FUNCTIONAL_REQUIREMENTS.md) | Final functional requirements, business rules and main user flows |
| [`PROGRESS_NOTE.md`](PROGRESS_NOTE.md) | Completed work, current problems and next tasks |
| [`DEMO_SCRIPT.md`](DEMO_SCRIPT.md) | Who presents and demonstrates what at session 06 |
| [`../../TEST_CASES.xlsx`](../../TEST_CASES.xlsx) | QA test cases (10 required columns, 55 test cases: core flows plus order lookup, chat, security and reports (week 7)) |
| [`../../analysis/diagrams/use-case/UC-overview.pdf`](../../analysis/diagrams/use-case/UC-overview.pdf) | Use case diagram |
| [`../../analysis/diagrams/`](../../analysis/diagrams/) | Activity, sequence and order-status diagrams of the main flows |
| [`../../../DATABASE/ERD.md`](../../../DATABASE/ERD.md), [`ERD-database.pdf`](../../analysis/diagrams/erd/ERD-database.pdf) | Database design and ERD |
| [`../../../DATABASE/schema.sql`](../../../DATABASE/schema.sql) | Database script (Laravel migrations in `CODE/database/migrations`) |
| [`../../../DATABASE/sample-database-data.sql`](../../../DATABASE/sample-database-data.sql) | SQL dump with 40 sample products, 16 brands, 5 accounts and `VOLT200K` |

## Checkpoint 02 requirements

Status on 06/12/2026. **Update this table on the day before session 06.**
✅ done and in the repository · 🟡 partly done · ❌ not started

| # | Requirement (assignment section 7) | Status | Where / what is missing | Owner |
|---|---|---|---|---|
| 1 | Product browsing connected to the database | 🟡 | Backend done: `ProductController`, `HomeController` (search, filters, sort, paging, guest/member price). Views still show fixed sample products; product detail view missing | Thành ✅ · Mẫn |
| 2 | Guest purchase flow: browsing → cart → basic checkout | 🟡 | Backend done and tested: `CartService`, `CouponService`, `OrderService`, cart JSON API, checkout. Cart, checkout and confirmation views missing | Thành ✅ · Mẫn |
| 3 | Basic customer login and member price rule | 🟡 | Register, login, logout, password rules, locked accounts, guest-cart merge and `PricingService` done. Login and register views missing | Thành ✅ · Mẫn |
| 4 | Admin area: product/category management and basic order management | ❌ | Admin routes protected by `auth` + `admin` middleware; `OrderService::changeStatus()` ready. Admin pages not started | Khôi |
| 5 | Final functional requirements, use case / user flow, initial database design with ERD | ✅ | This folder, `DOCUMENTATION/analysis/diagrams/`, `DATABASE/ERD.md` | Thành ✅ · Hòa ✅ |
| 6 | Basic UI prototype or initial screens for customer and admin flows | 🟡 | Customer: layout, home and product list screens (responsive). Admin screens missing | Mẫn · Khôi |
| 7 | Database scripts or migrations, and sample data | ✅ | 13 migrations, `schema.sql`, 5 seeders (`User`, `Category`, `Brand`, `Product`, `Coupon`), 40 products with images and specs, `sample-database-data.sql`, and test accounts in `SETUP.md` | Thành ✅ · Hòa ✅ |
| 8 | At least one asynchronous interaction and the current responsive UI | 🟡 | Cart and coupon JSON API ready for `fetch`; JavaScript not written yet. CSS has mobile layouts | Thành ✅ · Mẫn |
| 9 | Short progress note | ✅ | [`PROGRESS_NOTE.md`](PROGRESS_NOTE.md) and [`TEST_CASES.xlsx`](../../TEST_CASES.xlsx) | Thành ✅ · Hòa ✅ |

### Minimum to demonstrate at session 06

1. ✅ Seeders with categories (`smartphones`, `laptops`, `accessories`), 16 brands, 40 products with images and specifications, one admin, 4 members and `VOLT200K` (Hòa).
2. Login / register views, cart page with `fetch`, checkout and confirmation views (Mẫn).
3. Admin layout, product CRUD and order list with status update (Khôi).
4. Merge every branch into `develop`, run `php artisan migrate:fresh --seed` on a clean machine and rehearse the demo (Thành).
