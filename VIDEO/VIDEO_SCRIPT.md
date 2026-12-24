# VoltCart demo video: script, recording and editing plan

Team WEB_2627302_10. The slides are `VIDEO/VoltCart_Video_Slides.pptx` (30 slides). Four members
present in turn, Hòa, Mẫn, Thành, Khôi, then the team shows everything together in one live demo
(no slide), and the video ends on the thank-you slide.
Each person's spoken lines are in section 5.

| Slides | Who | Part |
|---|---|---|
| 1–7 | Hòa | Opening and theory |
| 8–12 | Hòa | Her part: dashboard, reports, customer account |
| 13–18 | Mẫn | Customer interface |
| 19–24 | Thành | Backend core |
| 25–29 | Khôi | Administrator area |
| — | All four | Live demo (browser, no slide) |
| 30 | Thành | Thank you |

## 0. What the instructor asked for

| Rule | What we do |
|---|---|
| Presentation **15–20 minutes**, then 5–10 minutes of questions | Target **about 19 minutes**, never more than 20. |
| Show the **code first, then the feature** | The slides explain the code. In the live demo, each member opens the files for a few seconds, then runs the feature. |
| Clips do not need to be continuous | Each member records their slides on camera; the live demo can be one clip or one per member. The editor joins them in the order below. |
| **Live camera of the presenter** | Webcam on during every clip (a corner of the screen). Never a photo or an avatar. |
| Slides recommended, **one member presents the theory** | Hòa presents the theory (slides 1–7), then her own part (slides 8–12). |
| Upload to a **personal Google Drive (Gmail)**, shared publicly with **view and download** | See section 6. The link goes into `VIDEO/DEMO_LINK.txt`. |

## 1. Plan at a glance (≈ 19 min)

| # | Part | Who | Slides | Length |
|---|---|---|---|---|
| P1 | Theory, then her part (reports, account) | Hòa | 1–12 | 6:00 |
| P2 | Customer interface | Mẫn | 13–18 | 2:20 |
| P3 | Backend core | Thành | 19–24 | 2:40 |
| P4 | Administrator area | Khôi | 25–29 | 1:45 |
| D | Live demo: Mẫn 1:30, Thành 2:00, Khôi 1:45, Hòa 1:00 | All four | — | 6:15 |
| C | Thank you | Thành | 30 | 0:05 |

Presentations about 12:45, demo 6:15, closing 0:05: about 19 minutes in all. If a take runs long,
shorten the demo, never the slides.

## 2. Before recording (every member)

1. `git checkout main && git pull`, then in `CODE/`: `composer install` and
   `php artisan migrate:fresh --seed` (fresh sample data: 43 products, 15 orders, 5 accounts).
2. `.env`: `APP_DEBUG=false`, `APP_LOCALE=vi`; then `php artisan config:clear` and `php artisan serve`.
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
8. File name: `P2_Man_slides.mp4` for a presentation, `D_demo.mp4` for the live demo.
   Several takes are fine; send the best one.

How to speak: calm, a little slower than normal, in your own words. The lines below are a guide,
not a text to read out. Point with the mouse at what you are talking about.

## 3. Presentations, in order

### P1 · Theory and her part · Hòa (6:00) · slides 1–12

| Slide | Topic | Time |
|---|---|---|
| 1 | VoltCart and the team | 0:40 |
| 2 | The problem, our answer and the scope | 0:35 |
| 3 | Three actors | 0:25 |
| 4 | Technology we used | 0:30 |
| 5 | Business rules: prices, cart and coupon | 0:40 |
| 6 | Business rules: orders, accounts and admin | 0:40 |
| 7 | Architecture and database | 0:30 |
| 8 | Numbers for the owner (her part) | 0:15 |
| 9 | Revenue counts completed orders only | 0:30 |
| 10 | Revenue by day, week or month | 0:25 |
| 11 | Low-stock report | 0:25 |
| 12 | Profile and order history | 0:25 |

### P2 · Customer interface · Mẫn (2:20) · slides 13–18

| Slide | Topic | Time |
|---|---|---|
| 13 | From search to checkout | 0:20 |
| 14 | A shared layout for the storefront | 0:25 |
| 15 | Search, filters and sorting | 0:25 |
| 16 | ASUS Vivobook 15 OLED: the product page | 0:20 |
| 17 | The cart updates without a page reload | 0:25 |
| 18 | Checkout for guests and members | 0:25 |

### P3 · Backend core · Thành (2:40) · slides 19–24

