# VoltCart: detailed demo script

A live demo on the website only, with no slides. About 9 minutes, presented by **Nguyễn Công Thành** alone, playing the guest, the member and the admin in turn.

One order links all four parts: a guest places it, the admin completes it, and the revenue goes up.

Each step has three parts: **Do** (the action), **See** (what must appear) and **Say** (the words to read). The website is in Vietnamese, so button names are kept in Vietnamese with the English meaning next to them.

## 1. Preparation (about 10 minutes, not recorded)

### Two browser windows

| Window | Used for | Open at |
|---|---|---|
| **A**: normal window | The guest, then the member Lê Hoàng Nam | Home page, **logged out** |
| **B**: private window | The admin | Login page |

### Check before recording

- [ ] The website opens. If you record on the deployed site, finish before its scheduled stop.
- [ ] Window B: open **Sản phẩm** (Products), search `macbook m6`, click **Sửa** (Edit), set the status to **Ẩn** (Hidden), click **Lưu** (Save). This is a test product at the top of the laptop page.
- [ ] **Mã giảm giá** (Coupons): VOLT200K is **Đang bật** (On).
- [ ] **Khách hàng** (Customers): Phạm Gia Huy and Lê Hoàng Nam are **Hoạt động** (Active).
- [ ] Log out in window B.
- [ ] Window A: log in as Lê Hoàng Nam, empty the cart, then log out.
- [ ] Window A, logged out: the cart shows **(0)**.
- [ ] Zoom 110–125%, notifications off, other tabs closed.
- [ ] Notepad is open for the order code.

The accounts are in `DOCUMENTATION/SETUP.md`. While recording, do not click **Hiện** (Show) in the password field.

### Text to type

| Field | Type |
|---|---|
| Full name | `Trần Minh Anh` |
| E-mail | `minhanh@example.com` |
| Wrong phone number | `123` |
| Correct phone number | `0901234567` |
| Address | `12 Nguyễn Huệ, Quận 1, TP.HCM` |
| Coupon | `volt200k` |

---

**Opening (0:15, window A on the home page)**
- Do: keep the home page on screen and do not click yet.
- Say: "Hello, I'm Nguyễn Công Thành. I will demo the whole VoltCart system. One order links every part: I buy a product as a guest, complete the order as the admin, and at the end the revenue goes up."

---

## 2. Part 1: customer interface (2:15, window A, as a guest)

**1.1 Home page (0:15)**
- Do: open the home page and scroll slowly to the categories and featured products.
- See: the banner, three categories and up to 8 featured products.
- Say: "I start with the customer interface, built by Mẫn. This is the home page. A guest sees the three categories and the featured products right away, without logging in."

**1.2 Filter and sort (0:30)**
- Do: click **Laptop**. Open **Thương hiệu** (Brand) and tick **ASUS**. Tick **16 GB**. Choose **Giá thấp đến cao** (Price: low to high).
- See: the number of products and the list change without a page flash. Two ASUS laptops are left, with the Vivobook first.
- Say: "I want an ASUS laptop with 16 gigabytes of RAM, cheapest first. The list changes without reloading the page. The filters are in the address, so I can send this link to a friend."

**1.3 Remove filters, desktop layout (0:20)**
- Do: click × on the **16 GB** and **ASUS** chips above the list. Scroll down.
- See: the list is long again and the filter column stays on the left.
- Say: "One click removes a filter. On a desktop there are three products in a row, and the filters stay on the left while I scroll."

**1.4 Product page (0:20)**
- Do: type `vivobook 15 oled` in the search box at the top and open the **16GB 512GB** version (there are two; do not open the 8GB one).
- See: guest price **18.490.000 ₫**, member price **17.690.000 ₫**, and **Còn hàng** (In stock).
- Say: "This page shows both prices. A guest pays 18 million 490 thousand dong. A member pays 17 million 690 thousand, so a member saves 800 thousand."

**1.5 AJAX cart (0:20)**
- Do: click **Thêm vào giỏ hàng** (Add to cart). Open the cart. Click **+**, then **−**. Click **Xóa** (Remove).
- See: the cart count becomes 1, the total follows the quantity, and the cart is empty at the end.
- Say: "The quantity and the total change without a reload. I remove this product, because I want to test the coupon with a cheaper one first."

**1.6 Phone layout (0:30)**
- Do: press **F12**, then **Ctrl + Shift + M**, and choose an iPhone (on a Mac: Cmd + Option + I, then Cmd + Shift + M). Reload. Open the home page, then **Laptop**. Open and close **Bộ lọc sản phẩm** (Product filters). Open a product. Close the tools.
- See: the menu is one row of icons, two products in a row, folded filters, and a product page in one column.
- Say: "This is the same website on a phone screen. The menu fits in one row, there are two products in a row, and the filters are folded so the products come first. Next, I will place an order."

