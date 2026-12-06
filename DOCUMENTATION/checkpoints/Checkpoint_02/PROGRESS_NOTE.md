# Progress note — Checkpoint 02

Team WEB_2627302_10 · VoltCart · Status on 05/12/2026

## 1. Completed work

### Analysis and design
- Business analysis: 3 actors, 18 customer features, 11 administrator features, 31 business rules ([`FUNCTIONAL_REQUIREMENTS.md`](FUNCTIONAL_REQUIREMENTS.md)).
- Diagrams in English, exported as PDF: use case overview, 7 activity diagrams, 7 sequence diagrams, order status life cycle, ERD.
- Database design normalised to BCNF: 11 application tables with foreign keys, unique keys and MySQL CHECK constraints
  ([`DATABASE/ERD.md`](../../../DATABASE/ERD.md), [`DATABASE/schema.sql`](../../../DATABASE/schema.sql)).

### Application (Laravel 11, MySQL 8)
| Area | Done | By |
|---|---|---|
| Project set-up | Laravel in `CODE/`, code split into Shop / Account / Admin areas, setup guide and code map | Thành |
| Database | Migrations for users, categories, brands, products, product images, product specifications, coupons, carts, cart items, orders, order items | Thành |
| Accounts | Register, login, logout; password rules; locked accounts; limit on wrong passwords; admin-only middleware | Thành |
| Pricing | Guest and member prices from one service (`PricingService`), used by the list, cart and checkout | Thành |
| Product browsing | Search by name and brand, filter by category, brand, RAM and price, sort, paging, product detail (backend) | Thành |
| Cart | Cart for guests and members stored in the database, JSON API for AJAX, stock limits, guest cart merged at login | Thành |
| Coupon | `VOLT200K` rule, checked again when the cart changes and removed automatically below the minimum | Thành |
| Checkout and orders | Order placed in one transaction, prices copied into the order, stock reduced, order code `VC-YYYYMMDD-NNNN`, COD and simulated bank transfer, status changes with stock returned on cancel | Thành |
| Customer interface | Design system in `app.css`, main layout with header and footer, home page and product list screens, responsive on mobile | Mẫn |

The backend was tested with feature tests on a separate test database: account rules, password rules,
cart limits, coupon rules, guest and member checkout, order code sequence, stock on cancel, product search and filters.

## 2. Current problems

| Problem | Effect | Action |
|---|---|---|
| Customer views are not yet connected to the backend | Cart, checkout, login and register pages cannot be shown yet; the home page shows fixed sample products | Mẫn connects the views using `CART_API.md` and `PRODUCT_PAGES.md` |
| Administrator area not started | Product and order management cannot be demonstrated | Khôi builds the admin layout, product CRUD and order list first |
| No seeders or sample data | The shop is empty after installation | Hòa writes the seeders before the other tasks |
| Work is spread over several branches and not yet merged into `develop` | Members cannot test the complete flow together | Thành merges the branches after review and tests on a clean install |
| Interface text is Vietnamese while system messages are English | Mixed languages on the same page | Team decides one language for the whole site |

## 3. Next development tasks

### Before session 06 (Checkpoint 02)
- Seeders: categories, brands, products with images, accounts, coupon (Hòa).
- Login, register, cart (AJAX), checkout and confirmation views (Mẫn).
- Admin layout, category and product management, order list and status update (Khôi).
- Merge into `develop`, install from a fresh clone, rehearse the demo (Thành).

### Week 7
- Dashboard and sales report for a chosen date range; profile and order history (Hòa).
- Coupon and customer management in the admin area (Khôi).
- Chat between members and the store, M-13 (Mẫn).
- Guest order lookup by order code and email, M-01; security review (Thành).
- Run all test cases and record the results in `TEST_CASES.xlsx` (Hòa, everyone).

### Week 8 (Checkpoint 03)
- Bug fixes only, final report, demonstration video, submission package.