| Slide | Topic | Time |
|---|---|---|
| 19 | Behind every order | 0:15 |
| 20 | One rule for every price | 0:25 |
| 21 | Cart total and the coupon | 0:30 |
| 22 | Placing an order safely | 0:30 |
| 23 | Logging in keeps the guest cart | 0:30 |
| 24 | Order lookup and access control | 0:30 |

### P4 · Administrator area · Khôi (1:45) · slides 25–29

| Slide | Topic | Time |
|---|---|---|
| 25 | Running the store | 0:10 |
| 26 | Products with safe rules | 0:25 |
| 27 | Hidden, not deleted | 0:20 |
| 28 | Orders follow the status flow | 0:25 |
| 29 | Customers and the coupon | 0:25 |

## 4. Live demo together (6:15) · after slide 29

There is no demo slide: after Khôi's slide 29, go straight to the browser. Use only the seeded sample data. The order matters:
Thành continues with the cart Mẫn built, and Hòa completes an order after Khôi has worked on orders.

### D1 · Mẫn (1:30)

| Code (open it for a few seconds) | Feature |
|---|---|
| `layouts/app.blade.php`, `public/css/app.css` | Home page: header, banner, featured products, footer. |
| `shop/partials/filters.blade.php`, `public/js/product-filters.js` | Laptop → ASUS → 16 GB → price low to high; search `zzzz` → empty result and the clear-filters link. |
| `shop/products/show.blade.php` | ASUS Vivobook 15 OLED: both prices, stock badge. |
| `public/js/quick-cart.js`, `public/js/cart.js` | Add to cart without a reload; quantity 2, back to 1; 30 → stock error, back to 1. |
| — | DevTools → iPhone 12 Pro: home, product list (filters fold into a button), cart. |

### D2 · Thành (2:00)

| Code (open it for a few seconds) | Feature |
|---|---|
| `CartService::summary()`, `CouponService::findUsable()` | Cart with one mouse → `VOLT200K` refused ("510,000 more"); add the laptop → accepted; remove it → coupon removed with a notice. |
| `OrderService::place()`, `createOrder()` | Guest checkout, cash on delivery; wrong phone → Vietnamese error; then the confirmation page and order code. |
| `Account/LoginController::store()` | Add a MacBook as a guest → log in as Lê Hoàng Nam → member price, form filled in → bank transfer → order placed. |
| `Shop/OrderLookupController` | Log out → "Tra cứu đơn hàng" → the guest order code, e-mail in capitals → order and status. |
| `routes/admin.php`, `Account/OrderController::show()` | As Nam: `/admin` → 403; another member's order → 403. |

### D3 · Khôi (1:45)

| Code (open it for a few seconds) | Feature |
|---|---|
| `Requests/Admin/ProductRequest.php` | Log in as the admin; search "iPhone", edit: member price above the guest price → refused; put it back, change stock, upload an image, save. |
| `Admin/ProductController::destroy()`, `Admin/CategoryController::destroy()` | Delete a product that has orders → refused, hide it; create, rename and delete "Tablets"; delete "Laptop" → refused. |
| `Admin/OrderController`, `admin/orders/show.blade.php` | Search `hoa.member@example.com`: Pending → Confirmed → Shipping (confirm each time); Nam's Confirmed order → Cancel → stock back up. |
| `Admin/CustomerController`, `CouponRequest` | Lock Phạm Gia Huy → login refused → unlock; VOLT200K off, then on. |

### D4 · Hòa (1:00)

| Code (open it for a few seconds) | Feature |
|---|---|
| `ReportService::summary()` | Dashboard totals; mark Huy's Shipping order Completed → revenue goes up. |
| `revenueByPeriod()` | Revenue report: last 30 days by day. |
| `ReportService::lowStock()` | The low-stock list (5 or fewer left). |
| `Account/ProfileController`, `Account/OrderController` | Log in as Huy: change phone and address, save; his order shows "Hoàn thành". |

## 5. Spoken lines, word for word

About 130 words a minute. Words in *[brackets]* are actions, not spoken. Reading it out is fine;
saying the same thing in your own words is better.

### Hòa · Theory and her part (6:00) · slides 1–12

**Slide 1 · VoltCart and the team (0:40)**
Hello, we are team WEB_2627302_10, and this is VoltCart, an online store for smartphones, laptops and
accessories, built with Laravel. I'm Huỳnh Nhật Hòa, and I worked on the reports, the customer account
and the tests. I present the theory first. Then Mẫn presents the customer interface, Thành the backend
core, and Khôi the administrator area. At the end, we show everything together in a live demo.

