# Final report outline (Checkpoint 03)

Plan for `DOCUMENTATION/FINAL_REPORT.pdf`. Limit: **12 pages**, not counting the cover, the references and the
appendix. Hòa puts the report together; each person writes the parts marked with their name.
Start from the Checkpoint 02 report (`checkpoints/Checkpoint_02/Checkpoint_02_Report_WEB_2627302_10.tex`):
sections 1, 3, 4 and 5 there can be shortened and reused.

| # | Section | Pages | Writer | Source to reuse |
|---|---|---|---|---|
| 1 | Project overview | 0.5 | Thành | CP2 §1, `README.md` |
| 2 | Requirements and what was built | 2 | Hòa | CP2 §3, `FUNCTIONAL_REQUIREMENTS.md`, TIMELINE §5 |
| 3 | Design: use cases, flows, database | 2 | Hòa + Thành | CP2 §4–5, `figures/*.pdf` |
| 4 | Architecture and main business rules | 2 | Thành | `guides/CART_API.md`, `guides/ORDER_LOOKUP.md`, services |
| 5 | Customer side (screens) | 1.5 | Mẫn | screenshots, desktop + mobile |
| 6 | Admin side (screens and reports) | 1.5 | Khôi + Hòa | screenshots |
| 7 | Security and testing | 1.5 | Thành + Hòa | week 7 review, `TEST_CASES.xlsx`, `php artisan test` |
| 8 | Team work, limits and next steps | 1 | everyone | git history, `PROGRESS_NOTE.md` |
|   | **Total** | **12** | | |

## 1. Project overview
- VoltCart: online shop for phones, laptops and accessories; Laravel 11, MySQL 8, Blade, plain JavaScript.
- Team, roles and student IDs (from `STUDENT_INFO.md`).
- Repository link and the tag that is submitted (`v1.0`).

## 2. Requirements and what was built
- Actors: guest, member, administrator.
- Table of every required feature from the brief with its status (Done / Partly / Not done) and who built it.
- Extended features: M-01 guest order lookup, M-13 chat (approved by the lecturer), M-03 low stock report.
- Say plainly what is not done or only simulated (payment is simulated).

## 3. Design
- Use case diagram and the two main flows (guest checkout, member checkout).
- ERD and the order status diagram (pending → confirmed → shipping → completed, or cancelled).
- Short BCNF note: the order subtotal is not stored, it comes from `order_items`.

## 4. Architecture and main business rules
- Layers: routes → controllers → form requests → services → models. One service per area
  (Pricing, Coupon, Cart, Order, Chat, Report).
- Rules with their codes: member price (R-01), price copied into the order (R-04), stock check (R-06),
  coupon minimum (R-12), total = subtotal − discount + shipping (R-15), locked account (R-23),
  own orders only (R-25), price changed before ordering (`PRICES_CHANGED`).
- The cart JSON API (one response shape, error codes) as the AJAX example.
- Revenue counts completed orders only.

## 5. Customer side
- Screenshots: home, product list with filters, product page, cart (AJAX), checkout, confirmation,
  order lookup, profile and order history, chat. One desktop and one mobile shot where the layout changes.
- Messages for success, wrong input, no results and server errors.

## 6. Admin side
- Screenshots: dashboard, products (with images and two prices), categories, orders and status change,
  customers and locking, coupons, revenue report, low stock, chat inbox.
- Deleting a product that is in an order is blocked; the product is hidden instead.

## 7. Security and testing
- Security review of week 7: CSRF on every form, no raw SQL with user input, upload checks, request limits
  (login, sign-up, coupon, order lookup, chat), admin check before loading records, error pages without
  server details, `APP_DEBUG=false` for the demo.
- Automated tests: number of tests and what they cover; how to run them (`SETUP.md`).
- Manual test cases: totals from the Summary sheet of `TEST_CASES.xlsx`, and any case that failed and how it was fixed.

## 8. Team work, limits and next steps
- How the team worked: branches, pull requests, review before merging into `develop`, tags `cp2` and `v1.0`.
- What each person did (one line each, matching the git history).
- Limits: simulated payment, no email sending, revenue counted on the order date.
- Next steps if there were more time.

## Appendix (not counted)
- Full test case table, extra screenshots, setup steps.