---

## 3. Part 2: ordering and access control (2:40, window A, guest then member)

**2.1 Coupon refused (0:20)**
- Do: search `mx master`, add **Logitech MX Master 3S** to the cart and open the cart. Type `volt200k` and click **Áp dụng** (Apply).
- See: "Mã VOLT200K áp dụng cho đơn từ 3.000.000 ₫. Mua thêm 510.000 ₫ để dùng mã." (The code needs an order of 3,000,000 ₫; buy 510,000 ₫ more.)
- Say: "This is the backend part, which I built. This mouse costs 2 million 490 thousand. The coupon needs 3 million, so it is refused. The message says I need 510 thousand more."

**2.2 Coupon accepted (0:20)**
- Do: search `vivobook 15 oled`, add the **16GB 512GB** version, open the cart and apply the code again.
- See: discount **200.000 ₫**, delivery **30.000 ₫**, total **20.810.000 ₫**.
- Say: "With the laptop, the order is large enough. The code also works in small letters. The total is the subtotal, minus the discount, plus delivery, and the server works it out."

**2.3 Order without an account (0:35)**
- Do: click **Tiến hành thanh toán** (Checkout). Fill in the form with the phone number `123` and click **Đặt hàng** (Place order). Change the number to `0901234567`, keep **Thanh toán khi nhận hàng** (Cash on delivery) and click **Đặt hàng** again.
- See: first, the browser points at the phone field. Then **Đặt hàng thành công!** (Order placed) and a code like `VC-20261223-000X`.
- Say: "A guest can order without an account. A wrong phone number is stopped at once, and the server checks it too. After the order, the guest gets a code with the date and the number of the order that day."
- **Copy the order code to Notepad. You need it in steps 2.4 and 3.4.**

**2.4 Order lookup (0:25)**
- Do: at the bottom of the page, click **Tra cứu đơn hàng** (Order lookup). Paste the code, type `sai@example.com` and click **Tra cứu** (Look up). Then type `MINHANH@EXAMPLE.COM` and click again.
- See: first "Không tìm thấy đơn hàng với mã đơn và email này." (No order found.) Then the order opens with the status **Chờ xác nhận** (Pending).
- Say: "A wrong code and a wrong e-mail give the same message, so nobody can guess order codes. The e-mail also works in capital letters."

**2.5 Login keeps the cart (0:40)**
- Do: search `macbook air m3`, add the **13 inch 8GB 256GB** version and open the cart to show the guest price. Click **Đăng nhập** (Log in) and log in as Lê Hoàng Nam. Open the cart, then **Tiến hành thanh toán**.
- See: the price goes from **24.990.000 ₫** to **23.990.000 ₫**, with "Đang áp dụng giá thành viên" (Member price applied). The name, phone and address are already filled in.
- Say: "I added this MacBook as a guest. After I log in, it is still in the cart, and it now has the member price, 1 million less. My delivery details are filled in for me."
- **Do not click Đặt hàng.**

**2.6 Access control (0:20)**
- Do: still as Nam, add `/admin` after the website address and press Enter. Then go back to the home page.
- See: the **403** error page.
- Say: "A member cannot open the admin area. Next, I switch to the admin and process the order I placed."
- **Keep Nam logged in on window A.**

---

## 4. Part 3: administrator area (2:20, window B, as the admin)

**3.1 Admin login (0:15)**
- Do: log in with the admin account.
- See: **Tổng quan** (Dashboard) opens directly.
- Say: "This is the administrator area, built by Khôi. After login, the admin goes straight to the dashboard. The revenue is now …" (**read the number aloud** and write it in Notepad).

**3.2 Edit a product (0:30)**
- Do: open **Sản phẩm**, search `vivobook 15 oled` and click **Sửa** on the **16GB 512GB** version. Clear the member price, type `19000000` and click **Lưu**.
- See: the field shows `19.000.000` while typing. After saving: "Giá thành viên không được cao hơn giá khách." (The member price cannot be higher than the guest price.)
- Say: "The price field adds the separators while I type. A member price above the guest price is refused."
- Click **← Danh sách** (Back to list) to leave. The old price is kept.

**3.3 A sold product cannot be deleted (0:20)**
- Do: search `vivobook 15 oled` again, click **Xoá** (Delete) on the **16GB 512GB** version and click OK. Open **Danh mục** (Categories), click **Xoá** on Laptop and click OK.
- See: two messages that refuse, and say to hide the product or switch off the category.
- Say: "This laptop was just sold, so it can be hidden but not deleted. That keeps old orders correct. A category that still has products cannot be deleted either."
- **Do this only after you have ordered this laptop in step 2.3, and check that it is the 16GB version.** Do not try another product: one that was never sold is really deleted.

