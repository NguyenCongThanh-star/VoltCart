# VoltCart – Business Analysis

> Working document of the team. The diagrams are in the [`diagrams/`](diagrams/) folder.
> The final requirements submitted at Checkpoint 02 are in
> [`checkpoints/Checkpoint_02/FUNCTIONAL_REQUIREMENTS.md`](../checkpoints/Checkpoint_02/FUNCTIONAL_REQUIREMENTS.md).

## 1. Actors

| Code | Actor | Who | Rights |
|---|---|---|---|
| A1 | Guest | Visitor who is not logged in | Browse, search and filter products; use the cart; order at the **guest price**; register, log in |
| A2 | Member | Customer who is logged in | Everything A1 can do, plus: buy at the **member price**, edit the profile, see the order history, chat with the store |
| A3 | Administrator | Person who runs the store | Manage products, categories, orders, customers and coupons; answer chat; see the dashboard and reports |

A1 and A2 are two forms of the parent actor "Customer". There is no external actor: payment is simulated and the system sends no email.

## 2. Features

### 2.1 Customer side (core)

| Code | Feature | Description | Actor |
|---|---|---|---|
| C-01 | Home page | Banner, featured products, category menu | A1, A2 |
| C-02 | Product list | Products by category (Smartphones, Laptops, Accessories), with paging | A1, A2 |
| C-03 | Search | Search box in the header of every page; searches product name and brand; shows the number of results; says when nothing is found | A1, A2 |
| C-04 | Filter and sort | Filter by brand, price range and RAM; sort by price or newest; works with the keyword | A1, A2 |
| C-05 | Product detail | Images, description, specifications, guest price and member price, stock status | A1, A2 |
| C-06 | Register | Create an account, validate the input | A1 |
| C-07 | Log in, log out | A locked account cannot log in | A1, A2 |
| C-08 | Profile | Edit name, email, phone number and delivery address | A2 |
| C-09 | Member price | A member always sees and pays the member price, from the list to checkout | A2 |
| C-10 | Shopping cart | Add, change quantity, remove, see the subtotal; no page reload (AJAX) | A1, A2 |
| C-11 | Stock check | The quantity cannot exceed the stock; checked again when the order is placed | A1, A2 |
| C-12 | Checkout | Delivery details form; members get it filled in from the profile; guests need no account | A1, A2 |
| C-13 | Coupon | Enter a code, the system checks it and takes the discount off (AJAX) | A1, A2 |
| C-14 | Order summary | Subtotal − discount + delivery fee = total | A1, A2 |
| C-15 | Simulated payment | Choose COD or simulated bank transfer | A1, A2 |
| C-16 | Order confirmation | Success page with the order code | A1, A2 |
| C-17 | Order history | List of orders, details of each order, status updated by the administrator | A2 |
| C-18 | Messages | Messages for success, invalid input, no results, system errors | A1, A2 |

### 2.2 Administrator side (core)

| Code | Feature | Description |
|---|---|---|
| Q-01 | Admin login, access control | Separate `/admin` area; normal accounts cannot open it |
| Q-02 | Dashboard | Total orders, sales, customers and products; sales by day |
| Q-03 | Category management | Create, edit, delete categories |
| Q-04 | Product management | Create, edit, delete; images, description, guest price, member price, stock, visible / hidden |
| Q-05 | Product search in admin | Search by name to edit quickly |
| Q-06 | Safe delete | A product used in an order cannot be deleted; the admin is told to hide it |
| Q-07 | Find and view orders | Search by order code, email, phone; filter by status; view details |
| Q-08 | Update order status | Following the life cycle in section 3.4; stock is returned automatically on cancel |
| Q-09 | Customer management | View information, lock or unlock an account |
| Q-10 | Coupon management | Create, change the value and minimum order, switch on / off |
| Q-11 | Sales report | Choose a date range, see a summary table |

### 2.3 User interface (core)

| Code | Requirement |
|---|---|
| U-01 | Same layout, colours and fonts on every page |
| U-02 | Responsive on desktop and mobile |
| U-03 | At least one AJAX interaction (C-10 and C-13) |
| U-04 | Loading, empty and error states where useful |
| U-05 | Images with a suitable size and alternative text (alt) |

### 2.4 Advanced features

| Code | Feature | Decision |
|---|---|---|
| M-13 | Chat between members and the store (AJAX, refreshed every few seconds) | **Do** after Checkpoint 02 – Mẫn; approved by the instructor at session 04 |
| M-01 | Guest order lookup with order code + email | **Do** |
| M-02 | Customer cancels an order while Pending | If time allows |
| M-03 | Low-stock report | If time allows |
| M-04 → M-08 | Password change, related products, best sellers, AJAX search suggestions, more charts | If time allows |
| M-09 → M-12 | Star reviews, comparing two devices, password recovery by email, CSV | Not planned |

