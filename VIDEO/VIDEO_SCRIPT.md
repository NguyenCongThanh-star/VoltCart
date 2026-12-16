# VoltCart demo video: script, recording and editing plan

Team WEB_2627302_10

## 0. What the instructor asked for

| Rule | What we do |
|---|---|
| Deadline **end of day 19/12/2026** | Each member sends their clip to the editor by **18/12, 20:00**. The final video is uploaded and its link pushed on **19/12** before noon. |
| Presentation **15–20 minutes**, then 5–10 minutes of questions | Target **18 minutes**, never more than 20. |
| Show the **code first, then the feature** | Every feature below is a pair: **Code** (about 20–40 s), then **Demo** (about 40–60 s). Never all the code first and all the demo after. |
| Clips do not need to be continuous | Each member records their own part on their own computer; the editor joins them in the order below. |
| **Live camera of the presenter** | Webcam on during every clip (a corner of the screen). Never a photo or an avatar. |
| Slides recommended, **one member presents the theory** | Hòa presents the theory with slides (segment S1). |
| Upload to a **personal Google Drive (Gmail)**, shared publicly with **view and download** | See section 4. The link goes into `VIDEO/DEMO_LINK.txt`. |

> The project brief (PDF, section 9) asks for a YouTube link; the instructor's newer note asks for
> Google Drive. We follow the instructor's note. Optionally, also upload the same file to YouTube as
> Unlisted and put that link on a second line of `DEMO_LINK.txt`.

## 1. Plan at a glance (≈ 18 min)

| # | Segment | Presenter | Length |
|---|---|---|---|
| S0 | Opening: project and team | Hòa | 0:45 |
| S1 | Theory with slides | Hòa | 3:15 |
| S2 | Customer interface | Mẫn | 3:30 |
| S3 | Backend core: price, cart, coupon, checkout, login, security | Thành | 4:30 |
| S4 | Administrator area | Khôi | 3:15 |
| S5 | Dashboard, reports, customer account | Hòa | 2:15 |
| S6 | Closing: tests, deployment, limits | Thành | 0:45 |

Every segment can be recorded on its own: it uses only the seeded sample data, never an order
created in another member's clip.

## 2. Before recording (every member)

1. `git checkout main && git pull`, then in `CODE/`: `composer install` and
   `php artisan migrate:fresh --seed` (fresh sample data: 43 products, 15 orders, 5 accounts).
2. `.env`: `APP_DEBUG=false`, `APP_LOCALE=vi`; then `php artisan config:clear` and `php artisan serve`.
   The online copy can also be used: https://voltcart-production-7bab500f.up.railway.app
   (do not change data there that other members need).
3. Browser: a Chrome guest window, zoom 100 %, no bookmarks bar, Windows notifications off.
4. Code editor: VS Code, font size 18–20, side bar closed. Before the clip, open the files of your
   segment in tabs, in the order you will show them.
5. **OBS Studio**, one scene:
   - *Display Capture*: the whole screen, 1920×1080;
   - *Video Capture Device*: your webcam, bottom-right corner, about 20 % of the width;
   - *Audio Input*: your microphone. Output: MP4, 1920×1080, 30 fps.
6. Accounts are in `DOCUMENTATION/SETUP.md`. **Never show a password** on screen: the field hides
   it while typing; do not open `SETUP.md` or `.env` during the clip.
7. Make a 10-second test recording: check the camera, the sound, and that the code is readable.
8. File name: `S3_Thanh_backend.mp4` (segment, name, topic). Several takes are fine; send the best one.

How to speak: calm, a little slower than normal, in your own words. The lines below are a guide,
not a text to read out. Point with the mouse at what you are talking about.

## 3. Segments

### S0 · Opening (Hòa, 0:45): camera and title slides

| Screen | Say |
|---|---|
| Slide 1: VoltCart, team WEB_2627302_10 | "Hello, we are team WEB_2627302_10. Our project is VoltCart, an online store for smartphones, laptops and accessories." |
| Slide 2: the four members and their roles | "Thành is the team leader and built the backend; Mẫn built the customer interface; Khôi the administrator area; I am Hòa, and I did the reports, the customer account, the sample data and the tests. I will present the theory first, then each member shows their own code and feature." |

### S1 · Theory (Hòa, 3:15): slides

One idea per slide, few words, large diagrams:

| Slide | Content | Time |
|---|---|---|
| 3 · Problem and users | Buying tech online: unclear prices, forced registration. Target: students and office workers. Guests can buy; members pay a lower price. | 0:25 |
| 4 · Scope | All core requirements done. Advanced: guest order lookup, low-stock report, member chat, AJAX cart and filters. | 0:25 |
| 5 · Use cases | The `UC-overview` diagram: Guest, Member, Administrator. | 0:25 |
| 6 · Business rules | Guest price and member price; coupon VOLT200K: 200,000 ₫ off orders from 3,000,000 ₫; delivery 30,000 ₫; total = subtotal − discount + delivery; status Pending → Confirmed → Shipping → Completed, cancelling only from Pending or Confirmed. | 0:30 |
| 7 · Architecture | Laravel 11 MVC with a service layer: Route → Middleware → Controller → Service → Model → MySQL; Blade views; hand-written CSS and JavaScript with `fetch` (AJAX). | 0:30 |
| 8 · Database | The ERD: 13 tables. Orders copy the product name and price; a guest cart is found by the session, a member cart by the user. | 0:30 |
| 9 · Process | 8 weeks, Git branches, pull requests and code review, 3 checkpoints, 145 automated tests, 55 test cases. | 0:20 |