**Slide 2 · The problem, our answer and the scope (0:35)**
When you buy technology online, the final price is often unclear, and many shops make you register
before you can buy. In VoltCart a guest buys without an account, and a member who logs in pays a lower
price. We finished every core requirement of the brief, and three advanced features from its list:
order lookup for guests, a low-stock report, and a cart and filters that work without reloading.

**Slide 3 · Three actors (0:25)**
There are three actors. A guest browses, uses the cart, checks out and tracks an order with its code
and e-mail. A member can do all of that, and gets the member price, a profile and an order history.
The administrator manages the catalogue, orders, customers and the coupon, and reads the sales report.

**Slide 4 · Technology we used (0:30)**
The backend is PHP 8.3 with Laravel 11, Eloquent, and service classes that hold the business rules.
The pages are Blade templates with our own CSS and plain JavaScript; the cart and filters use fetch,
with no front-end framework. Data is in MySQL, built with migrations and seeders. We have 145 PHPUnit
tests and 55 manual test cases, and every change went through a GitHub pull request and a code review.

**Slide 5 · Business rules: prices, cart and coupon (0:40)**
Every product has a guest price and a lower member price, and the server works the price out again at
every step; an order keeps the name and price that were paid. Only visible products in stock can be
bought, from one up to the stock, and the stock is checked again at checkout. Placing an order takes
the stock, and cancelling returns it. A guest cart is merged into the member cart at login. There is
one coupon per order: VOLT200K takes 200,000 dong off orders from 3 million, and it is removed by
itself if the cart drops below that. Delivery is 30,000 dong, so the total is the subtotal minus the
discount plus delivery.

**Slide 6 · Business rules: orders, accounts and admin (0:40)**
A new order is Pending, then Confirmed, Shipping and Completed. It can be cancelled only while Pending
or Confirmed, which puts the stock back, and Completed and Cancelled are final; the customer sees
every new status. Guests buy without an account, e-mails are unique and passwords hashed, a locked
account cannot log in, and members see only their own orders. Only admins open the admin area, a
product that was sold is hidden instead of deleted, the coupon has a value, a minimum and an on-off
switch, and revenue counts completed orders only.

**Slide 7 · Architecture and database (0:30)**
A request goes through the route, the middleware, a form request and a thin controller to a service
that holds the business rules, then the model and MySQL. The database has 13 tables, built with
migrations. Prices are only worked out on the server, an order is placed in one transaction with
locked rows, order lines copy the name and price, and the guest cart is found by the session id and
merged at login.

**Slide 8 · Numbers for the owner (her part) (0:15)**
That was the theory. Now my own part of the code: the dashboard, the revenue report, the low-stock
report and the customer account.

**Slide 9 · Revenue counts completed orders only (0:30)**
Revenue only counts completed orders, because a pending or cancelled order is not money yet.
ReportService::summary() gives the totals on the dashboard: orders, revenue, customers, products,
pending orders and low stock. When an order is marked Completed, the revenue on the dashboard goes up.

**Slide 10 · Revenue by day, week or month (0:25)**
The report groups the revenue of completed orders by day, week or month, and a period without orders
shows zero instead of disappearing. RevenueReportRequest checks the date range: if the end date is
before the start date, the form shows an error in Vietnamese.

**Slide 11 · Low-stock report (0:25)**
The low-stock report is one of the advanced features from the brief. ReportService::lowStock() lists
the products with five or fewer items left, fewest first, so the owner knows what to reorder. The
limit is one constant, LOW_STOCK_LIMIT, and the dashboard counts the same products.

**Slide 12 · Profile and order history (0:25)**
A member can update their name, phone and address in the profile, and checkout fills them in next
time. The order history only shows the member's own orders, with the status the admin last set, so
when the admin completes an order, the customer sees "Hoàn thành". The order page also lists every item and shows a delivery progress bar. Now Mẫn presents the customer
interface.

### Mẫn · Customer interface (2:20) · slides 13–18

**Slide 13 · From search to checkout (0:20)**
Hello, my name is Nguyễn Minh Mẫn, and I developed the customer interface for VoltCart. I'll show how
a shopper finds a product, checks its price, adds it to the cart, and goes to checkout as a guest.

**Slide 14 · A shared layout for the storefront (0:25)**
I used Laravel Blade to build one shared layout for the header, search bar, menu, cart and footer. The
yield directive marks where each page inserts its own content. Our brand colours are CSS variables, so
I can change them in one place, and the product card is a separate Blade partial, so the home page and
the catalogue use the same card.

**Slide 15 · Search, filters and sorting (0:25)**
The filter controls are a separate view. When a shopper changes a filter, JavaScript sends the
selection to the server with fetch, the server returns HTML, and DOMParser picks out the new results,
so the list and the count change without reloading the page. When nothing matches, the page says so
and offers a way back to all products.

