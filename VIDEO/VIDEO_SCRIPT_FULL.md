# VoltCart: script for the full project video

Slides: `VoltCart_Video_Full_v2.pptx` (47 slides). Talk 23:40, demo 9:00, about 32 and a half minutes in total. The spoken lines are also in the notes of each slide.

## Before recording

- Open the shop once a few minutes before.
- In the admin product list, hide the test product "macbook m6 512GB 1TB" before recording.
- Use two windows: a normal one for the guest and the member, a private one for the admin.
- The demo accounts are in `DOCUMENTATION/SETUP.md`. Log in without showing a password.
- Do one full rehearsal of the demo. Undo what you change: unlock the customer, switch the coupon on.
- Set the browser zoom to 110–125% and turn notifications off.

| Part | Who | Slides | Time |
|---|---|---|---|
| Theory | Huỳnh Nhật Hòa | 1–11 | 6:30 |
| Reports, account and QA | Huỳnh Nhật Hòa | 12–17 | 2:45 |
| Customer interface | Nguyễn Minh Mẫn | 18–30 | 6:25 |
| Backend core | Nguyễn Công Thành | 31–38 | 4:20 |
| Administrator area | Lương Nhất Khôi | 39–45 | 3:20 |
| Demo | Nguyễn Công Thành | – | 9:00 |

## Spoken lines

### Hòa · Theory

**1. VoltCart** (0:30)

> Hello, we are team WEB_2627302_10, and this is VoltCart, an online store for smartphones, laptops and accessories, built with Laravel. I'm Huỳnh Nhật Hòa, and I worked on the reports, the customer account and the tests. I present the theory first. Then Mẫn presents the customer interface, Thành the backend core, and Khôi the administrator area. At the end, Thành shows the whole system in a live demo.

**2. The problem, our answer and the scope** (0:35)

> When you buy technology online, the final price is often unclear, and many shops make you register before you can buy. In VoltCart a guest buys without an account, and a member who logs in pays a lower price. We finished every core requirement of the brief, and three advanced features from its list: order lookup for guests, a low-stock report, and a cart and filters that work without reloading. We also added one extra: a chat with the shop.

**3. Our team and who built what** (0:30)

> There are four of us. I present the theory, and I built the dashboard, the revenue and low-stock reports, the customer account, the sample data and the test cases. Mẫn built the customer interface. Thành is the team leader and built the backend core: prices, the cart and coupon, orders, login, security and the automated tests. Khôi built the administrator area. We also made one extra beyond the brief: a chat, by Mẫn and Khôi.

**4. Three actors** (0:20)

> There are three actors. A guest browses, uses the cart, checks out and tracks an order with its code and e-mail. A member can do all of that, and gets the member price, a profile and an order history. The administrator manages the catalogue, orders, customers and the coupon, and reads the sales report.

**5. Technology we used** (0:30)

> The backend is PHP 8.3 with Laravel 11, Eloquent, and service classes that hold the business rules. The pages are Blade templates with our own CSS and plain JavaScript; the cart and filters use fetch, with no front-end framework. Data is in MySQL, built with migrations and seeders. We have 145 PHPUnit tests and 55 manual test cases, and every change went through a GitHub pull request and a code review.

**6. Business rules: prices, cart and coupon** (0:50)

> Every product has a guest price and a lower member price, and the server works the price out again at every step; an order keeps the name and price that were paid. Only visible products in stock can be bought, from one up to the stock, and the stock is checked again at checkout. Placing an order takes the stock, and cancelling returns it. A guest cart is merged into the member cart at login. There is one coupon per order: VOLT200K takes 200,000 dong off orders from 3 million, and it is removed by itself if the cart drops below that. Delivery is 30,000 dong, so the total is the subtotal minus the discount plus delivery.

**7. Business rules: orders, accounts and admin** (0:40)

> A new order is Pending, then Confirmed, Shipping and Completed. It can be cancelled only while Pending or Confirmed, which puts the stock back, and Completed and Cancelled are final; the customer sees every new status. Guests buy without an account, e-mails are unique and passwords hashed, a locked account cannot log in, and members see only their own orders. Only admins open the admin area, a product that was sold is hidden instead of deleted, the coupon has a value, a minimum and an on-off switch, and revenue counts completed orders only.

**8. Laravel MVC in layers** (0:20)

> VoltCart follows Laravel MVC in layers. Blade pages and a little JavaScript in the browser; 60 routes behind middleware; 21 thin controllers with 10 form requests that check the input; six services that hold every business rule; Eloquent models; and MySQL. Because the rules live in the services, no page can skip one.

**9. Data flow 1: one click on "Add to cart"** (0:45)