**3.4 Process the order (0:35)**
- Do: open **Đơn hàng** (Orders), paste the order code from Notepad, click **Lọc** (Filter) and open the order. Click **Chuyển sang "Đã xác nhận"** (Confirmed), then **"Đang giao hàng"** (Shipping), then **"Hoàn thành"** (Completed), and click OK each time.
- See: the status changes step by step. At the end: "Đơn đã ở trạng thái cuối, không thể thay đổi." (Final status, no more changes.)
- Say: "This is the order I just placed as a guest. The page shows only the steps that are allowed, and it asks before each change. A completed order cannot be changed again."

**3.5 Customers and the coupon (0:20)**
- Do: open **Khách hàng**, click **Khoá** (Lock) on **Phạm Gia Huy**, OK, then **Mở khoá** (Unlock), OK. Open **Mã giảm giá**, click **Tắt** (Off), then **Bật** (On).
- See: each status changes and then goes back.
- Say: "The admin can lock a customer, and a locked customer cannot log in. The coupon can be switched on or off."
- **Unlock the customer and switch the coupon on before the next step.** Do not lock Lê Hoàng Nam by mistake.

**3.6 Extra feature: chat (0:20, both windows)**
- Do: in window A, as Nam, click **Chat với VoltCart**, type `Shop ơi, laptop này còn hàng không?` (Is this laptop in stock?) and press Enter. Switch to window B, open **Tin nhắn** (Messages), choose Lê Hoàng Nam, reply `Dạ còn hàng ạ.` (Yes, it is.) and press Enter. Go back to window A.
- See: the reply appears after a few seconds, without a reload.
- Say: "The chat is an extra feature, by Mẫn and Khôi. A member asks a question on the page, the shop replies, and new messages appear after a few seconds. Now let's see the result in the reports."

---

## 5. Part 4: reports and account (1:20)

**4.1 Revenue went up (0:20, window B)**
- Do: open **Tổng quan**.
- See: the revenue is exactly **20.810.000 ₫** higher than the number you read in step 3.1.
- Say: "Hòa built the reports. The revenue was …, and now it is …. It went up by 20 million 810 thousand dong, exactly the order I just completed. Only completed orders count as revenue."

**4.2 Revenue report (0:20, window B)**
- Do: click **Xem báo cáo** (View report). Change **Nhóm** (Group) to **Theo tuần** (By week), then **Theo tháng** (By month), and click **Xem** (View) each time. Set **Đến ngày** (To) before **Từ ngày** (From) and click **Xem**.
- See: the table is grouped by week, then by month. The wrong dates give "Đến ngày phải từ "từ ngày" trở về sau." (The end date must not be before the start date.)
- Say: "The report can be grouped by day, week or month. If the end date is before the start date, the system shows an error."

**4.3 Low stock (0:10, window B)**
- Do: open **Sắp hết hàng** (Low stock).
- See: products with 5 or fewer left, the lowest first.
- Say: "These products have five or fewer left, so the owner knows what to reorder."

**4.4 Profile and order history (0:30, window A)**
- Do: close the chat and click **Tài khoản** (Account) to open **Hồ sơ cá nhân** (Profile). Open **Lịch sử đơn hàng** (Order history), filter by **Hoàn thành** and click **Xem chi tiết** (View details) on an order.
- See: Nam's details, a list with completed orders only, and a progress bar on the detail page.
- Say: "A member can edit the profile, filter orders by status and follow each order. Members see only their own orders. That is the whole VoltCart system."

**Closing (0:10, window A)**
- Do: click the VoltCart logo to go back to the home page and stop there.
- Say: "That was VoltCart, by our team. Thank you for watching."

---

## 6. If something goes wrong

| Problem | What to do |
|---|---|
| Lookup or login says to try again later | Only 5 tries a minute are allowed. Wait one minute and cut that part. |
| "Phiên đã hết hạn" (Session expired) or a 419 page | Reload the page and repeat the step. |
| The coupon code does not exist | It is switched off. Open **Mã giảm giá** and click **Bật**. |
| Nam's cart has other products | The old cart was not emptied. Remove them and repeat step 2.5. |
| The revenue did not go up by exactly 20.810.000 ₫ | Another order was completed too. Open the order from step 2.3 and show its total. |
| You need a break | Record the four parts as separate clips and join them later. Do not close the windows between clips. |
| You make a mistake while speaking | Stop for 3 seconds, say the whole sentence again, and cut it later. |

## 7. After recording

- [ ] Phạm Gia Huy is **Hoạt động** (Active).
- [ ] VOLT200K is **Đang bật** (On).
- [ ] Both windows are logged out.
- [ ] Watch the video: no password is shown, the text is readable and the sound is clear.