### 2.5 Out of scope

Product variants, instalment payment, trade-in, real payment gateway, IMEI / warranty tracking, several warehouses,
several admin levels, SPA interface, real-time chat with WebSocket, images or files in chat.

## 3. Business rules

### 3.1 Prices

| Code | Rule |
|---|---|
| R-01 | Every product has two prices: guest price and member price. The member price cannot be higher than the guest price. |
| R-02 | Guests always see and pay the guest price. Logged-in members always see and pay the member price. |
| R-03 | The price is calculated again on the server at every step (list, detail, cart, checkout). A price sent by the browser is never trusted. |
| R-04 | When an order is placed, the name and unit price of each product are copied into the order. A later price change by the admin does not change old orders. |

### 3.2 Cart and stock

| Code | Rule |
|---|---|
| R-05 | Only visible, in-stock products can be added. |
| R-06 | The quantity of each product in the cart: from 1 up to the stock. |
| R-07 | Stock is checked a last time when the order button is pressed. If there is not enough, an error is shown and no order is created. |
| R-08 | Stock is **reduced** as soon as the order is created. |
| R-09 | Stock is **returned** when the order becomes Cancelled. |
| R-10 | Creating the order, its lines and reducing the stock happen in one transaction: all succeed or nothing changes. |
| R-31 | The cart is stored in the `carts` / `cart_items` tables. A member's cart belongs to the account, a guest's cart to the browser session. When a guest logs in, the guest cart is merged into the member cart (quantities added, never above the stock). |

### 3.3 Coupon and total

| Code | Rule |
|---|---|
| R-11 | One coupon per order. |
| R-12 | A coupon is valid when it exists, is switched on, and the subtotal reaches its minimum order. Example VOLT200K: 200,000 VND off orders from 3,000,000 VND. |
| R-13 | If the customer removes items and the subtotal falls below the minimum, the coupon is removed automatically. |
| R-14 | Fixed delivery fee of 30,000 VND for every order. |
| R-15 | Total = subtotal (applicable unit price × quantity) − discount + delivery fee. |

### 3.4 Orders

| Code | Rule |
|---|---|
| R-16 | A new order is always Pending. |
| R-17 | Status moves only in this order: Pending → Confirmed → Shipping → Completed. |
| R-18 | The admin can cancel an order while it is Pending or Confirmed. A Shipping order cannot be cancelled. |
| R-19 | Completed and Cancelled are final and cannot change. |
| R-20 | A guest order is not linked to an account; a member order is linked to the account and shown in the order history. |
| R-21 | Revenue counts Completed orders only. |

### 3.5 Accounts and access

| Code | Rule |
|---|---|
| R-22 | Email is unique. Passwords are hashed, never stored as plain text. |
| R-23 | A locked account cannot log in. |
| R-24 | Only administrator accounts can open `/admin`. |
| R-25 | A member can see only their own orders and conversation. |

### 3.6 Chat

| Code | Rule |
|---|---|
| R-26 | Only logged-in members can chat. A guest who presses the chat button is asked to log in. |
| R-27 | Each member has exactly one conversation with the store; the message history is kept. |
| R-28 | Messages are text only, at most 1,000 characters, never empty. |
| R-29 | The browser asks the server for new messages every few seconds (AJAX). |
| R-30 | The admin inbox marks conversations with unread messages. |

## 4. Diagrams

All diagrams are saved as PDF, with English text. The source files (`.drawio`, `.puml`, `.mmd`) are not on GitHub; Thành keeps them to edit the diagrams.

| Type | Folder | Shows |
|---|---|---|
| Use case (UC) | [`diagrams/use-case/`](diagrams/use-case/) | Who can do what |
| Activity (AD) | [`diagrams/activity/`](diagrams/activity/) | Each step of a process, with lanes Customer / System / Database / Admin |
| Sequence (SQ) | [`diagrams/sequence/`](diagrams/sequence/) | Which class calls which in the code: View → Controller → Service → Model → Database |
| State (STD) | [`diagrams/state/`](diagrams/state/) | The statuses an order goes through |
| ERD | [`diagrams/erd/`](diagrams/erd/) | The tables the data is stored in |

Use case overview: [UC-overview.pdf](diagrams/use-case/UC-overview.pdf).