> Here is how data moves in one request. When a shopper clicks Add to cart, quick-cart.js sends a fetch POST to /cart/items with the product id, the quantity and the CSRF token. The route and the middleware start the session and check the token. CartController::store() validates the input and calls CartService::add(), which locks the cart in a transaction, checks the product is on sale and in stock, and writes the line into carts and cart_items. The answer comes back as JSON from summary(), with the count and the totals at today's price, and the JavaScript updates the page without reloading. The browser only sends an id and a quantity, never a price.

**10. Data flow 2: the life of an order** (0:45)

> This is the life of an order. Products hold the two prices and the stock. The cart stores only the product id and the quantity, never a price, so a guest who logs in sees the member price at once. At checkout, OrderService locks the rows, checks the stock again, recalculates and compares the total the customer saw. The order then copies the product name and the price into order_items and takes the stock. The admin moves it through the statuses, a cancel returns the stock, and the revenue report counts only completed orders. Because the order keeps its own copy of the price, old orders stay correct when a price changes.

**11. ERD: the 13 tables of VoltCart** (0:45)

> The database has 13 tables, all built with migrations. A category and a brand each have many products, and a product has many images and specifications. A product appears in many cart lines and many order lines. A member has at most one cart, and a guest's cart is found by session id. An order has one or more order lines, and it may belong to a user or to a guest. The coupon can be used by many carts and many orders. For the chat, each member has at most one conversation, and a conversation has many messages, each with a sender. Orders keep their own copy of the product name and price.

### Hòa · Reports, account and QA

**12. Huỳnh Nhật Hòa: Reports, customer account, data and QA** (0:25)

> That was the theory. Now my own part. I'm Huỳnh Nhật Hòa. I built the dashboard, the revenue and low-stock reports, the customer profile and the order history. I also prepared the sample data, 43 products with real photos and 15 orders, wrote the manual test cases, and worked on the documents and this video.

**13. The dashboard: the shop on one page** (0:25)

> The dashboard is the first page the owner sees. ReportService::summary() returns the totals: orders, revenue, customers and products, plus how many orders are waiting and how many products are running low. Below are the revenue of the last seven days and the five newest orders. Revenue counts completed orders only, because a pending or cancelled order is not money yet.

**14. Revenue by day, week or month** (0:25)

> The revenue report groups completed orders by day, by week or by month, and draws a bar for each amount. A day with no orders is still listed with zero, so nothing is missing. RevenueReportRequest checks the dates: the end cannot be before the start, one report covers at most a year, and if you choose nothing you get the last 30 days.

**15. Low-stock report (advanced feature)** (0:20)

> The low-stock report is one of the advanced features in the brief. It lists the products on sale with five or fewer left, the fewest first, so the owner knows what to reorder. The limit is one constant, LOW_STOCK_LIMIT, and the dashboard counts exactly the same products.

**16. Profile and order history** (0:30)

> In the profile, a member updates their name, e-mail, phone and address, and checkout fills them in next time. Changing the e-mail needs the current password, because the e-mail is the login name. The order history shows ten orders a page with a filter for each status, and the detail page has a progress bar, the items and the totals. A member who opens another person's order gets a 403 page.

**17. Smaller features: reports, data and QA** (0:40)

> The smaller things I did. Each status has its own colour and Vietnamese name, and a week cut by the date range says which days it covers. The order detail keeps the name and price that were paid. The phone number is checked. The catalogue is a CSV file that a seeder loads together with the photos, and the sample orders use every status over 30 days, so the reports have data from the start. The 55 manual test cases and the setup guide are in the documents. Next, Mẫn presents the customer interface.

### Mẫn · Customer interface

**18. Nguyễn Minh Mẫn: Customer interface** (0:30)

> Hello, I'm Nguyễn Minh Mẫn, and I built the customer interface: the shared layout, the home page, the product list with search and filters, the product page, the cart, the checkout pages, the order lookup and the error pages. The CSS is written by hand and the JavaScript is plain, with no framework. Every page has a desktop and a mobile layout. I also made the member chat as an extra.

**19. One layout for the whole shop** (0:25)

> Every page of the shop uses one Blade layout. The header, search box, menu, cart count and footer are written once, and each page fills in its own content. The product card is a separate partial, so the home page and the list show the same card. The home page has a banner, the three categories and up to eight featured products.

**20. Design system: one look on every screen** (0:25)

> Before the pages, I made a small design system. Colours, spacing, round corners and shadows are CSS variables in one place, so the desktop and the phone share the same look. Each colour has a meaning: blue is for actions, green for in stock, red for errors. The text always says it too, so colour is never the only sign.

**21. Desktop: room to compare** (0:30)

