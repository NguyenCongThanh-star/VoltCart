# VoltCart – Functional Requirements (final, Checkpoint 02)

Team WEB_2627302_10 · Project: VoltCart – Smartphones & Laptops Store

This is the agreed list of requirements for the project. It is the English version of
`DOCUMENTATION/analysis/PHAN_TICH_NGHIEP_VU.md` and replaces the initial feature list of Checkpoint 01.
Each requirement has a code (C = customer, Q = administrator, U = user interface, M = advanced,
R = business rule) that is also used in the source code comments and in `TEST_CASES.xlsx`.

## 1. Product concept and scope

VoltCart sells one product category: **consumer electronics** (smartphones, laptops and accessories) to students
and young workers in Vietnam. Prices are in Vietnamese dong (VND).

The project uses the simple options suggested by the assignment:

| Topic | Choice |
|---|---|
| Member pricing | Every product has a **guest price** and a **member price** (member price ≤ guest price) |
| Delivery fee | Fixed 30,000 VND for every order |
| Coupon rule | Fixed amount off above a minimum subtotal, for example `VOLT200K`: 200,000 VND off orders from 3,000,000 VND |
| Payment | Simulated: cash on delivery (COD) or simulated bank transfer; no real payment gateway |
| Roles | Guest, Member, one Administrator role |

## 2. Actors

| Code | Actor | Who | Can do |
|---|---|---|---|
| A1 | Guest | Visitor who is not logged in | Browse, search and filter products; use the cart; place an order at the **guest price**; register; log in |
| A2 | Member | Customer who is logged in | Everything A1 can do, plus: buy at the **member price**, edit the profile, see the order history, chat with the store |
| A3 | Administrator | Store staff | Manage products, categories, orders, customers and coupons; answer chat; see the dashboard and reports |

A1 and A2 are both "Customer". There is no external actor: payment is simulated and the system sends no email.
Use case diagram: [`UC-overview.pdf`](../../analysis/diagrams/use-case/UC-overview.pdf).

## 3. Customer features (core)

| Code | Feature | Description | Actor |
|---|---|---|---|
| C-01 | Home page | Store identity (banner), featured products, category menu | A1, A2 |
| C-02 | Product list | Products by category (Smartphones, Laptops, Accessories), with paging | A1, A2 |
| C-03 | Search | Search box in the header of every page; searches product name and brand; shows the number of results; says when nothing is found | A1, A2 |
| C-04 | Filter and sort | Filter by brand, price range and RAM; sort by price or newest; works together with the search keyword | A1, A2 |
| C-05 | Product detail | Images, description, specifications, guest price and member price, stock status | A1, A2 |
| C-06 | Register | Create an account with validation of every field and password rules | A1 |
| C-07 | Log in, log out | A locked account cannot log in; repeated wrong passwords are slowed down | A1, A2 |
| C-08 | Profile | Edit name, email, phone number and delivery address | A2 |
| C-09 | Member price | A member always sees and pays the member price, from the product list to checkout | A2 |
| C-10 | Shopping cart | Add, change quantity, remove, see the subtotal, without reloading the page (AJAX) | A1, A2 |
| C-11 | Stock check | The quantity cannot exceed the stock; stock is checked again when the order is placed | A1, A2 |
| C-12 | Checkout | Delivery details form; members get their profile filled in; guests need no account | A1, A2 |
| C-13 | Coupon | Enter a code; the system checks it and applies the discount (AJAX) | A1, A2 |
| C-14 | Order summary | Subtotal − discount + delivery fee = total, using the applicable guest or member price | A1, A2 |
| C-15 | Simulated payment | Choose COD or simulated bank transfer | A1, A2 |
| C-16 | Order confirmation | Success page with the order code; bank details for a simulated transfer | A1, A2 |
| C-17 | Order history | List of the member's orders, order details and the status set by the administrator | A2 |
| C-18 | Messages | Clear messages for success, invalid input, empty results and errors | A1, A2 |

## 4. Administrator features (core)

| Code | Feature | Description |
|---|---|---|
| Q-01 | Admin login and access control | The `/admin` area is separate from the shop; customer accounts cannot open it |
| Q-02 | Dashboard | Total orders, sales, customers and products; sales by day |
| Q-03 | Category management | Create, edit and delete categories |
| Q-04 | Product management | Create, view, edit and delete products: brand, images, description, specifications, guest price, member price, stock, visible / hidden |
| Q-05 | Product search (admin) | Find a product by name to edit it quickly |
| Q-06 | Safe delete | A product used in an order cannot be deleted; the admin is told to hide it instead |
| Q-07 | Order list | Search by order code, email or phone; filter by status; view order details |
| Q-08 | Order status | Change the status following the order life cycle (section 6.4); stock is returned when an order is cancelled |
| Q-09 | Customer management | View customer information; lock or unlock an account |
| Q-10 | Coupon management | Create coupons, change the value and the minimum order, switch on / off |
| Q-11 | Sales report | Choose a date range and see a summary table |

## 5. User interface

| Code | Requirement |
|---|---|
| U-01 | Same layout, colours and fonts on every page |
| U-02 | Responsive on desktop and mobile |
| U-03 | At least one AJAX interaction (cart in C-10 and coupon in C-13) |
| U-04 | Loading, empty and error states where useful |
| U-05 | Images with a suitable size and alternative text |

## 6. Business rules

### 6.1 Prices

