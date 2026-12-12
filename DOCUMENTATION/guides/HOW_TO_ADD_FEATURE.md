# How to add a new feature

Every feature follows the same 5 steps. The example below adds a **customer order history** page (`/account/orders`, code C-17) to the Account area.

Before you start, decide which area the feature belongs to: **Shop**, **Account** or **Admin**
(see [CODE_MAP.md](CODE_MAP.md)). Every file you create goes in the folder of that area.

## Step 0 – Create a branch

```bash
git checkout develop
git pull
git checkout -b feature/order-history
```

## Step 1 – Add the address

Open `CODE/routes/account.php` and add inside the `auth` group (pages for logged-in members):

```php
use App\Http\Controllers\Account\OrderHistoryController;

Route::get('/account/orders', [OrderHistoryController::class, 'index'])->name('account.orders.index');
```

This line means: when someone opens `/account/orders`, call the `index` method of `OrderHistoryController`.

## Step 2 – Create the controller

Run in the `CODE` folder:

```bash
php artisan make:controller Account/OrderHistoryController
```

Open the new file in `app/Http/Controllers/Account/` and write the `index` method:

```php
public function index(Request $request)
{
    $orders = $request->user()->orders()->latest()->paginate(10);

    return view('account.orders.index', ['orders' => $orders]);
}
```

A controller does only 3 things: receive the request, get the data, return a page.
Calculations that follow business rules (price, stock, coupon) are done by calling a service in `app/Services/`.

## Step 3 – Create the page

Create the file `CODE/resources/views/account/orders/index.blade.php`:

```blade
@forelse ($orders as $order)
    <p>{{ $order->code }} – {{ $order->status }}</p>
@empty
    <p>You have no orders yet.</p>
@endforelse

{{ $orders->links() }}
```

The name `account.orders.index` in step 2 is the path of this file, with `/` replaced by dots.

## Step 4 – Need a new table or column? Create a migration

This example does not need one. When you need one, **create a new migration**; do not change an old migration that is already on GitHub:

```bash
php artisan make:migration add_warranty_months_to_products_table
```

Then tell the team to run `php artisan migrate`.

## Step 5 – Check before you send

- [ ] Open the page in the browser, both logged out and logged in
- [ ] Try wrong input, empty input and no data: the page must show a clear message
- [ ] Shrink the window to phone size
- [ ] Add the matching test case to `DOCUMENTATION/TEST_CASES.xlsx`
- [ ] Commit, push the branch and open a pull request into `develop`

```bash
git add .
git commit -m "Add customer order history page"
git push -u origin feature/order-history
```

## Three common mistakes

| Don't | Do |
|---|---|
| Calculate a price in a controller or view | Call `PricingService` |
| Type `'admin'`, `'hidden'` by hand | Use constants: `User::ROLE_ADMIN`, `Product::STATUS_HIDDEN` |
| Add an address to `routes/web.php` | Add it to the file of the area: `shop.php`, `account.php`, `admin.php` |

## Useful commands

Run in the `CODE` folder:

| Command | Does |
|---|---|
| `php artisan serve` | Runs the website at http://127.0.0.1:8000 |
| `php artisan route:list` | Lists every address |
| `php artisan migrate` | Creates the new tables |
| `php artisan migrate:fresh --seed` | Deletes everything, recreates the tables and loads the sample data |
| `php artisan make:controller Admin/NameController` | Creates a controller |
| `php artisan make:model Name -m` | Creates a model with its migration |
