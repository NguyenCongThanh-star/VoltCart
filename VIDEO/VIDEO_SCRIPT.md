# VoltCart demo video: script, recording and editing plan

Team WEB_2627302_10. The whole team records together, in one room, on one computer. The slides are
`VIDEO/VoltCart_Video_Slides.pptx`; every slide has the spoken lines in its notes.

## 0. What the instructor asked for

| Rule | What we do |
|---|---|
| Deadline **end of day 19/12/2026** | Record together on **18/12**; the editor finishes on 19/12 and the link is pushed before noon. |
| Presentation **15–20 minutes**, then 5–10 minutes of questions | Target **18–19 minutes**, never more than 20. |
| Show the **code first, then the feature** | Every feature is a slide (5 s), then the **Code** (20–40 s), then the **Demo** (30–60 s). Never all the code first and all the demo after. |
| Clips do not need to be continuous | We record one segment at a time (S0 → S6) and stop OBS between segments. |
| **Live camera of the presenter** | One webcam shows the whole group during the opening and the closing, and the person speaking during each part. Never a photo or an avatar. |
| Slides recommended, **one member presents the theory** | Hòa presents the theory (segment S1). |
| Upload to a **personal Google Drive (Gmail)**, shared publicly with **view and download** | See section 5. The link goes into `VIDEO/DEMO_LINK.txt`. |

> The project brief (PDF, section 9) asks for a YouTube link; the instructor's newer note asks for
> Google Drive. We follow the instructor's note. Optionally, also upload the same file to YouTube as
> Unlisted and put that link on a second line of `DEMO_LINK.txt`.

## 1. Plan at a glance (≈ 18:30)

| # | Segment | Presenter | Slides | Length |
|---|---|---|---|---|
| S0 | Opening: project and team | everyone, led by Hòa | 1–2 | 0:45 |
| S1 | Theory | Hòa | 3–10 | 3:30 |
| S2 | Customer interface | Mẫn | 11–17 | 3:15 |
| S3 | Backend core and security | Thành | 18–25 | 4:30 |
| S4 | Administrator area | Khôi | 26–30 | 3:05 |
| S5 | Dashboard, reports, customer account | Hòa | 31–34 | 2:15 |
| S6 | Closing: tests, deployment, limits | Thành, then everyone | 35–36 | 1:00 |

The segments follow each other on **one database**: the cart Mẫn fills is the cart Thành checks out,
the orders Thành places appear in Khôi's order list, and the order Hòa completes is the one Huy then
sees in his history. So record them **in this order** and do not reset the data in between.

## 2. Room and equipment

- **One computer: Thành's laptop** (Laragon, the project and the sample data are ready there).
  Plug in the charger and turn off Windows notifications and other apps.
- **Camera:** the laptop webcam, or better a phone or USB webcam on a stand above the screen, so
  that the person at the keyboard and the others sitting next to them are in the picture.
- **Sound:** one microphone close to the presenter's seat (a USB microphone or a phone recording at the
  same time). Quiet room, door closed, fan off. Only the presenter speaks during their part.
- **Seats:** the presenter sits at the keyboard; the others sit beside, inside the camera frame. At
  the end of each part, the next presenter takes the seat.
- **Notes:** the slide notes are printed or open on a phone held by the presenter. PowerPoint's
  Presenter View cannot be used, because OBS records the whole screen.

### OBS Studio (two scenes)

| Scene | Sources | Used for |
|---|---|---|
| `Group` | Webcam, full screen | S0 and the end of S6: the whole team on camera |
| `Screen` | *Display Capture* 1920×1080 + webcam in the bottom-right corner (about 25 % of the width) | All the other parts |

Output: MP4, 1920×1080, 30 fps. Make a 15-second test recording first: check the picture, the sound,
and that code at font size 20 is readable.

### Windows on the screen