Finish with: "Now Mẫn shows the customer side."

### S2 · Customer interface (Mẫn, 3:30)

| Feature | Code (show it, explain in one sentence) | Demo |
|---|---|---|
| Layout and design system (0:35) | `CODE/resources/views/layouts/app.blade.php` (header, menu, cart icon) and the colour variables at the top of `CODE/public/css/app.css`. "One layout for every shop page and one colour system." | Home page: header, featured products, footer. |
| Search, filter, sort (0:55) | `CODE/app/Http/Controllers/Shop/ProductController.php`, `index()`: keyword, category, brand, RAM, price, sort. `CODE/public/js/product-filters.js`: `fetch` without reloading the page. | Laptops → brand ASUS, RAM 16 GB, price low to high. Search `zzzz` → "Không tìm thấy sản phẩm" and the clear-filters button. |
| Product page (0:30) | `CODE/resources/views/shop/products/show.blade.php`: images, specifications, stock badge, guest and member price. | Open a product: images, specifications, "Còn hàng", both prices. |
| AJAX cart (0:50) | `CODE/public/js/cart.js`: the `fetch` call, and how the totals and the cart count are redrawn from the JSON answer. | Add to cart: the header count changes without a reload. In the cart, change the quantity to 2 and back; try more than the stock → message. |
| Chat (0:25, advanced) | `CODE/public/js/chat.js`: sends a message and refreshes every 4 seconds. | As a member, send "Shop ơi, iPhone còn màu xanh không?". |
| Responsive (0:15) | — | Chrome DevTools → iPhone 12 Pro: home, product list (the filters fold into a button), cart. |

Finish with: "Next, Thành explains how prices, the cart and orders work on the server."

### S3 · Backend core (Thành, 4:30)

