<?php

namespace Tests\Feature\Http;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * C-06 register and C-07 log out, written in week 8 to back test cases TC-12 to TC-15.
 */
class RegisterTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private const GOOD_PASSWORD = 'Reg#Tst2026!x';

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'name' => '  Trần Thị Bình  ',
            'email' => '  Binh.Tran@Example.com ',
            'phone' => '0912 345 678',
            'password' => self::GOOD_PASSWORD,
            'password_confirmation' => self::GOOD_PASSWORD,
        ];
    }

    public function test_a_visitor_registers_as_an_active_customer(): void
    {
        $this->post('/register', $this->form())
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Đăng ký thành công. Vui lòng đăng nhập.');

        $user = User::where('email', 'binh.tran@example.com')->firstOrFail();
        $this->assertSame('Trần Thị Bình', $user->name);
        $this->assertSame('0912345678', $user->phone);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertNotSame(self::GOOD_PASSWORD, $user->password);
        $this->assertTrue(Hash::check(self::GOOD_PASSWORD, $user->password));
        $this->assertGuest(); // registering does not log in; the member logs in next
    }

    public function test_an_email_already_registered_is_refused(): void
    {
        $this->makeMember(['email' => 'binh.tran@example.com']);

        $this->from('/register')->post('/register', $this->form())
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['email' => 'Email này đã được đăng ký.']);
        $this->assertSame(1, User::where('email', 'binh.tran@example.com')->count());
    }

    public function test_weak_or_common_passwords_are_refused(): void
    {
        foreach (['short1!', 'alllowercase1!', 'P@ssw0rd!2026'] as $password) {
            $this->from('/register')
                ->post('/register', $this->form(['password' => $password, 'password_confirmation' => $password]))
                ->assertSessionHasErrors('password');
        }
        $this->post('/register', $this->form(['password_confirmation' => 'Different#2026']))->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'binh.tran@example.com']);
    }

    public function test_logging_out_ends_the_session_and_brings_back_guest_prices(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct();

        $this->actingAs($member)->get('/products/'.$product->slug)->assertOk();
        $this->post('/logout')->assertRedirect();
        $this->assertGuest();

        $this->get('/products/'.$product->slug)->assertOk()->assertSee('Đăng nhập');
        $this->get('/account/profile')->assertRedirect(route('login'));
    }
}
