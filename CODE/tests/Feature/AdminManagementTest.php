<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Administrator area (Q-03 to Q-10), through the real routes.
 */
class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private Category $category;

    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin.test@example.com', 'password' => 'Tst#Admin2026!']);
        $this->admin->forceFill(['role' => User::ROLE_ADMIN])->save();
        $this->customer = User::create(['name' => 'Customer', 'email' => 'customer.test@example.com', 'password' => 'Tst#Member2026!']);

        $this->category = Category::create(['name' => 'Laptop', 'slug' => 'laptop', 'is_active' => true]);
        $this->brand = Brand::create(['name' => 'Test Brand', 'slug' => 'test-brand']);
    }

    private function product(int $stock = 5): Product
    {
        return Product::create([
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'Test Laptop',
            'slug' => 'test-laptop-'.uniqid(),
            'guest_price' => 20000000,
            'member_price' => 19000000,
            'stock' => $stock,
            'status' => Product::STATUS_ACTIVE,
        ]);
    }

    /** A pending order of $quantity units that already took its stock, as OrderService::place does. */
    private function orderFor(Product $product, int $quantity): Order
    {
        $order = Order::create([
            'code' => 'VC-20261212-0001',
            'user_id' => $this->customer->id,
            'customer_name' => 'Customer',
            'customer_email' => 'customer.test@example.com',
            'customer_phone' => '0900000009',
            'shipping_address' => '1 Test Street',
            'payment_method' => Order::PAYMENT_COD,
            'shipping_fee' => 30000,
            'status' => Order::STATUS_PENDING,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->member_price,
            'quantity' => $quantity,
        ]);
        $product->decrement('stock', $quantity);

        return $order;
    }

    private function productForm(array $overrides = []): array
    {
        return $overrides + [
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'Laptop Mới 2026',
            'guest_price' => 25000000,
            'member_price' => 24000000,
            'stock' => 10,
            'status' => Product::STATUS_ACTIVE,
        ];
    }

    public function test_every_admin_page_needs_an_administrator(): void
    {
        $pages = ['/admin', '/admin/categories', '/admin/products', '/admin/products/create',
            '/admin/orders', '/admin/customers', '/admin/coupons', '/admin/coupons/create'];

        foreach ($pages as $page) {
            $this->get($page)->assertRedirect(route('login'));
            $this->actingAs($this->customer)->get($page)->assertForbidden(); // R-24
            $this->actingAs($this->admin)->get($page)->assertOk();
            auth()->logout();
        }
    }

    public function test_a_category_that_has_products_cannot_be_deleted(): void
    {
        $this->product();
        $empty = Category::create(['name' => 'Empty', 'slug' => 'empty']);

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $this->category))
            ->assertSessionHas('error');
        $this->assertModelExists($this->category);

        $this->delete(route('admin.categories.destroy', $empty))->assertSessionHas('status');
        $this->assertModelMissing($empty);
    }

    public function test_a_new_category_gets_a_unique_slug(): void
    {
        $this->actingAs($this->admin)->post(route('admin.categories.store'), ['name' => 'Laptop', 'sort_order' => 1])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('laptop-2', Category::latest('id')->first()->slug);
    }

    public function test_a_product_is_created_with_its_images_and_specifications(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post(route('admin.products.store'), $this->productForm([
            'specifications' => "CPU: Intel Core i7\nRAM: 16 GB\nnot a spec line",
            'images' => [
                UploadedFile::fake()->create('front.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('back.png', 100, 'image/png'),
            ],
        ]))->assertSessionHasNoErrors();

        $product = Product::where('name', 'Laptop Mới 2026')->firstOrFail();
        $this->assertSame('laptop-moi-2026', $product->slug);
        $this->assertSame(['CPU' => 'Intel Core i7', 'RAM' => '16 GB'], $product->specifications()->orderBy('sort_order')->pluck('value', 'label')->all());
        $this->assertCount(2, $product->images);
        $this->assertSame(1, $product->images()->where('is_primary', true)->count());
        foreach ($product->images as $image) {
            Storage::disk('public')->assertExists($image->path);
        }
    }

    public function test_the_product_form_rejects_a_member_price_above_the_guest_price_and_other_files(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post(route('admin.products.store'), $this->productForm([
            'member_price' => 26000000, // R-01
            'images' => [UploadedFile::fake()->create('virus.exe', 10, 'application/octet-stream')],
        ]))->assertSessionHasErrors(['member_price', 'images.0']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_a_sold_product_cannot_be_deleted_but_an_unsold_one_can(): void
    {
        Storage::fake('public');
        $sold = $this->product();
        $this->orderFor($sold, 1);
        $unsold = $this->product();
        $image = $unsold->images()->create(['path' => 'products/unsold.jpg', 'is_primary' => true]);
        Storage::disk('public')->put($image->path, 'x');

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $sold))->assertSessionHas('error'); // Q-06
        $this->assertModelExists($sold);

        $this->delete(route('admin.products.destroy', $unsold))->assertSessionHas('status');
        $this->assertModelMissing($unsold);
        Storage::disk('public')->assertMissing('products/unsold.jpg');
    }

    public function test_the_product_list_searches_by_name_and_shows_hidden_products(): void
    {
        $hidden = $this->product();
        $hidden->update(['name' => 'Hidden Gaming Laptop', 'status' => Product::STATUS_HIDDEN]);
        $this->product()->update(['name' => 'Office Laptop']);

        $this->actingAs($this->admin)->get(route('admin.products.index', ['q' => 'gaming']))
            ->assertOk()
            ->assertSee('Hidden Gaming Laptop')
            ->assertDontSee('Office Laptop');
    }

    public function test_a_category_can_be_renamed_and_switched_off(): void
    {
        $this->actingAs($this->admin)->put(route('admin.categories.update', $this->category), [
            'name' => 'Laptop văn phòng',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.categories.index'));

        $this->category->refresh();
        $this->assertSame('Laptop văn phòng', $this->category->name);
        $this->assertSame(3, $this->category->sort_order);
        $this->assertFalse($this->category->is_active); // the unticked box switches it off
    }

    public function test_editing_price_and_stock_and_hiding_a_product_takes_it_off_the_shop(): void
    {
        $product = $this->product();
        $this->get('/products/'.$product->slug)->assertOk();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $this->productForm([
            'name' => $product->name,
            'guest_price' => 21000000,
            'member_price' => 20000000,
            'stock' => 7,
            'status' => Product::STATUS_HIDDEN,
        ]))->assertSessionHasNoErrors();

        $product->refresh();
        $this->assertSame([21000000, 20000000, 7, Product::STATUS_HIDDEN], [(int) $product->guest_price, (int) $product->member_price, $product->stock, $product->status]);

        auth()->logout();
        $this->get('/products/'.$product->slug)->assertNotFound();
        $this->get('/products?q=Test+Laptop')->assertOk()->assertDontSee($product->slug);
    }

    /** A browser only accepts min, min + step, min + 2 × step...: anything else blocks the form before it is sent. */
    public function test_price_fields_are_formatted_by_the_money_script_and_prices_below_1000_are_refused(): void
    {
        $pages = [
            route('admin.products.edit', $this->product()) => ['guest_price', 'member_price'],
            route('admin.coupons.create') => ['discount_amount', 'min_order_amount'],
        ];
        foreach ($pages as $url => $fields) {
            $page = $this->actingAs($this->admin)->get($url)->assertOk()->assertSee('js/money-input.js');
            foreach ($fields as $field) {
                $page->assertSee('name="'.$field.'" type="text" inputmode="numeric" data-money', false);
            }
        }

        // 900 typed instead of 900.000.
        $this->post(route('admin.products.store'), $this->productForm(['guest_price' => 900, 'member_price' => 900]))
            ->assertSessionHasErrors(['guest_price', 'member_price']);
    }

    public function test_storage_can_be_entered_in_gb_or_tb(): void
    {
        $product = $this->product();

        foreach (['1TB' => 1024, '2 tb' => 2048, '512GB' => 512, '256' => 256, '' => null] as $typed => $gb) {
            $this->actingAs($this->admin)
                ->put(route('admin.products.update', $product), $this->productForm(['storage_gb' => (string) $typed]))
                ->assertSessionHasNoErrors();
            $this->assertSame($gb, $product->fresh()->storage_gb, "typed: {$typed}");
        }

        // 1024 is shown as 1 TB in the form and in the shop.
        $product->update(['storage_gb' => 1024]);
        $this->get(route('admin.products.edit', $product))->assertSee('value="1 TB"', false);
        $this->get(route('products.show', $product->slug))->assertSee('1 TB')->assertDontSee('1024 GB');

        foreach (['1.5TB', 'abc', '64TB', '0'] as $typed) {
            $this->put(route('admin.products.update', $product), $this->productForm(['storage_gb' => $typed]))
                ->assertSessionHasErrors('storage_gb');
        }
    }

    public function test_saving_a_product_keeps_the_stock_sold_while_the_form_was_open(): void
    {
        $product = $this->product(stock: 10);
        $this->actingAs($this->admin)->get(route('admin.products.edit', $product))
            ->assertSee('name="stock_before" value="10"', false);
        $this->orderFor($product, 2);

        $this->put(route('admin.products.update', $product), $this->productForm(['stock' => 10, 'stock_before' => 10]))
            ->assertSessionHasNoErrors();
        $this->assertSame([25000000, 8], [$product->fresh()->guest_price, $product->fresh()->stock]);

        // A number the administrator did change is saved.
        $this->put(route('admin.products.update', $product), $this->productForm(['stock' => 20, 'stock_before' => 8]))
            ->assertSessionHasNoErrors();
        $this->assertSame(20, $product->fresh()->stock);
    }

    public function test_orders_can_be_searched_by_code_email_or_phone(): void
    {
        $order = $this->orderFor($this->product(), 1);

        foreach (['VC-20261212-0001', 'customer.test@example.com', '0900000009'] as $search) {
            $this->actingAs($this->admin)->get(route('admin.orders.index', ['q' => $search]))
                ->assertOk()->assertSee($order->code);
        }
        $this->get(route('admin.orders.index', ['q' => 'VC-19990101-0001']))->assertOk()->assertDontSee($order->code);
    }

    public function test_cancelling_an_order_from_the_admin_returns_the_stock_and_wrong_steps_are_refused(): void
    {
        $product = $this->product(stock: 5);
        $order = $this->orderFor($product, 2);
        $this->assertSame(3, $product->fresh()->stock);

        // Pending cannot jump to completed (R-17).
        $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHas('error');
        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);

        $this->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_CANCELLED])
            ->assertSessionHas('status');
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock); // R-09

        $this->get(route('admin.orders.index', ['q' => '0001', 'status' => Order::STATUS_CANCELLED]))
            ->assertOk()->assertSee($order->code);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('trạng thái cuối');
    }

    public function test_a_locked_customer_cannot_log_in_and_an_admin_cannot_be_locked(): void
    {
        $this->actingAs($this->admin)->patch(route('admin.customers.status', $this->customer))->assertSessionHas('status');
        $this->assertTrue($this->customer->fresh()->isLocked());
        auth()->logout();

        $this->post('/login', ['email' => 'customer.test@example.com', 'password' => 'Tst#Member2026!']);
        $this->assertGuest(); // R-23

        $this->actingAs($this->admin)->patch(route('admin.customers.status', $this->customer));
        $this->assertFalse($this->customer->fresh()->isLocked());

        $this->patch(route('admin.customers.status', $this->admin))->assertNotFound();
        $this->assertFalse($this->admin->fresh()->isLocked());
    }

    public function test_coupons_are_created_in_upper_case_and_switched_off(): void
    {
        $this->actingAs($this->admin)->post(route('admin.coupons.store'), [
            'code' => ' volt300k ',
            'discount_amount' => 300000,
            'min_order_amount' => 5000000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));

        $coupon = Coupon::firstOrFail();
        $this->assertSame('VOLT300K', $coupon->code);

        $this->post(route('admin.coupons.store'), ['code' => 'Volt300K', 'discount_amount' => 1000, 'min_order_amount' => 0])
            ->assertSessionHasErrors('code');

        $this->patch(route('admin.coupons.toggle', $coupon));
        $this->assertFalse($coupon->fresh()->is_active);

        $this->put(route('admin.coupons.update', $coupon), ['discount_amount' => 250000, 'min_order_amount' => 4000000])
            ->assertRedirect(route('admin.coupons.index'));
        $this->assertSame(250000, $coupon->fresh()->discount_amount);
        $this->assertSame('VOLT300K', $coupon->fresh()->code);
    }
}
