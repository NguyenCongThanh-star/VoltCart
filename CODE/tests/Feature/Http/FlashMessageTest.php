<?php

namespace Tests\Feature\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Week 7: a message sent with a redirect (session "status" or "error") is shown on any shop page,
 * e.g. "your guest cart was merged" after logging in, which lands on the home page.
 */
class FlashMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_and_error_messages_are_shown_on_shop_pages(): void
    {
        $this->withSession(['status' => 'Đã chuyển giỏ hàng.'])->get('/')
            ->assertOk()->assertSee('Đã chuyển giỏ hàng.');

        $this->withSession(['error' => 'Có lỗi nhỏ.'])->get('/products')
            ->assertOk()->assertSee('Có lỗi nhỏ.');
    }

    public function test_pages_that_show_their_own_message_do_not_show_it_twice(): void
    {
        $html = $this->withSession(['status' => 'Đăng ký thành công.'])->get('/login')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'Đăng ký thành công.'));
    }
}
