<?php

namespace Tests\Feature\Http;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * Week 7 security review (TIMELINE.md, Thành): admin access, request limits, error pages,
 * Vietnamese messages, nothing private reachable from the web.
 */
class SecurityReviewTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    public function test_guests_and_members_cannot_open_any_admin_page(): void
    {
        $member = $this->makeMember();

        foreach (['/admin', '/admin/products', '/admin/orders', '/admin/customers', '/admin/coupons', '/admin/chat'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
            $this->actingAs($member)->get($url)->assertForbidden()->assertSee('Không có quyền truy cập');
            auth()->logout();
        }
    }

    public function test_members_cannot_tell_which_admin_ids_exist(): void
    {
        $member = $this->makeMember();

        // Same 403 for an id that does not exist as for one that does.
        foreach (['/admin/orders/999999', '/admin/customers/999999', '/admin/products/999999/edit', '/admin/chat/999999/messages'] as $url) {
            $this->actingAs($member)->get($url)->assertForbidden();
        }
    }

    public function test_sign_ups_are_limited_per_minute(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/register', [])->assertSessionHasErrors('name');
        }

        $this->post('/register', [])->assertStatus(429)->assertSee('Bạn thao tác quá nhanh');
    }

    public function test_coupon_guessing_is_limited_and_answered_in_the_cart_api_format(): void
    {
        $member = $this->makeMember();
        $this->memberCart($member)->items()->create(['product_id' => $this->makeProduct()->id, 'quantity' => 1]);

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($member)->postJson('/cart/coupon', ['code' => 'GUESS'.$i])->assertStatus(422);
        }

        $this->actingAs($member)->postJson('/cart/coupon', ['code' => 'GUESS10'])
            ->assertStatus(429)
            ->assertJson(['ok' => false, 'code' => 'TOO_MANY_REQUESTS'])
            ->assertHeader('Retry-After');
    }

    public function test_chat_messages_are_limited_per_minute(): void
    {
        $member = $this->makeMember();

        for ($i = 0; $i < 20; $i++) {
            $this->actingAs($member)->postJson('/chat/messages', ['body' => "Tin nhắn {$i}"])->assertCreated();
        }

        $this->actingAs($member)->postJson('/chat/messages', ['body' => 'Một tin nữa'])
            ->assertStatus(429)
            ->assertJson(['code' => 'TOO_MANY_REQUESTS']);
    }

    public function test_server_errors_show_a_plain_page_without_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/__test-server-error', fn () => throw new RuntimeException('secret detail'));

        $this->get('/__test-server-error')
            ->assertStatus(500)
            ->assertSee('Đã có lỗi xảy ra')
            ->assertDontSee('secret detail')
            ->assertDontSee('RuntimeException');
    }

    public function test_expired_session_page_is_in_the_shop_style(): void
    {
        $html = view('errors.419')->render();

        $this->assertStringContainsString('Phiên làm việc đã hết hạn', $html);
    }

    public function test_default_validation_messages_are_in_vietnamese(): void
    {
        $this->post('/register', ['email' => 'not-an-email'])
            ->assertSessionHasErrors([
                'name' => 'Vui lòng nhập họ và tên.',
                'email' => 'Email chưa đúng định dạng email.',
            ]);
    }

    public function test_private_files_are_not_served(): void
    {
        foreach (['/.env', '/.env.example', '/composer.json', '/storage/logs/laravel.log', '/../.env'] as $url) {
            // 404, or 403 for files under /storage: either way the content is never sent.
            $response = $this->get($url);
            $this->assertContains($response->status(), [403, 404], $url);
            $this->assertStringNotContainsString('APP_KEY', $response->getContent());
        }
    }

    public function test_role_and_status_cannot_be_set_through_the_profile_form(): void
    {
        $member = $this->makeMember();

        $this->actingAs($member)->put('/account/profile', [
            'name' => 'Same Member',
            'email' => $member->email,
            'phone' => '0901112223',
            'address' => '1 Test Street',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_LOCKED,
        ]);

        $member->refresh();
        $this->assertSame(User::ROLE_CUSTOMER, $member->role);
        $this->assertSame(User::STATUS_ACTIVE, $member->status);
    }
}