| # | Process | Activity | Sequence | Answers the question |
|---|---|---|---|---|
| 1 | Login | [AD-01](diagrams/activity/AD-01-login.pdf) | [SQ-01](diagrams/sequence/SQ-01-login.pdf) | Who can log in, and what happens to a locked account? |
| 2 | Search and filter products | [AD-02](diagrams/activity/AD-02-search-filter.pdf) | [SQ-02](diagrams/sequence/SQ-02-search-filter.pdf) | How does a customer find products? |
| 3 | Cart and coupon | [AD-03](diagrams/activity/AD-03-cart-coupon.pdf) | [SQ-03](diagrams/sequence/SQ-03-cart-coupon.pdf) | How are the cart and the coupon checked? |
| 4 | Checkout | [AD-04](diagrams/activity/AD-04-checkout.pdf) | [SQ-04](diagrams/sequence/SQ-04-checkout.pdf) | Which steps lead from the cart to an order? |
| 5 | Admin order processing | [AD-05](diagrams/activity/AD-05-admin-order-processing.pdf) | [SQ-05](diagrams/sequence/SQ-05-admin-order-processing.pdf) | How does the admin change the status, and when is stock returned? |
| 6 | Product management | [AD-06](diagrams/activity/AD-06-product-management.pdf) | [SQ-06](diagrams/sequence/SQ-06-product-management.pdf) | How are adding and deleting products checked? |
| 7 | Chat | [AD-07](diagrams/activity/AD-07-chat.pdf) | [SQ-07](diagrams/sequence/SQ-07-chat.pdf) | How does a message go from the customer to the admin and back? |

Order life cycle: [STD-order-status.pdf](diagrams/state/STD-order-status.pdf). Database: [ERD-database.pdf](diagrams/erd/ERD-database.pdf).

The class names in the sequence diagrams (`Shop\ProductController`, `OrderService`, `Order (Model)`…) are the names used in the code, following [CODE_MAP.md](../guides/CODE_MAP.md).

## 5. Technical decisions

| Topic | Decision |
|---|---|
| Where the cart is stored | Tables `carts` and `cart_items`, for both guests and members (R-31) |
| Order code | `VC-YYYYMMDD-XXXX`, for example `VC-20261125-0007`: order date + number of the order in that day |
| Product images | Stored in `storage/app/public/products`, served at `/storage/products/...` after `php artisan storage:link` |
| JSON for AJAX | Every cart and coupon API returns JSON in the same shape (see [`CART_API.md`](../guides/CART_API.md)) |
| Database normalisation | Every table is in BCNF (section 6) |
| Deleting data used in orders | Products, coupons and accounts used in an order cannot be deleted: hide the product, switch the coupon off, lock the account |

Chat feature (M-13): approved by the instructor at session 04.

## 6. BCNF normalisation

In every table, the left side of each functional dependency is a candidate key of that table. The full list of candidate keys and functional dependencies of the 11 tables is in `DATABASE/ERD.md`, section 5.

**One value per cell (1NF).** Product specifications are stored in the `product_specifications` table, one specification per row (`label`, `value`). They used to be one text column holding many "Label: value" lines. RAM, storage and screen size stay as columns of `products` because the filters compare them as numbers.

**Brands in their own table.** `brands` stores each brand once; `products.brand_id` points to it. The same brand can no longer be typed as `Apple` and `apple` and appear twice in the filter.

**No stored values that can be calculated.** These values are calculated in the models and have no column in the database:

| Value | Calculation | Where |
|---|---|---|
| Line total | `unit_price × quantity` | `OrderItem::lineTotal()` |
| Subtotal | Sum of the line totals | `Order::subtotal()` |
| Total | Subtotal − `discount` + `shipping_fee` (R-15) | `Order::total()` |

**Columns copied at purchase are not redundancy.** `order_items.product_name`, `order_items.unit_price`, `orders.discount` and `orders.shipping_fee` record the values *at the time of the order*. The admin may later change the name, price, coupon or delivery fee, so these columns cannot be derived from `product_id` or `coupon_id` (R-04). The same holds for the delivery details in `orders`: the customer types them for each order, and they may differ from the account profile.

**Candidate keys:**

| Table | Candidate keys |
|---|---|
| `brands` | `id`, `name`, `slug` |
| `product_specifications` | `id`, (`product_id`, `label`) |
| `coupons` | `id`, `code` |
| `orders` | `id`, `code` |
| `order_items` | `id`, (`order_id`, `product_id`) |
| `carts` | `id`, `user_id`, `session_id` |
| `cart_items` | `id`, (`cart_id`, `product_id`) |

**MySQL CHECK constraints:**
- A cart has exactly one owner: `user_id` or `session_id`.
- Quantity ≥ 1.
- Without a coupon, `discount = 0`.
- `status` and `payment_method` accept only the listed values.
