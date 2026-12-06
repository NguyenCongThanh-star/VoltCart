<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AccountProfileAndOrdersTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_from_profile_and_orders(): void
    {
        $this->get('/account/profile')->assertRedirect('/login');
        $this->get('/account/orders')->assertRedirect('/login');
    }

    public function test_member_can_view_and_update_profile(): void
    {
        $user = User::where('email', 'bitmap1701@gmail.com')->firstOrFail();

        $this->actingAs($user)
            ->get('/account/profile')
            ->assertOk()
            ->assertSee($user->email);

        $this->actingAs($user)
            ->put('/account/profile', [
                'name' => 'Huỳnh Nhật Hòa Updated',
                'email' => 'bitmap1701@gmail.com',
                'phone' => '0917 751 107',
                'address' => '123 Nguyễn Văn Cừ, Quận 5, TP.HCM',
            ])
            ->assertRedirect('/account/profile')
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Huỳnh Nhật Hòa Updated', $user->name);
        $this->assertSame('0917751107', $user->phone);
        $this->assertSame('123 Nguyễn Văn Cừ, Quận 5, TP.HCM', $user->address);
    }

    public function test_profile_update_validates_duplicate_email_and_bad_phone(): void
    {
        $user = User::where('email', 'bitmap1701@gmail.com')->firstOrFail();

        $this->actingAs($user)
            ->put('/account/profile', [
                'name' => 'Huỳnh Nhật Hòa',
                'email' => 'congthanhthcs@gmail.com',
                'phone' => '12345',
            ])
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_member_sees_only_own_orders_and_cannot_view_others(): void
    {
        $hoa = User::where('email', 'bitmap1701@gmail.com')->firstOrFail();
        $thanh = User::where('email', 'congthanhthcs@gmail.com')->firstOrFail();

        $ownOrder = Order::where('user_id', $hoa->id)->firstOrFail();
        $otherOrder = Order::where('user_id', $thanh->id)->firstOrFail();
        $guestOrder = Order::whereNull('user_id')->firstOrFail();

        // Order list displays own order and excludes other members' orders (R-25).
        $this->actingAs($hoa)
            ->get('/account/orders')
            ->assertOk()
            ->assertSee($ownOrder->code)
            ->assertDontSee($otherOrder->code)
            ->assertDontSee($guestOrder->code);

        // Order detail works for own order, returns 403 for other member or guest order.
        $this->actingAs($hoa)
            ->get('/account/orders/' . $ownOrder->id)
            ->assertOk()
            ->assertSee($ownOrder->code);

        $this->actingAs($hoa)
            ->get('/account/orders/' . $otherOrder->id)
            ->assertForbidden();

        $this->actingAs($hoa)
            ->get('/account/orders/' . $guestOrder->id)
            ->assertForbidden();
    }
}