**Slide 16 · ASUS Vivobook 15 OLED: the product page (0:20)**
The controller passes the product to Blade, which shows the images, description, specifications, both
prices and the stock status. A guest pays 18,490,000 dong for this laptop, and a member saves 800,000.
If the product sells out, Blade disables the Add to Cart button.

**Slide 17 · The cart updates without a page reload (0:25)**
The cart uses AJAX. Add to Cart sends the product ID and quantity with the Fetch API, and the server
answers with JSON, which updates the cart count and the totals. If a quantity is higher than the
stock, the browser shows an error and puts back the previous quantity, and the server checks the stock
again as well.

**Slide 18 · Checkout for guests and members (0:25)**
Checkout is a Blade form. It is sent as a POST request with a CSRF token, and a hidden expected_total
field carries the total the shopper saw, so the server can check it. A guest fills in name, e-mail,
phone and address without an account; for a member, the saved details are filled in, and if validation
fails, old() keeps what the shopper typed. Now Thành explains what happens on the server.

### Thành · Backend core (2:40) · slides 19–24

**Slide 19 · Behind every order (0:15)**
Hello, I'm Nguyễn Công Thành, the team leader. Mẫn showed the pages; I built what happens on the
server behind them: the price rule, the cart and the coupon, placing an order, login, the guest order
lookup and access control.

**Slide 20 · One rule for every price (0:25)**
Every price comes from one method, priceFor() in PricingService. If someone is logged in, it returns
the member price; otherwise, the guest price. The cart, the checkout and the order all call it, and
the browser never sends a price, so nobody can change a price with DevTools. The ASUS laptop Mẫn
showed costs 18,490,000 dong for a guest and 17,690,000 for a member.

**Slide 21 · Cart total and the coupon (0:30)**
CartService::summary() calculates the cart: the subtotal, the coupon check, the discount, 30,000 dong
for delivery, and the total. CouponService::findUsable() checks that the code exists, is switched on,
and that the subtotal reaches the minimum. Our coupon VOLT200K takes off 200,000 dong from 3 million.
With only a mouse at 2,490,000 the code is refused, and the message says 510,000 more is needed. If
the cart later falls below the minimum, the coupon is removed by itself, with a notice.

**Slide 22 · Placing an order safely (0:30)**
An order is placed in one database transaction. createOrder() locks the cart and the products with
lockForUpdate(), so two people cannot buy the last item at the same time. It checks the stock again,
recalculates the prices, and compares the total with expected_total, the total the customer saw. Then
it copies the names and prices into the order lines and takes the items out of stock. If anything
fails, nothing is saved. The order code is VC, the date, and the number of the order that day.

**Slide 23 · Logging in keeps the guest cart (0:30)**
When a guest logs in, store() first reads the guest session id, because Laravel gives the session a
new id at login. Then mergeGuestCart() moves the guest cart into the member's cart, and
session()->regenerate() renews the session. A wrong e-mail and a wrong password get the same message,
with five tries a minute. So a MacBook added as a guest is still in the cart after login, now at the
member price, and the checkout form is filled in from the profile.

**Slide 24 · Order lookup and access control (0:30)**
A guest has no account, so they find an order with its code and their e-mail. Every failure gets the
same message, there are five tries a minute, and the e-mail is compared in lower case. For access
control, every admin route needs auth and admin. EnsureUserIsAdmin gives everyone else a 403,
EnsureAccountIsActive logs out a locked account, and a member can only open their own orders.

### Khôi · Administrator area (1:45) · slides 25–29

**Slide 25 · Running the store (0:10)**
Hello, I'm Lương Nhất Khôi. I built the administrator area, where the shop owner manages products,
categories, orders, customers and the coupon.

**Slide 26 · Products with safe rules (0:25)**
When the admin saves a product, ProductRequest checks the data. The member price must not be higher
than the guest price, up to eight images are allowed, each jpg, png or webp and at most 2 MB, and the
stock is a whole number from zero. The admin can search for a product by name, change its price, stock
or images, and save. Error messages appear in Vietnamese next to the field.

**Slide 27 · Hidden, not deleted (0:20)**
destroy() refuses to delete a product that has been sold, because old orders still point to it; the
admin can hide it instead, and it disappears from the shop. Categories work the same way: a category
can be created and renamed, but one that still has products cannot be deleted.

**Slide 28 · Orders follow the status flow (0:25)**
The admin order controller does not change the status itself. It calls OrderService::changeStatus(),
so the status rules and the stock return live in one place. The order page only shows buttons for the
allowed next steps and asks for confirmation. Orders can be searched by code, e-mail or phone, and
filtered by status. Completed and Cancelled are final, and cancelling an order puts its stock back.

