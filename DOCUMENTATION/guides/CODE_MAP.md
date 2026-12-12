# VoltCart source code map

Read this file to know **where to look when you want to find or change something**. You can read it without knowing the code.

## 1. How a page is built

When a customer opens an address such as `/products`, the request goes through 4 stages:

| Stage | Where | What it does | Everyday comparison |
|---|---|---|---|
| 1. Route | `CODE/routes/` | Reads the address and picks who handles it | The receptionist sends the customer to the right desk |
| 2. Controller | `CODE/app/Http/Controllers/` | Receives the request, gets the data, chooses the page to return | The clerk at the desk |
| 3. Model / Service | `CODE/app/Models/`, `CODE/app/Services/` | Reads and writes the database and applies the business rules | The stock room and the rule book |
| 4. View | `CODE/resources/views/` | Builds the HTML page to show | The sheet of paper handed back to the customer |

## 2. Three areas

The code is split into three areas. The folder names are the same for controllers, views and routes, so knowing the area tells you where to look.

| Area | For | Features | Controllers | Views | Routes |
|---|---|---|---|---|---|
| **Shop** | Guests and members | Home, products, search, cart, checkout, chat | `Controllers/Shop/` | `views/shop/` | `routes/shop.php` |
| **Account** | Members | Register, login, profile, order history | `Controllers/Account/` | `views/account/` | `routes/account.php` |
| **Admin** | Administrators | Products, orders, customers, coupons, reports | `Controllers/Admin/` | `views/admin/` | `routes/admin.php` |

## 3. The folders in `CODE/`

### Folders the team works in every day

| Folder / file | Contains |
|---|---|
| `routes/web.php` | Only loads the 3 route files below. Do not add addresses here. |
| `routes/shop.php`, `account.php`, `admin.php` | The addresses of each area. Each file starts with a table of its addresses. |
| `app/Http/Controllers/Shop/`, `Account/`, `Admin/` | Controllers of each area. |
| `app/Http/Requests/` | Form validation rules (Form Requests), for example `RegisterRequest`, `CheckoutRequest`. |
| `app/Http/Middleware/` | Filters that run before a controller. `EnsureUserIsAdmin` keeps normal users out of `/admin`. |
| `app/Models/` | One file per database table: `User`, `Category`, `Brand`, `Product`, `ProductImage`, `ProductSpecification`, `Coupon`, `Cart`, `CartItem`, `Order`, `OrderItem`. |
| `app/Services/` | Shared business rules (see section 4). |
| `app/Rules/` | Custom validation rules, for example `NotCommonPassword`. |
| `app/Exceptions/BusinessRuleException.php` | The error thrown when a business rule is broken (not enough stock, invalid coupon…), with a code for JavaScript. |
| `config/shop.php` | Store settings, for example the simulated bank transfer details. |
| `resources/views/layouts/` | Shared page frames: header and footer (shop) and sidebar (admin). |
| `resources/views/components/` | Pieces of interface used in many places: product card, message box, paging. |
| `resources/views/shop/`, `account/`, `admin/` | The pages of each area. |
| `public/css/`, `public/js/`, `public/images/` | Hand-written CSS, JavaScript and images. The browser loads them directly. |
| `database/migrations/` | Each file creates one table. Run with `php artisan migrate`. |
| `database/seeders/` | Code that loads the sample data. |

### Laravel framework folders, rarely changed

| Folder / file | Contains |
|---|---|
| `config/` | Settings: application name, database, session, mail… |
| `bootstrap/app.php` | Starts the application; middleware is registered here. |
| `storage/` | Files created by the application: error logs, uploaded images. Do not edit by hand. |
| `tests/`, `phpunit.xml` | Automated tests. |
| `vendor/` | Libraries installed by `composer install`. Do not edit, do not put on GitHub. |
| `composer.json`, `composer.lock` | The list of libraries and their exact versions. |
| `artisan` | Laravel's command-line tool. |
| `.env` | Settings of each machine (database password). Do not put on GitHub. |
| `.env.example` | Template for `.env`. |

## 4. Where the business rules are

Every rule in the [business analysis](../analysis/BUSINESS_ANALYSIS.md) (codes R-01 to R-31) is written **once** in `app/Services/`. Controllers call the services and never calculate on their own.

| Service | Handles | Rules |
|---|---|---|
| `PricingService` | Which price the visitor pays: guest price or member price | R-02, R-03 |
| `CartService` | Add, change, remove in the cart; stock check; cart totals; guest cart merge at login | R-05, R-06, R-13 to R-15, R-31 |
| `CouponService` | Check a coupon and work out the discount | R-11, R-12 |
| `OrderService` | Place the order, reduce and return stock, change the order status | R-04, R-07 to R-10, R-14, R-16 to R-19 |

The JSON returned to JavaScript is described in [CART_API.md](CART_API.md); the variables of the product pages in [PRODUCT_PAGES.md](PRODUCT_PAGES.md).

## 5. Fixed values

Values such as user roles or product statuses are declared as constants in the models. Always use the constant, never type the text.

| Instead of typing | Use |
|---|---|
| `'admin'` | `User::ROLE_ADMIN` |
| `'locked'` | `User::STATUS_LOCKED` |
| `'hidden'` | `Product::STATUS_HIDDEN` |
| `'pending'`, `'cancelled'` | `Order::STATUS_PENDING`, `Order::STATUS_CANCELLED` |

A misspelt constant makes PHP stop with an error at once. Misspelt text lets the program run but gives wrong results.

## 6. Quick lookup: to do X, change Y

| To… | Change |
|---|---|
| Change colours and fonts of the whole site | `public/css/` |
| Change the header or footer | `resources/views/layouts/` |
| Add a new page | See [HOW_TO_ADD_FEATURE.md](HOW_TO_ADD_FEATURE.md) |
| Add a column to a table | Create a new migration in `database/migrations/` |
| Change how prices are chosen | `app/Services/PricingService.php` |
| Change the delivery fee | `app/Services/OrderService.php` (`SHIPPING_FEE`) |
| Add sample products | `database/seeders/` and `DATA/sample-data/` |
| Change the database password on your machine | `CODE/.env` |