| Code | Rule |
|---|---|
| R-01 | Every product has a guest price and a member price. The member price is not higher than the guest price. |
| R-02 | Guests always see and pay the guest price. Logged-in members always see and pay the member price. |
| R-03 | Prices are calculated on the server at every step (list, detail, cart, checkout). Prices sent by the browser are never trusted. |
| R-04 | When an order is placed, the name and unit price of each product are copied into the order. Later price changes do not change old orders. |

### 6.2 Cart and stock

| Code | Rule |
|---|---|
| R-05 | Only visible, in-stock products can be added to the cart. |
| R-06 | The quantity of each product is from 1 up to the stock. |
| R-07 | Stock is checked a last time when the order is placed. If there is not enough, the order is not created and the customer is told why. |
| R-08 | Stock is reduced as soon as the order is created. |
| R-09 | Stock is returned when an order is cancelled. |
| R-10 | Creating the order, its lines and reducing the stock happen in one database transaction: all succeed or nothing changes. |
| R-31 | The cart is stored in the database. A member's cart belongs to the account, a guest's cart to the browser session. When a guest logs in, the guest cart is merged into the member cart (quantities added, never above the stock). |

### 6.3 Coupon and total

| Code | Rule |
|---|---|
| R-11 | One coupon per order. |
| R-12 | A coupon is valid when it exists, is switched on, and the subtotal reaches its minimum order amount. |
| R-13 | If the subtotal falls below the minimum (for example after removing items), the coupon is removed automatically and the customer is told. |
| R-14 | Fixed delivery fee of 30,000 VND per order. |
| R-15 | Total = subtotal (applicable unit price × quantity) − discount + delivery fee. |

### 6.4 Orders

| Code | Rule |
|---|---|
| R-16 | A new order is always Pending. |
| R-17 | Status moves only forward: Pending → Confirmed → Shipping → Completed. |
| R-18 | The administrator can cancel an order while it is Pending or Confirmed, not after Shipping. |
| R-19 | Completed and Cancelled are final. |
| R-20 | A guest order has no account; a member order belongs to the account and appears in the order history. |
| R-21 | Sales and revenue count Completed orders only. |

Order life cycle diagram: [`STD-order-status.pdf`](../../analysis/diagrams/state/STD-order-status.pdf).

### 6.5 Accounts and access

| Code | Rule |
|---|---|
| R-22 | Email addresses are unique. Passwords are stored as bcrypt hashes. Passwords need 8–64 characters with upper-case, lower-case, a number and a symbol, and cannot be a common password. |
| R-23 | A locked account cannot log in. |
| R-24 | Only administrator accounts can open `/admin`. |
| R-25 | A member can see only their own orders and conversation. |

## 7. Advanced features

| Code | Feature | Decision |
|---|---|---|
| M-13 | Chat between members and the store (AJAX, refreshed every few seconds) | **Will do** after Checkpoint 02; approved by the instructor at session 04 |
| M-01 | Guest order lookup with order code and email | **Will do** |
| M-02 | Customer cancels an order while it is Pending | If time allows |
| M-03 | Low-stock report | If time allows |
| M-04 – M-08 | Password change, related products, best sellers, AJAX search suggestions, more charts | If time allows |
| M-09 – M-12 | Reviews, product comparison, password recovery by email, CSV | Not planned |

**Out of scope:** product variants, instalment payment, trade-in, real payment gateway, IMEI / warranty,
several warehouses, several admin roles, single-page application, WebSocket chat, images or files in chat.

## 8. Main user flows

Each flow has an activity diagram (steps, with lanes Customer / System / Database / Admin) and a sequence
diagram (which class calls which) in `DOCUMENTATION/analysis/diagrams/`.

| # | Flow | Steps | Diagrams |
|---|---|---|---|
| 1 | Guest purchase | Home → product list (search, filter) → product detail → add to cart → change quantity → apply `VOLT200K` → checkout form → choose COD or transfer → confirmation with order code | [AD-02](../../analysis/diagrams/activity/AD-02-search-filter.pdf), [AD-03](../../analysis/diagrams/activity/AD-03-cart-coupon.pdf), [AD-04](../../analysis/diagrams/activity/AD-04-checkout.pdf) |
| 2 | Member purchase | Log in (guest cart is merged) → prices change to member prices → checkout with the profile filled in → order appears in the order history | [AD-01](../../analysis/diagrams/activity/AD-01-login.pdf), [AD-04](../../analysis/diagrams/activity/AD-04-checkout.pdf) |
| 3 | Admin order processing | Admin logs in → order list → search an order → Confirm → Ship → Complete (or Cancel, which returns the stock) → the customer sees the new status | [AD-05](../../analysis/diagrams/activity/AD-05-admin-order-processing.pdf) |
| 4 | Admin product management | Add a product with images and prices → edit → hide; deleting a product used in an order is refused | [AD-06](../../analysis/diagrams/activity/AD-06-product-management.pdf) |
| 5 | Chat (week 7) | Member sends a message → admin inbox → admin replies → member sees the reply | [AD-07](../../analysis/diagrams/activity/AD-07-chat.pdf) |

## 9. Database

The initial database design (11 application tables, normalised to BCNF) is described in
[`DATABASE/ERD.md`](../../../DATABASE/ERD.md), with the diagram
[`ERD-database.pdf`](../../analysis/diagrams/erd/ERD-database.pdf) and the MySQL script
[`DATABASE/schema.sql`](../../../DATABASE/schema.sql).