> On a desktop there is room to compare. The list shows three products in a row, and each card has the RAM, the storage and both prices, so you can compare laptops without opening them. The filter column is sticky: it stays on the left while the products scroll. Cards, buttons and links react to the mouse. The content is at most 1,200 pixels wide, so lines stay easy to read on a big monitor.

**22. Search, filters and sorting without a reload** (0:30)

> A shopper can search by product name or brand, filter by category, brand, RAM and price, and sort by newest or by price. When a filter changes, JavaScript fetches the page from Laravel, DOMParser takes out the results, and only that part of the page is replaced. So the prices and the rules still come from the server. The filters are also written into the address, so a filtered list can be reloaded or sent to a friend.

**23. The product page** (0:30)

> The product page shows the guest price, the member price and the price you pay now, so a guest sees what they would save as a member. The small photos switch the big one, and the specifications come from their own table. It also shows whether the product is in stock. When it sells out, Blade disables the Add to cart button. A hidden or unknown product gives the 404 page.

**24. The cart updates without a reload** (0:35)

> The cart works with AJAX. The cart button on every card adds one item and updates the count in the header, also on cards that appeared after filtering. In the cart, the shopper changes a quantity, removes a line or enters a coupon, and the server answers with JSON that redraws the lines and the totals. If there is not enough stock, a message appears and the old quantity comes back. A lost connection or an expired session is reported too.

**25. Checkout, confirmation and order lookup** (0:30)

> Checkout is one form: name, e-mail, phone, address and the payment method, cash on delivery or bank transfer. A bar at the top shows the three steps: cart, checkout, done. For a member, the saved details are filled in, and after an error old() keeps what was typed. The confirmation page shows the order code, and a guest can use it later on the order lookup page.

**26. Mobile: finding a product** (0:25)

> On a phone, the same website opens in the browser, with nothing to install. The menu becomes one row of five icons with labels, large enough for a finger. The search box takes the full width. The list shows two products in a row. The filters start closed, so the products come first, and one tap opens them. The chat button becomes a small round icon.

**27. Mobile: buying with one hand** (0:30)

> Buying also works with one hand. The product page becomes one column: the photo, the name, the prices, then the button. In the cart and at checkout, the order summary moves below the form. The text in the main fields is 16 pixels, so an iPhone does not zoom in when you tap a field. On a phone 390 pixels wide, the pages do not scroll sideways.

**28. Desktop and mobile: what changes** (0:30)

> This table compares the two. The content and the features are the same; only the layout changes. The menu, the list, the filters, the product page, the cart and the chat button each have a desktop and a mobile form. There is one HTML page and hand-written CSS, and the main layout changes at 1100, 768, 600 and 360 pixels. So it is one responsive website, not a separate app.

**29. Chat with the shop: the member side** (0:30)

> The chat is an extra. It is not in the brief, and our instructor approved it. A logged-in member opens it from the corner of any shop page. The browser asks for new messages every four seconds, only those after the last one it already has, and it stops while the tab is hidden. A message has up to a thousand characters, with at most twenty a minute.

**30. Smaller features: customer interface** (0:35)

> My smaller features. The password can be shown or hidden. Each active filter is a chip that can be removed with one click, and the price has two sliders that stay in step with the number boxes. Brand logos open that brand. The error pages, such as 403 and 404, use the shop's own style. The filters still work without JavaScript, icon buttons have labels for screen readers, and the next page keeps the same search and filters. Next, Thành presents what runs on the server.

### Thành · Backend core

**31. Nguyễn Công Thành: Team leader, backend core** (0:25)

> Hello, I'm Nguyễn Công Thành, the team leader. I designed the database and the project structure, and I built the backend core: the two prices, the cart, the coupon, placing an order, the guest order lookup, register and login, and access control. I also worked on security and the automated tests, and reviewed the code.

**32. One rule for every price** (0:30)

> Every price comes from one method, priceFor() in PricingService. If someone is logged in, it returns the member price; otherwise, the guest price. The product list, the cart, the checkout and the order all call it, and the browser never sends a price, so changing a price in DevTools has no effect. For example, this ASUS laptop costs 18,490,000 dong for a guest and 17,690,000 for a member.

**33. Cart total and the coupon** (0:30)

> CartService::summary() calculates the cart: the subtotal, the coupon check, the discount, 30,000 dong for delivery and the total. CouponService::findUsable() checks that the code exists, is switched on, and that the subtotal reaches the minimum. VOLT200K takes 200,000 dong off from 3 million. With only a mouse at 2,490,000 the code is refused, and the message says 510,000 more is needed. If the cart later drops below the minimum, the coupon is removed by itself, with a notice.

**34. Placing an order safely** (0:35)

