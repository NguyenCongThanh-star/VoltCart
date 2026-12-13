# VoltCart database design

- ERD diagram: [`DOCUMENTATION/analysis/diagrams/erd/ERD-database.pdf`](../DOCUMENTATION/analysis/diagrams/erd/ERD-database.pdf)
- SQL schema: [`schema.sql`](schema.sql), exported from the Laravel migrations in `CODE/database/migrations`
- DBMS: MySQL 8.4, InnoDB, `utf8mb4_unicode_ci`

The store sells one product category (consumer electronics: phones, laptops, accessories).
There are 13 application tables.
All money is stored as whole Vietnamese dong in `BIGINT UNSIGNED` columns, so there is no rounding.

## 1. Tables at a glance

| Table | One row is | Main relationships |
|---|---|---|
| `users` | A customer or administrator account | Has many `orders`, has at most one `cart` |
| `categories` | A product group (Smartphones, Laptops, Accessories) | Has many `products` |
| `brands` | A manufacturer (Apple, Samsung, ...) | Has many `products` |
| `products` | A product for sale, with a guest price and a member price | Belongs to a `category` and a `brand`; has many `product_images` and `product_specifications` |
| `product_images` | One image of a product | Belongs to a `product` |
| `product_specifications` | One line of a product's specification table (label and value) | Belongs to a `product` |
| `coupons` | A discount code: fixed amount off above a minimum order | Used by `carts` and `orders` |
| `carts` | The shopping cart of one member or one guest browser session | Has many `cart_items`; may hold one `coupon` |
| `cart_items` | A product and quantity in a cart | Belongs to a `cart` and a `product` |
| `orders` | A placed order, by a member or a guest | Has many `order_items`; may use one `coupon` |
| `order_items` | A product line of an order, with name and price copied at purchase | Belongs to an `order` and a `product` |
| `conversations` | The chat thread between one member and the shop (M-13) | Belongs to a `user`; has many `messages` |
| `messages` | One chat message from the member or an administrator | Belongs to a `conversation` and to the `user` who sent it |

## 2. Relationships

| Relationship | Cardinality | Foreign key | On delete of the parent |
|---|---|---|---|
| Category → products | 1 : N | `products.category_id` (required) | **Restrict**: a category with products cannot be deleted |
| Brand → products | 1 : N | `products.brand_id` (required) | **Restrict**: a brand with products cannot be deleted |
| Product → images | 1 : N | `product_images.product_id` | Cascade |
| Product → specifications | 1 : N | `product_specifications.product_id` | Cascade |
| User → orders | 1 : N (0..1 user per order) | `orders.user_id` (null = guest order) | **Restrict**: keeps order history |
| Coupon → orders | 1 : N (0..1 coupon per order) | `orders.coupon_id` | **Restrict**: coupons are switched off, not deleted |
| Order → order items | 1 : N (at least 1) | `order_items.order_id` | Cascade |
| Product → order items | 1 : N | `order_items.product_id` | **Restrict**: a product used in an order cannot be deleted, only hidden |
| User → cart | 1 : 0..1 | `carts.user_id` (unique) | Cascade |
| Coupon → carts | 1 : N | `carts.coupon_id` | Set null |
| Cart → cart items | 1 : N | `cart_items.cart_id` | Cascade |
| Product → cart items | 1 : N | `cart_items.product_id` | Cascade |
| User → conversation | 1 : 0..1 | `conversations.user_id` (unique) | Cascade |
| Conversation → messages | 1 : N | `messages.conversation_id` | Cascade |
| User → sent messages | 1 : N | `messages.sender_id` | **Restrict**: keeps the chat history |

The Restrict rules carry out the requirement "prevent invalid operations, such as deleting a product
used in an existing order". The administrator hides the product (`status = 'hidden'`) or locks the
account (`status = 'locked'`) instead.

## 3. Tables in detail

PK = primary key, FK = foreign key, UK = unique. Every table also has `created_at` and `updated_at`,
except `order_items` and `cart_items`.

### users

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `name` | varchar(255) | |
| `email` | varchar(255) | UK, used to log in |
| `password` | varchar(255) | bcrypt hash, never plain text |
| `phone` | varchar(20) | optional, 10 digits starting with 0 |
| `address` | varchar(255) | default delivery address, optional |
| `role` | varchar(20) | `customer` (default) or `admin`; indexed |
| `status` | varchar(20) | `active` (default) or `locked`; a locked account cannot log in |
| `email_verified_at`, `remember_token` | | Laravel login fields |

### categories

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `name` | varchar(100) | |
| `slug` | varchar(120) | UK, used in the URL (`?category=laptops`) |
| `description` | varchar(255) | optional |
| `sort_order` | smallint | menu order |
| `is_active` | boolean | hidden from the shop when false |

