<?php

namespace Tests\Feature\Http;

use App\Models\Message;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase; // same MySQL test database as the rest of the suite (review of PR #9, C2)

    public function test_admin_can_open_the_inbox_from_the_dashboard(): void
    {
        $this->mock(CartService::class)->shouldReceive('count')->andReturn(0);
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN])->refresh());
        $this->get('/admin')->assertOk()->assertSee(route('admin.chat.index'));
        $this->get('/admin/chat')->assertOk()->assertViewIs('admin.chat')
            ->assertSee('Hộp thư khách hàng')->assertSee('js/admin-chat.js')
            ->assertSee('js/chat.js')->assertDontSee('vc-launch');
    }

    public function test_layout_shows_the_correct_chat_controls_for_each_role(): void
    {
        $this->view('layouts.app')
            ->assertSee('Đăng nhập để chat với VoltCart')
            ->assertDontSee('js/chat.js');

        $this->actingAs(User::factory()->create()->refresh());
        $this->view('layouts.app')
            ->assertSee('id="vc-chat"', false)
            ->assertSee(route('chat.messages'))
            ->assertSee(route('chat.read'))
            ->assertSee('js/chat.js');

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN])->refresh());
        $this->view('layouts.app')->assertDontSee('vc-launch')->assertDontSee('js/chat.js');
    }

    public function test_member_and_admin_exchange_messages_and_acknowledge_reads(): void
    {
        $member = User::factory()->create()->refresh();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN])->refresh();
        $first = $this->actingAs($member)->postJson('/chat/messages', ['body' => ' Xin chào '])
            ->assertCreated()->assertJsonPath('message.body', 'Xin chào')
            ->assertJsonPath('message.sender_id', $member->id)
            ->assertJsonMissingPath('message.sender.email')->json('message');

        $url = '/admin/chat/'.$first['conversation_id'];
        $this->actingAs($admin)->getJson('/admin/chat')->assertOk()
            ->assertJsonPath('conversations.0.latest_message.body', 'Xin chào')
            ->assertJsonPath('conversations.0.user.name', $member->name)
            ->assertJsonPath('conversations.0.unread_count', 1)
            ->assertJsonMissingPath('conversations.0.user.email');
        $this->getJson("$url/messages")->assertOk()->assertJsonPath('messages.0.id', $first['id']);
        $this->patchJson("$url/read", ['through_id' => $first['id']])->assertOk()->assertJsonPath('updated', 1);
        $reply = $this->postJson("$url/messages", ['body' => 'Chào bạn'])
            ->assertCreated()->assertJsonPath('message.sender_id', $admin->id)->json('message');
        $this->actingAs($member)->getJson('/chat/messages?after_id='.$first['id'])
            ->assertOk()->assertJsonCount(1, 'messages')->assertJsonPath('messages.0.id', $reply['id']);
        $this->patchJson('/chat/read', ['through_id' => $reply['id']])->assertOk()->assertJsonPath('updated', 1);
    }

    public function test_invalid_requests_do_not_create_a_thread(): void
    {
        $this->actingAs(User::factory()->create()->refresh());
        foreach (['  ', [], str_repeat('ế', Message::MAX_LENGTH + 1)] as $body) {
            $this->postJson('/chat/messages', ['body' => $body])->assertUnprocessable()->assertJsonValidationErrors('body');
        }
        $this->postJson('/chat/messages', ['body' => 'Hello', 'sender_id' => 9, 'conversation_id' => 8, 'is_read' => true])
            ->assertUnprocessable()->assertJsonValidationErrors(['sender_id', 'conversation_id', 'is_read']);
        $this->getJson('/chat/messages?after_id=-1')->assertUnprocessable();
        $this->patchJson('/chat/read', ['through_id' => 0])->assertUnprocessable();
        $this->assertDatabaseCount('conversations', 0);
    }

    public function test_only_active_members_and_authorized_admins_can_access_chat(): void
    {
        $this->getJson('/chat/messages')->assertUnauthorized();
        $this->postJson('/chat/messages', ['body' => 'Hello'])->assertUnauthorized();
        $this->actingAs(User::factory()->create(['status' => User::STATUS_LOCKED])->refresh())
            ->getJson('/chat/messages')->assertForbidden()->assertJsonPath('code', 'ACCOUNT_LOCKED');
        $this->actingAs(User::factory()->create()->refresh())->getJson('/admin/chat')->assertForbidden();
        $private = $this->postJson('/chat/messages', ['body' => 'Private'])->assertCreated()->json('message.conversation_id');
        // Real id of that conversation: on MySQL ids keep counting between tests, so 1 may not exist.
        $this->actingAs(User::factory()->create()->refresh())->getJson("/admin/chat/{$private}/messages")->assertForbidden();
        $this->getJson("/chat/messages?conversation_id={$private}")->assertOk()->assertJsonCount(0, 'messages');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN])->refresh())
            ->getJson('/admin/chat/999/messages')->assertNotFound();
        $this->getJson('/chat/messages')->assertForbidden();
    }

    public function test_reading_the_chat_does_not_create_a_conversation(): void
    {
        $this->actingAs(User::factory()->create()->refresh());

        $this->getJson('/chat/messages')->assertOk()->assertJsonPath('messages', []);
        $this->patchJson('/chat/read', ['through_id' => 1])->assertOk()->assertJsonPath('updated', 0);
        $this->assertDatabaseCount('conversations', 0);

        // The first message creates it.
        $this->postJson('/chat/messages', ['body' => 'Xin chào'])->assertCreated();
        $this->assertDatabaseCount('conversations', 1);
    }

    public function test_members_do_not_see_the_admin_account_name(): void
    {
        $member = User::factory()->create()->refresh();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'name' => 'Secret Admin Name'])->refresh();

        $conversation = $this->actingAs($member)->postJson('/chat/messages', ['body' => 'Hỏi giá'])
            ->assertCreated()
            ->assertJsonMissingPath('message.sender.name')
            ->json('message.conversation_id');

        $this->actingAs($admin)->postJson("/admin/chat/{$conversation}/messages", ['body' => 'Dạ, shop trả lời'])
            ->assertCreated()
            ->assertJsonPath('message.sender.name', 'Secret Admin Name'); // the admin inbox still shows names

        $this->actingAs($member)->getJson('/chat/messages')
            ->assertOk()
            ->assertJsonPath('messages.1.sender.role', User::ROLE_ADMIN)
            ->assertJsonMissingPath('messages.1.sender.name')
            ->assertDontSee('Secret Admin Name');
    }
}