> An order is placed in one database transaction. createOrder() locks the cart and the products with lockForUpdate(), so two people cannot buy the last item at the same time. It checks the stock again, recalculates the prices, and compares the total with expected_total, the total the customer saw. Then it copies the names and prices into the order lines and takes the items out of stock. If anything fails, no order is saved. The order code is VC, the date, and the number of the order that day.

**35. Logging in keeps the guest cart** (0:35)

> When a guest logs in, store() first reads the guest session id, because Laravel gives the session a new id at login. Then mergeGuestCart() moves the guest cart into the member's cart; if a product is in both, the quantities are added up, but never above the stock. After that the session is renewed. A wrong e-mail and a wrong password get the same message, with five tries a minute. So a MacBook added as a guest is still in the cart after login, now at the member price.

**36. Order lookup and access control** (0:30)

> A guest has no account, so they find an order with its code and their e-mail. Every failure gets the same message, there are five tries a minute, and the e-mail is compared in lower case. For access control, every admin route needs auth and admin. EnsureUserIsAdmin gives everyone else a 403, EnsureAccountIsActive logs out a locked account, and a member can only open their own orders.

**37. Security and automated tests** (0:35)

> For security, passwords are hashed with bcrypt and must be strong; common passwords are refused. Every form has a CSRF token, Blade escapes what users type, and Eloquent binds the values, which stops SQL injection. Login, sign-up, coupons, order lookup and chat have a limit per minute. A member cannot become an admin by changing the profile form. We have 145 automated tests for the services, the pages and these security rules. They run on a separate test database, and they all pass.

**38. Smaller features: backend and teamwork** (0:40)

> My smaller features. An e-mail can have one account, and capital letters do not matter. A member can stay logged in. After login, an admin lands on the dashboard and a member in the shop. A second click on Place order does not create a second order, and if a price changed during checkout, the customer is asked to check again. The coupon code works in small letters too. Form errors are in Vietnamese. For the team, I set up the Git workflow: feature branches, pull requests and a review before each merge. Next, Khôi presents the administrator area.

### Khôi · Administrator area

**39. Lương Nhất Khôi: Administrator area** (0:20)

> Hello, I'm Lương Nhất Khôi, and I built the administrator area. The owner manages products with their images, prices and stock, the categories, the orders and their status, the customers, and the coupon. The shop's chat inbox is an extra. Every page here needs a login and the admin role.

**40. Products: images, prices and stock** (0:30)

> In the product list, the admin searches by name, adds a product or edits one: the category, brand, two prices, stock, description, specifications and images. ProductRequest checks everything before saving. The member price cannot be higher than the guest price, and up to eight images can be uploaded at a time, jpg, png or webp, 2 MB each. The admin chooses the main photo, marks a product as featured on the home page, and shows or hides it.

**41. Hidden, not deleted** (0:25)

> destroy() refuses to delete a product that has been sold, because old orders still point to it. The admin hides it instead, and it disappears from the shop. A category can be created, renamed and switched off, which hides its products from the shop. A category that still has products cannot be deleted, and the message tells the admin to switch it off.

**42. Orders follow the status flow** (0:30)

> The admin finds an order by code, e-mail or phone, or filters by status. The order page shows the customer, the items and the totals, and only the buttons for the next allowed steps, with a question before each change. The controller does not change the status itself. It calls OrderService::changeStatus(), which checks the move and returns the stock when an order is cancelled. Completed and Cancelled are final.

**43. Customers and the coupon** (0:30)

> The customer page lists customers only, so an admin can never be locked. The admin searches by name, e-mail or phone, opens a customer to see their orders, and locks or unlocks the account. A locked customer is logged out and cannot log in. For the coupon, the admin sets the discount and the minimum order, and switches it on or off. VOLT200K takes 200,000 dong off from 3 million.

**44. Chat with the shop: the admin inbox** (0:25)

> This is the other side of the chat, also an extra. The admin has one inbox, sorted by the newest message, with the number of unread messages. The list can be searched or filtered to unread only. ChatService checks who is asking: a member sees only their own conversation, and the reply comes from the shop, so the admin's name stays private.

**45. Smaller features: administrator area** (0:40)

> My smaller features. The price field shows separators while typing. Typing a name like MacBook Pro 16GB 1TB fills in the RAM and the storage, and storage can be written in GB or TB. If an item is sold while the edit form is open, saving the form does not undo the sale. Deleting, locking and each status change ask first, and every action shows a message. Long lists have pages that keep the search. Members follow the status in a progress bar on their order. That is our presentation. Now Thành will demo the website.

## Demo

The demo is on the website, without slides. After slide 45, switch to the browser and follow `DEMO_SCRIPT.md` (9:00). It has its own opening and closing lines, so slides 46 and 47 are not presented.