### brands

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `name` | varchar(60) | UK, shown to customers (`Apple`) |
| `slug` | varchar(80) | UK, used in the filter URL (`?brand[]=apple`) |

### products

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `category_id` | bigint | FK → `categories.id` |
| `brand_id` | bigint | FK → `brands.id` |
| `name` | varchar(255) | |
| `slug` | varchar(255) | UK, product detail URL `/products/{slug}` |
| `ram_gb`, `storage_gb`, `screen_size` | number | optional specifications used by the filter |
| `guest_price` | bigint | price for guests (VND), indexed for sorting |
| `member_price` | bigint | price for logged-in members (VND); the admin form should keep it at or below `guest_price` |
| `stock` | int unsigned | quantity in stock; 0 = out of stock |
| `description` | text | shown on the detail page |
| `is_featured` | boolean | shown on the home page |
| `status` | varchar(20) | `active` or `hidden`; indexed |

### product_images

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `product_id` | bigint | FK → `products.id` |
| `path` | varchar(255) | file path under `storage/` |
| `alt_text` | varchar(255) | alternative text for the image |
| `is_primary` | boolean | the image shown in lists and in the cart |
| `sort_order` | smallint | gallery order |

### product_specifications

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `product_id` | bigint | FK → `products.id` |
| `label` | varchar(60) | for example `Chip`, `Battery`, `Camera` |
| `value` | varchar(255) | for example `Apple A16 Bionic` |
| `sort_order` | smallint | order of the lines on the detail page |

UK (`product_id`, `label`): a label appears once per product.
RAM, storage and screen size stay as columns of `products` because the filters search them as numbers.

### coupons

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `code` | varchar(30) | UK, stored in upper case (for example `VOLT200K`) |
| `discount_amount` | bigint | amount taken off the subtotal (VND) |
| `min_order_amount` | bigint | the subtotal must reach this amount (VND), default 0 |
| `is_active` | boolean | an inactive code is refused |

### carts

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | FK → `users.id`, UK: a member has one cart |
| `session_id` | varchar(255) | UK: the cart of a guest browser session |
| `coupon_id` | bigint | FK → `coupons.id`, null if no coupon |

CHECK `carts_one_owner`: exactly one of `user_id` and `session_id` is filled in.
When a guest logs in, the guest cart is merged into the member cart.

### cart_items

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `cart_id` | bigint | FK → `carts.id` |
| `product_id` | bigint | FK → `products.id` |
| `quantity` | int | CHECK `quantity >= 1` |

UK (`cart_id`, `product_id`): a product appears once per cart; adding it again increases the quantity.
No price is stored: the cart always shows the current guest or member price.

### conversations

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | FK → `users.id`, UK: a member has one conversation with the shop |
| `last_message_at` | datetime | Time of the newest message; null until the first message. Orders the admin inbox |

The conversation is created when the member sends their first message, not when they open the chat box.

### messages

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `conversation_id` | bigint | FK → `conversations.id` |
| `sender_id` | bigint | FK → `users.id`: the member or an administrator |
| `body` | text | 1 to 1,000 characters, plain text |
| `is_read` | boolean | Set when the other side has seen the message |

Index (`conversation_id`, `id`): the chat box asks for messages newer than the last id it shows.

### orders

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `code` | varchar(20) | UK, order reference shown to the customer, `VC-YYYYMMDD-NNNN` |
| `user_id` | bigint | FK → `users.id`, null for a guest order |
| `coupon_id` | bigint | FK → `coupons.id`, null if no coupon |
| `customer_name`, `customer_email`, `customer_phone`, `shipping_address` | varchar | delivery details typed at checkout |
| `payment_method` | varchar(20) | CHECK: `cod` or `bank_transfer` (both simulated) |
| `discount` | bigint | coupon amount taken off, copied at purchase; default 0 |
| `shipping_fee` | bigint | delivery fee copied at purchase (30,000 VND) |
| `status` | varchar(20) | CHECK: `pending`, `confirmed`, `shipping`, `completed`, `cancelled`; indexed |
| `created_at` | timestamp | order date, indexed for the sales report |

CHECK `orders_discount_needs_coupon`: an order without a coupon has `discount = 0`.

### order_items

| Column | Type | Notes |
|---|---|---|
| `id` | bigint | PK |
| `order_id` | bigint | FK → `orders.id` |
| `product_id` | bigint | FK → `products.id` |
| `product_name` | varchar(255) | product name at the time of purchase |
| `unit_price` | bigint | guest or member price paid at the time of purchase |
| `quantity` | int | CHECK `quantity >= 1` |