| Feature | Code | Demo |
|---|---|---|
| One price rule (0:30) | `CODE/app/Services/PricingService.php`, `priceFor()`: the member price when logged in, the guest price otherwise. "Every page calls this one method; the price is always worked out on the server, never taken from the browser." | Product page as a guest: the guest price is the one that applies. |
| Cart and coupon (0:50) | `CODE/app/Services/CartService.php`, `summary()`: subtotal, coupon check (removed when the subtotal falls below 3,000,000 ₫), discount, 30,000 ₫ delivery, total. `CODE/app/Services/CouponService.php`, `findUsable()`. | As a guest, a cart with one cheap item → `VOLT200K` refused with "buy X ₫ more"; add a laptop → accepted; lower the quantity → the coupon is removed with a notice. |
| Placing an order safely (1:00) | `CODE/app/Services/OrderService.php`, `place()` and `createOrder()`: one transaction; `lockForUpdate()` on the cart and the products; stock checked again; prices recalculated; total compared with the total the customer saw (`expected_total`); name and price copied into `order_items`; stock decreased; order code `VC-YYYYMMDD-XXXX`. | Guest checkout with COD: a wrong phone number → Vietnamese error; a correct form → confirmation page with the order code. |
| Login and guest cart merge (0:45) | `CODE/app/Http/Controllers/Account/LoginController.php`: the guest session id is read before `Auth::attempt()`, then `mergeGuestCart()` and `session()->regenerate()`; one message for a wrong e-mail or password; 5 tries a minute (`LoginRequest`). | Add a MacBook as a guest (guest price) → log in as Lê Hoàng Nam → the same item is in the cart at the member price → checkout: the form is filled from the profile → bank transfer → order placed. |
| Guest order lookup (0:30, advanced) | `CODE/app/Http/Controllers/Shop/OrderLookupController.php`: order code + e-mail; one message for every failure; 5 tries a minute per IP; the result is shown once (flashed). | Log out → "Tra cứu đơn hàng" → the code of the guest order above, the e-mail in capitals → the order and its status. |
| Access control (0:35) | `CODE/routes/admin.php` (`auth` + `admin`); `CODE/app/Http/Middleware/EnsureUserIsAdmin.php` and `EnsureAccountIsActive.php`; `Account/OrderController::show()` (403 for another member's order). | As Nam, open `/admin` → 403 page; open the address of another member's order → 403. |
| (Cut if over time) Tests | Terminal: `php artisan test` → 145 passed. | — |

Finish with: "Khôi now shows the administrator area."

### S4 · Administrator area (Khôi, 3:15)

| Feature | Code | Demo |
|---|---|---|
| Admin access (0:15) | `CODE/routes/admin.php`: every admin route is behind `auth` + `admin`. | Log in as the admin → dashboard. |
| Products (1:00) | `CODE/app/Http/Requests/Admin/ProductRequest.php`: member price ≤ guest price (`lte:guest_price`), images jpg/png/webp up to 2 MB. `CODE/app/Http/Controllers/Admin/ProductController.php`, `destroy()`: a product that was sold cannot be deleted. | Search "iPhone", edit: member price above the guest price → refused; change the stock and save; upload an image; delete a product that has orders → refused, hide it instead. |
| Categories (0:20) | `Admin/CategoryController.php`, `destroy()`: a category that still has products cannot be deleted. | Create "Tablets", rename it, delete it; try to delete "Laptop" → refused. |
| Orders (1:00) | `CODE/app/Http/Controllers/Admin/OrderController.php` calls `OrderService::changeStatus()`; `admin/orders/show.blade.php` offers only the allowed next steps and asks for confirmation. | Search orders by `hoa.member@example.com`; open the **Pending** order → Confirmed → Shipping (a confirmation each time). Open Nam's **Confirmed** order → Cancel → the stock comes back (show the product stock before and after). |
| Customers and coupon (0:40) | `Admin/CustomerController.php` (only customers are listed, so an admin can never be locked); `Admin/CouponController.php` and `CouponRequest.php`. | Lock Phạm Gia Huy → his login is refused → unlock him. Coupons: switch VOLT200K off and on again. |

Finish with: "Hòa shows the reports and what the customer sees."

### S5 · Dashboard, reports, customer account (Hòa, 2:15)

| Feature | Code | Demo |
|---|---|---|
| Revenue counts completed orders only (0:45) | `CODE/app/Services/ReportService.php`: `completedOrderTotals()`, `revenueByPeriod()` (day, week or month; days without orders shown as 0). | Dashboard: four totals. As the admin, open Phạm Gia Huy's **Shipping** order → Completed → back to the dashboard: the revenue went up. |
| Revenue report and low stock (0:40) | `CODE/app/Http/Requests/Admin/RevenueReportRequest.php` (date range checks); `lowStock()` (5 or fewer left). | Report: last 30 days by day, then by week; an end date before the start date → error message. The low-stock list. |
| Profile and order history (0:50) | `CODE/app/Http/Controllers/Account/ProfileController.php`; `Account/OrderController.php` (only your own orders). | Log in as Huy: change the phone and address → saved; order history → the order is now "Hoàn thành". |

### S6 · Closing (Thành, 0:45): camera and a slide

| Screen | Say |
|---|---|
| Terminal: `php artisan test`, or a slide with the result | "145 automated tests pass on a separate test database, and the 55 manual test cases are recorded in TEST_CASES.xlsx." |
| Browser: the Railway address | "The site also runs online on Railway, built from the Dockerfile in our repository." |
| Slide: limits and next steps | "Limits: payment is simulated, no e-mails are sent, one coupon rule. Next: online payment, password reset, product reviews. Thank you for watching." |

## 4. Editing and upload (editor: Hòa, checked by Thành)

1. CapCut Desktop: put the clips in the order S0 → S6.
2. Cut waiting time and mistakes; speed up long typing (2–4×). Never cut in a way that hides an error.
3. A title card before each segment (3 s, white on `#087FAF`), e.g. "S3 · Backend core — Nguyễn Công Thành".
4. Zoom in (120–150 %) on small things: the code line being explained, the cart count, the discount
   line, the order code, the status badge. Keep the webcam visible: do not crop it out.
5. Subtitles: generate them automatically, then correct names and terms (VOLT200K, Laravel, AJAX).
   Same sound level in every clip.
6. Check the length: **between 15:00 and 20:00**. Export MP4, 1080p, 30 fps, H.264.
7. Upload to the **Google Drive of a personal Gmail account** (not a school account), file name
   `VoltCart_WEB_2627302_10_Demo.mp4`. Wait until Drive has finished processing the video.
8. Share → *General access* → **Anyone with the link**, role **Viewer**. In the sharing settings
   (gear icon), keep **"Viewers and commenters can see the option to download"** ticked.
9. Open the link in a private window, not signed in: the video must play and the download button must show.
10. Put the link on the first line of `VIDEO/DEMO_LINK.txt`, commit and push, and send it to Thành.

## 5. Checklist before upload

- [ ] Between 15 and 20 minutes; every member appears on a live camera, with a title card giving their name.
- [ ] Each feature: the code first, then the running feature.
- [ ] One member presents the theory with slides (S1).
- [ ] No password, `.env` or other secret is visible.
- [ ] Shown: a guest purchase with the coupon, a member purchase at the member price, admin products,
      orders and report, one responsive view and one AJAX action.
- [ ] The Drive link opens in a private window, with view and download.
- [ ] `VIDEO/DEMO_LINK.txt` updated and pushed before the end of 19/12.
