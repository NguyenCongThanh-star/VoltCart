<?php

namespace Tests\Feature\Http;

use App\Http\Middleware\EnsureAccountIsActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * C-07, R-23 (locked accounts), the login rate limit and where users land after login.
 */
class LoginTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private const PASSWORD = 'Tst#Member2026!';

    public function test_member_logs_in_and_goes_home(): void
    {
        $member = $this->makeMember();

        $this->post('/login', ['email' => $member->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($member);
    }

    public function test_admin_goes_to_the_admin_area(): void
    {
        $admin = $this->makeMember(role: User::ROLE_ADMIN);

        $this->post('/login', ['email' => $admin->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_wrong_password_and_unknown_email_get_the_same_message(): void
    {
        $member = $this->makeMember();

        foreach ([[$member->email, 'Wrong#Pass2026'], ['nobody@voltcart.test', self::PASSWORD]] as [$email, $password]) {
            $this->post('/login', ['email' => $email, 'password' => $password])
                ->assertSessionHasErrors(['email' => 'Email hoặc mật khẩu không đúng.']);
        }

        $this->assertGuest();
    }

    public function test_locked_account_cannot_log_in(): void
    {
        $locked = $this->makeMember(status: User::STATUS_LOCKED);

        $this->post('/login', ['email' => $locked->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors(['email' => EnsureAccountIsActive::MESSAGE]);

        $this->assertGuest();
    }

    public function test_sixth_attempt_is_blocked_even_with_the_right_password(): void
    {
        $member = $this->makeMember();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $member->email, 'password' => 'Wrong#Pass2026']);
        }

        $this->post('/login', ['email' => $member->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('sai quá nhiều lần', session('errors')->first('email'));
    }

    public function test_account_locked_while_logged_in_is_logged_out_on_next_page(): void
    {
        $member = $this->makeMember();
        $member->forceFill(['status' => User::STATUS_LOCKED])->save();

        $this->actingAs($member)->get('/account/orders')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => EnsureAccountIsActive::MESSAGE]);

        $this->assertGuest();
    }

    public function test_account_locked_while_logged_in_gets_403_on_ajax(): void
    {
        $member = $this->makeMember();
        $member->forceFill(['status' => User::STATUS_LOCKED])->save();

        $this->actingAs($member)->postJson('/cart/items', ['product_id' => 1, 'quantity' => 1])
            ->assertStatus(403)
            ->assertJson(['ok' => false, 'code' => 'ACCOUNT_LOCKED']);

        $this->assertGuest();
    }

    public function test_an_administrator_in_the_shop_has_a_link_back_to_the_admin_area(): void
    {
        $admin = $this->makeMember(['email' => 'admin.shop@example.com'], role: User::ROLE_ADMIN);
        $member = $this->makeMember(['email' => 'member.shop@example.com']);

        $this->actingAs($admin)->get('/')
            ->assertOk()
            ->assertSee('Trang quản trị')
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertDontSee('href="'.route('account.profile.edit').'"', false);

        $this->actingAs($member)->get('/')
            ->assertOk()
            ->assertDontSee('Trang quản trị')
            ->assertSee('href="'.route('account.profile.edit').'"', false);
    }
}