UK (`order_id`, `product_id`): one line per product in an order.

## 4. Design decisions

**First normal form.** Every cell holds one value. The specification table of a product is stored as
rows of `product_specifications`, not as one text column with many "Label: value" lines.

**Brands in their own table.** A brand name is written once in `brands`; products point to it with
`brand_id`. Without this table, the same brand could be typed as `Apple` and `apple` and appear twice in
the brand filter (an update anomaly), and a brand could not exist before its first product.

**Normalised to BCNF.** In every table, each non-trivial functional dependency has a candidate key on its
left side (section 5). Values that can be calculated are not stored:

| Not stored | Calculated as |
|---|---|
| Line total | `unit_price × quantity` |
| Order subtotal | sum of the line totals |
| Order total | `subtotal − discount + shipping_fee` |
| Cart prices | current `guest_price` or `member_price` of the product |

**Snapshot columns are not redundancy.** `order_items.product_name`, `order_items.unit_price`,
`orders.discount`, `orders.shipping_fee` and the customer fields of `orders` record what was true when
the order was placed. They depend only on the order or order line, so later price changes, coupon changes
or profile edits do not change old orders.

**Guest and member prices.** Each product has two prices. Guests see `guest_price`, logged-in members see
`member_price`, and the same rule is used in the product pages, the cart, checkout and the order.

**Guest checkout.** `orders.user_id` is nullable, so a guest can buy without an account. The delivery
details are always stored on the order itself.

**Rules enforced by the database.** Besides the foreign keys and unique keys, MySQL CHECK constraints
refuse invalid order statuses, payment methods, quantities below 1, a discount without a coupon, and a cart
with no owner or two owners. The application checks the same rules first and shows a clear message.

## 5. Candidate keys and functional dependencies

`id` is the surrogate primary key of every table. The other candidate keys are enforced with UNIQUE
indexes. For each table, every attribute depends on a whole candidate key and on nothing else, so each
determinant is a candidate key (BCNF).

| Table | Candidate keys | Functional dependencies |
|---|---|---|
| `users` | `id`, `email` | `id` → all columns; `email` → `id` |
| `categories` | `id`, `slug` | `id` → all columns; `slug` → `id` |
| `brands` | `id`, `name`, `slug` | `id` → `name`, `slug`; `name` → `id`; `slug` → `id` |
| `products` | `id`, `slug` | `id` → all columns, including `category_id` and `brand_id`; `slug` → `id` |
| `product_images` | `id` | `id` → all columns |
| `product_specifications` | `id`, (`product_id`, `label`) | (`product_id`, `label`) → `value`, `sort_order` |
| `coupons` | `id`, `code` | `id` → all columns; `code` → `id` |
| `carts` | `id`, `user_id`, `session_id` | each owner has one cart: `user_id` → `id`, `session_id` → `id` |
| `cart_items` | `id`, (`cart_id`, `product_id`) | (`cart_id`, `product_id`) → `quantity` |
| `orders` | `id`, `code` | `id` → all columns; `code` → `id` |
| `order_items` | `id`, (`order_id`, `product_id`) | (`order_id`, `product_id`) → `product_name`, `unit_price`, `quantity` |
| `conversations` | `id`, `user_id` | `id` → all columns; `user_id` → `id` |
| `messages` | `id` | `id` → all columns |

Dependencies that would break BCNF and how the design avoids them:

| Possible dependency | Why it does not appear |
|---|---|
| `brand name` → brand data inside `products` | Brand data lives in `brands`; `products` holds only `brand_id` |
| `product_id` → `unit_price` in `cart_items` | The cart stores no price; it is read from `products` each time |
| `product_id` → `product_name`, `unit_price` in `order_items` | Not a dependency: the values are copied at purchase and the product's name and price may change later (rule R-04) |
| `user_id` → customer name, phone and address in `orders` | Not a dependency: the customer types the delivery details for each order, and guest orders have no `user_id` |
| `coupon_id` → `discount` in `orders` | Not a dependency: the discount is copied at purchase and is limited by the subtotal; the coupon may change later |
| `order_id` → subtotal or total | Not stored: calculated from `order_items`, `discount` and `shipping_fee` |

## 6. Derived values that are not stored

| Value | Where it comes from |
|---|---|
| Unread count in the admin inbox | Messages of the member with `is_read = false` |
| Revenue in the dashboard and report | Completed orders: sum of `order_items` − `discount` + `shipping_fee` |

## 7. Laravel framework tables

`schema.sql` also creates the tables Laravel needs to run: `sessions` (logged-in and guest sessions,
which identify guest carts), `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`
and `failed_jobs`. They hold no business data.