**Slide 29 · Customers and the coupon (0:25)**
The customer page lists only customers, so an admin can never be locked. When the admin locks a
customer, that customer cannot log in until they are unlocked. Our shop has one coupon. CouponRequest
checks the code, the discount and the minimum order, and the admin can switch it on or off. VOLT200K
takes 200,000 dong off an order of at least 3 million. That is the end of our presentations; now we
show everything together in a live demo.

### Live demo · Mẫn (1:30)

*[`app.blade.php`, `product-filters.js`, `cart.js`, a few seconds each]* I start with the customer
side. *[Home page]* The header, the banner and the featured products. *[Laptop, ASUS, 16 GB, price low
to high]* The list changes without reloading. *[Search "zzzz"]* Nothing matches, so the page says so
and offers to clear the filters. *[ASUS Vivobook 15 OLED]* Both prices and the stock badge. *[Add to
cart]* The cart count changes without a reload. *[Cart: 2, then 1, then 30]* The total follows the
quantity; 30 is more than the stock, so the error appears and the quantity goes back to 1. *[DevTools,
iPhone 12 Pro]* On a phone, the filters fold into one button and the cart still fits. Thành continues
with this cart.

### Live demo · Thành (2:00)

*[`CartService`, `OrderService`, `LoginController`, a few seconds each]* Now the server side. *[Cart
with one mouse, VOLT200K]* Refused: 510,000 dong more is needed. *[Add the laptop]* Now it is
accepted: minus 200,000. *[Remove the laptop]* The code is removed by itself, with a notice. *[Laptop
back, checkout as a guest, cash on delivery]* A wrong phone number gives an error in Vietnamese;
corrected, here is the confirmation with the order code. *[Add a MacBook as a guest, log in as Lê
Hoàng Nam]* The MacBook is in Nam's cart at the member price, the form is filled in, I choose bank
transfer, and the order is placed. *[Log out, "Tra cứu đơn hàng"]* The guest order's code with the
e-mail in capitals still finds it. *[As Nam: /admin, then another member's order]* Both give 403. Khôi
continues in the admin area.

### Live demo · Khôi (1:45)

*[`ProductRequest`, the admin `OrderController`, a few seconds each]* Now the administrator area.
*[Products, "iPhone", edit]* A member price above the guest price is refused; I put it back, change
the stock, upload an image and save. *[Delete a product with orders]* Refused, so I hide it.
*[Categories]* "Tablets" is created, renamed and deleted; deleting "Laptop" is refused. *[Orders,
hoa.member@example.com]* The Pending order goes to Confirmed, then Shipping, with a confirmation each
time. Nam's Confirmed order is cancelled, and the stock goes back up. *[Customers]* Phạm Gia Huy is
locked, and his login is refused; I unlock him. *[Coupons]* VOLT200K off, then on. Hòa shows the
reports.

### Live demo · Hòa (1:00)

Last, the reports and the account; the code was on my slides. *[Dashboard, as the admin]* These are
the totals. Revenue counts completed orders only, so when I mark Huy's Shipping order Completed, the
revenue goes up. *[Reports]* The last 30 days, day by day. *[Low stock]* The products with five or
fewer left. *[Log in as Huy, profile]* I change his phone and address and save, and in his history the
order is now "Hoàn thành". That is the whole demo.

### Closing · Thành (0:05) · slide 30

**Slide 30 · Thank you for watching (0:05)**
That is VoltCart. Thank you for watching.

## 6. Editing and upload (editor: Hòa, checked by Thành)

1. CapCut Desktop: put the clips in this order: Hòa, Mẫn, Thành, Khôi, the live demo, then the closing.
2. Cut waiting time and mistakes; speed up long typing (2–4×). Never cut in a way that hides an error.
3. The live demo comes right after slide 29 (Khôi); slide 30 (thank you) is the last clip.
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

## 7. Checklist before upload

- [ ] Between 15 and 20 minutes; every member appears on a live camera, whose first slide shows their name.
- [ ] Each feature: the code first, then the running feature.
- [ ] Hòa presents the theory with slides (slides 1–7), then her own part (slides 8–12).
- [ ] No password, `.env` or other secret is visible.
- [ ] Shown: a guest purchase with the coupon, a member purchase at the member price, admin products,
      orders and report, one responsive view and one AJAX action.
- [ ] The Drive link opens in a private window, with view and download.
- [ ] `VIDEO/DEMO_LINK.txt` updated and pushed before the end of 19/12.
