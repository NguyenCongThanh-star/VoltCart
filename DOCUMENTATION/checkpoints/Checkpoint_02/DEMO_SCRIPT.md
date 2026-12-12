# Demo script — Checkpoint 02 (Session 06)

Target time: 8–10 minutes. Each member demonstrates their own work.
Run from `develop` after `php artisan migrate:fresh --seed`, with the browser at desktop size and the developer tools ready for the mobile view.

## Before the session

- [ ] All branches merged into `develop`; fresh install works on the demo laptop
- [ ] Laragon started (MySQL running), `php artisan storage:link` done, product images show
- [ ] Two browser windows: one normal (guest), one private (member / admin)
- [x] Accounts ready: admin (`admin@voltcart.vn`), members (passwords in `DOCUMENTATION/SETUP.md`)
- [x] One product with low stock (`asus-rog-strix-g16-i9-rtx4070`, stock = 2) to show the stock limit
- [ ] Rehearsed once from start to end

## Order of the demo

| # | Time | Presenter | What to say and show | Requirement |
|---|---|---|---|---|
| 1 | 1 min | Thành | Project, product category (smartphones, laptops, accessories), team roles. Show the functional requirements, use case diagram and ERD; explain the BCNF design in one sentence | Docs, database |
| 2 | 2 min | Mẫn | Home page from the database → search "apple" → filter by brand and price → sort by price → product detail with both prices and stock | Product browsing |
| 3 | 2 min | Mẫn, Thành | As a **guest**: add to cart, change the quantity without reload (AJAX), try a quantity above the stock (error message), apply `VOLT200K`, show subtotal − discount + 30,000 delivery = total, check out with COD → confirmation with order code | Guest purchase flow, AJAX |
| 4 | 1.5 min | Thành | Log in as a **member**: the guest cart is kept, prices change to member prices, checkout form is filled in from the profile. Mention: prices are always calculated on the server | Login, member price |
| 5 | 2 min | Khôi | Log in as **admin** → add a product with images and both prices → try to delete a product used in an order (refused, hide instead) → order list → open the guest order → Confirm → Shipping | Admin area |
| 6 | 0.5 min | Mẫn | Switch the browser to mobile size: menu and filter button, product grid in one or two columns | Responsive UI |
| 7 | 1 min | Hòa | Progress note: what is done, current problems, plan for weeks 7–8; show the seeders and `TEST_CASES.xlsx` | Sample data, progress note |

## If something fails during the demo

- Page error 500: check that MySQL is running in Laragon.
- No products: run `php artisan migrate:fresh --seed` again.
- A screen is not finished: say so honestly, show the backend working instead
  (for example `GET /cart` with `Accept: application/json`), and give the date it will be done.