| Window | What it is | Who uses it |
|---|---|---|
| PowerPoint | `VoltCart_Video_Slides.pptx`, slide show (F5). Press Esc or Alt+Tab to leave it, then go back | everyone |
| VS Code | Folder `CODE/`, font size 20, side bar closed. Open a file with **Ctrl+P** and its name; jump to a method with **Ctrl+Shift+O** | everyone |
| **Browser A** | A normal Chrome window, zoom 100 %, no bookmarks bar: the **customer** window | Mẫn, Thành, Khôi (Huy's login), Hòa |
| **Browser B** | A Chrome **Incognito** window: first Hòa's member account for the chat, then the **admin** | Mẫn (chat), Khôi, Hòa |
| Terminal | PowerShell in `CODE/` | Thành (S6) |

Two windows keep two logins at the same time: the customer in A, the admin in B.

## 3. Just before recording (Thành, 10 minutes)

1. `git checkout main && git pull`, then in `CODE/`: `composer install`.
2. `.env`: `APP_DEBUG=false`, `APP_LOCALE=vi`. Then:
   `php artisan config:clear`, `php artisan migrate:fresh --seed` (43 products, 15 orders, 5 accounts),
   `php artisan serve`. Open http://127.0.0.1:8000 in both browser windows.
3. Put a product photo (jpg or png, under 2 MB) on the desktop for Khôi's image upload.
4. Run `php artisan test` once now, so that S6 only has to show it again.
5. The accounts are in `DOCUMENTATION/SETUP.md`. **Never show a password** on screen: the field hides
   it while typing; do not open `SETUP.md` or `.env` while OBS is recording.
6. Rehearse once without recording, with a timer.

If something goes wrong during a take: keep going, say the step again, and the editor cuts the
mistake. Reset the data only if the flow is really broken; then start again from S2.

How to speak: calm, a little slower than normal, in your own words. The lines in the slide notes are a
guide, not a text to read out. Point with the mouse at what you are talking about.

## 4. Segments

Every feature row follows the same order: **show the slide (5 s) → open the code → run the demo.**

### S0 · Opening (everyone, 0:45) · scene `Group`, then slides 1–2

| Screen | Say |
|---|---|
| Camera on the whole team | Hòa: "Hello, we are team WEB_2627302_10, and this is our project VoltCart." Each member says their name and part in one sentence. |
| Slide 1: VoltCart | Hòa: "VoltCart is an online store for smartphones, laptops and accessories." |
| Slide 2: the team | Hòa: "I will present the theory first; then each member shows their own code, each time followed by the running feature." |

### S1 · Theory (Hòa, 3:30) · slides 3–10

| Slide | Content | Time |
|---|---|---|
| 3 · Problem and answer | Unclear prices and forced registration; guests buy without an account, members pay less; for students and office workers. | 0:25 |
| 4 · Scope | All core requirements done; 5 advanced features. | 0:25 |
| 5 · Three actors | Guest, Member (everything a guest can do, plus member price, history, chat), Administrator. | 0:25 |
| 6 · Business rules | 30,000 ₫ delivery; VOLT200K: 200,000 ₫ off orders from 3,000,000 ₫; two prices; total = subtotal − discount + delivery; status steps, cancelling only from Pending or Confirmed, stock back. | 0:30 |
| 7 · Technology | Laravel 11, PHP 8.3, MySQL 8, Blade, own CSS and JavaScript, PHPUnit, Git and GitHub, Docker and Railway. | 0:25 |
| 8 · Architecture | Route → Middleware → Request → Controller → Service → Model → MySQL; prices only on the server; one transaction for orders. | 0:30 |
| 9 · Database | 13 tables; orders copy the name and price; guest cart by session; sold products cannot be deleted. | 0:30 |
| 10 · How we worked | 8 weeks, 3 checkpoints, one branch and pull request per task, code review, 145 tests, 55 test cases. | 0:20 |

Hand over: "Now Mẫn shows the customer side." (Mẫn takes the seat.)

### S2 · Customer interface (Mẫn, 3:15) · slides 11–17

| Slide | Feature | Code | Demo (browser) |
|---|---|---|---|
| 12 | Layout and design system (0:30) | `resources/views/layouts/app.blade.php`: header, menu, cart icon. `public/css/app.css`: the colour variables at the top. | A: home page, banner, featured products, footer. |
| 13 | Search, filter, sort (0:50) | `app/Http/Controllers/Shop/ProductController.php`, `index()`: keyword, category, brand, RAM, price, sort. `public/js/product-filters.js`: `fetch` without reloading. | A: Laptop → ASUS, RAM 16 GB → price low to high. Search `zzzz` → "Không tìm thấy sản phẩm" → clear filters. |
| 14 | Product page (0:25) | `resources/views/shop/products/show.blade.php`: images, specifications, stock badge, two prices. | A: open "Chuột không dây Logitech MX Master 3S": images, specifications, "Còn hàng", guest and member price. |
| 15 | Cart without reloading (0:45) | `public/js/cart.js`: the `fetch` call; totals and the cart count redrawn from the JSON answer. | A: add the mouse → the header count changes without a reload. Cart: quantity 2, back to 1; type 30 → a "not enough stock" message (25 in stock). **Leave the mouse in the cart.** |
| 16 | Chat with the store (0:25) | `public/js/chat.js`: sends a message, refreshes every 4 seconds. | **B**: log in as Huỳnh Nhật Hòa (member) → chat → "Shop ơi, iPhone còn màu xanh không?" → **log out in B**. |
| 17 | Mobile view (0:20) | `public/css/storefront.css`: the `@media` rules. | A: DevTools → iPhone 12 Pro: home, product list (filters fold into a button), cart. Close DevTools. |

Hand over: "Next, Thành explains how prices, the cart and orders work on the server."

### S3 · Backend core and security (Thành, 4:30) · slides 18–25

| Slide | Feature | Code | Demo (browser A, still a guest) |
|---|---|---|---|
| 19 | One price rule (0:30) | `app/Services/PricingService.php`, `priceFor()`: member price when logged in, guest price otherwise. "Every page calls this one method; the price never comes from the browser." | Mouse page as a guest: the guest price is the one that applies. |
| 20 | Cart and coupon (0:50) | `app/Services/CartService.php`, `summary()`: subtotal, coupon check, 30,000 ₫ delivery, total. `app/Services/CouponService.php`, `findUsable()`. | Mouse ×1 → `VOLT200K` refused: "Mua thêm 510.000 ₫". Quantity 2 → accepted, −200,000 ₫. Back to 1 → removed with a notice. Quantity 2 and apply again. |
| 21 | Placing an order safely (0:55) | `app/Services/OrderService.php`, `place()` and `createOrder()`: one transaction, `lockForUpdate()`, stock and prices checked again, `expected_total`, name and price copied, stock decreased; `nextCode()`: `VC-YYYYMMDD-XXXX`. | Checkout as a guest, COD: phone `12345` → Vietnamese error; correct form → confirmation page with the order code. **Note the code.** |
| 22 | Guest order lookup (0:30) | `app/Http/Controllers/Shop/OrderLookupController.php`: code + e-mail, one message for every failure, 5 tries a minute. | "Tra cứu đơn hàng" → the code just noted + the e-mail in capitals → the order, "Chờ xác nhận". |
| 23 | Login and guest cart merge (0:40) | `app/Http/Controllers/Account/LoginController.php`, `store()`: guest session id read before `Auth::attempt()`, `mergeGuestCart()`, `session()->regenerate()`. `LoginRequest.php`: one message, 5 tries a minute. | Add "MacBook Air M3 13 inch 8GB 256GB" (24,990,000 ₫) → log in as Lê Hoàng Nam → the same item at 23,990,000 ₫ → checkout: form filled in → bank transfer → order placed. |
| 24 | Security overview (0:30) | Slide only: password hashing, rate limits, one error message, session renewed, CSRF, Blade escaping, `$fillable`, `APP_DEBUG=false`. | — |
| 25 | Access control (0:35) | `routes/admin.php` (`auth` + `admin`); `app/Http/Middleware/EnsureUserIsAdmin.php`; `Account/OrderController::show()` (403 for another member's order). | As Nam: `/admin` → 403; `/account/orders/1` (an order of Hòa) → 403. **Log out in A.** |

Hand over: "Khôi now shows the administrator area."

### S4 · Administrator area (Khôi, 3:05) · slides 26–30 · browser B

| Slide | Feature | Code | Demo |
|---|---|---|---|
| 27 | Admin login and products (1:05) | `routes/admin.php`: every admin route behind `auth` + `admin`. `app/Http/Requests/Admin/ProductRequest.php`: member price ≤ guest price (`lte:guest_price`), images up to 2 MB. `Admin/ProductController::destroy()`: a sold product cannot be deleted. | B: log in as the admin → dashboard. Edit "iPhone 16 128GB": member price above the guest price → refused; change the stock, upload the photo from the desktop, save. Delete it → refused, because it was sold. |
| 28 | Categories (0:20) | `Admin/CategoryController::destroy()`: a category with products cannot be deleted. | Create "Máy tính bảng", rename it, delete it. Delete "Laptop" → refused. |
| 29 | Orders (1:00) | `Admin/OrderController::updateStatus()` calls `OrderService::changeStatus()`; `admin/orders/show.blade.php` offers only the allowed next steps and asks for confirmation. | Thành's two new orders are at the top. Search `hoa.member@example.com` → the **Pending** order → Confirmed → Shipping. Nam's **Confirmed** order (Samsung Galaxy A55) → Cancel → the product's stock goes up by 1. |
| 30 | Customers and coupons (0:40) | `Admin/CustomerController.php`: only customers are listed, so the admin can never be locked. `Admin/CouponController.php`, `CouponRequest.php`. | Lock Phạm Gia Huy → in **A**, log in as Huy → refused → back in B, unlock him. Coupons: VOLT200K off, then on again. |

Hand over: "Hòa shows the reports and what the customer sees."

### S5 · Dashboard, reports, customer account (Hòa, 2:15) · slides 31–34

| Slide | Feature | Code | Demo |
|---|---|---|---|
| 32 | Revenue counts completed orders only (0:45) | `app/Services/ReportService.php`: `summary()`, `revenueByPeriod()` (day, week or month; days without orders shown as 0). | B: dashboard, four totals. Huy's **Shipping** order (Lenovo LOQ) → Completed → dashboard: revenue went up. |
| 33 | Revenue report and low stock (0:40) | `app/Http/Requests/Admin/RevenueReportRequest.php`: date checks. `ReportService::lowStock()`: 5 or fewer left. | Last 30 days by day, then by week; end date before the start → error. The low-stock list. |
| 34 | Profile and order history (0:50) | `app/Http/Controllers/Account/ProfileController.php`; `Account/OrderController.php`: only your own orders. | A: log in as Huy → change the phone and address → saved; order history → the Lenovo order is now "Hoàn thành". Log out. |

### S6 · Closing (Thành, then everyone, 1:00) · slides 35–36, scene `Group` at the end

| Screen | Say |
|---|---|
| Terminal: `php artisan test` | "145 automated tests pass on a separate test database; the 55 manual test cases are in TEST_CASES.xlsx." |
| Browser: https://voltcart-production-7bab500f.up.railway.app | "The site also runs online on Railway, built from the Dockerfile in our repository." |
| Slide 35, then 36 | "Limits: payment is simulated, no e-mails are sent, one coupon rule. Next: online payment, password reset, product reviews." |
| Scene `Group` | Everyone: "Thank you for watching." |

## 5. Editing and upload (editor: Hòa, checked by Thành)

1. CapCut Desktop: put the recordings in the order S0 → S6.
2. Cut waiting time and mistakes; speed up long typing and `php artisan test` (2–4×). Never cut in a way that hides an error.
3. The divider slides (11, 18, 26, 31) already act as title cards: keep them on screen for 3 seconds.
4. Zoom in (120–150 %) on small things: the code line being explained, the cart count, the discount
   line, the order code, the status badge. Keep the webcam visible: do not crop it out.
5. Subtitles: generate them automatically, then correct names and terms (VOLT200K, Laravel, AJAX).
6. Check the length: **between 15:00 and 20:00**. Export MP4, 1080p, 30 fps, H.264.
7. Upload to the **Google Drive of a personal Gmail account** (not a school account), file name
   `VoltCart_WEB_2627302_10_Demo.mp4`. Wait until Drive has finished processing the video.
8. Share → *General access* → **Anyone with the link**, role **Viewer**. In the sharing settings
   (gear icon), keep **"Viewers and commenters can see the option to download"** ticked.
9. Open the link in a private window, not signed in: the video must play and the download button must show.
10. Put the link on the first line of `VIDEO/DEMO_LINK.txt`, commit and push.

## 6. Checklist before upload

- [ ] Between 15 and 20 minutes; the whole team appears on camera at the start and the end, and each presenter during their part.
- [ ] Each feature: slide, then the code, then the running feature.
- [ ] One member presents the theory with slides (S1).
- [ ] No password, `.env` or other secret is visible.
- [ ] Shown: a guest purchase with the coupon, a member purchase at the member price, admin products,
      orders and report, one responsive view and one AJAX action.
- [ ] The Drive link opens in a private window, with view and download.
- [ ] `VIDEO/DEMO_LINK.txt` updated and pushed before the end of 19/12.
