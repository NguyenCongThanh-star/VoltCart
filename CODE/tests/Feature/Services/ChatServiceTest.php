<?php

namespace Tests\Feature\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ChatServiceTest extends TestCase
{
    use RefreshDatabase; // same MySQL test database as the rest of the suite (review of PR #9, C2)

    private ChatService $chat;

    private User $member;

    private User $admin;

    private Conversation $thread;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chat = app(ChatService::class);
        $this->member = User::factory()->create()->refresh();
        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN])->refresh();
        $this->thread = $this->chat->conversationFor($this->member);
    }

    public function test_history_and_polling_share_one_conversation(): void
    {
        $this->assertTrue($this->thread->is($this->chat->conversationFor($this->member)));
        $this->assertEmpty($this->chat->inbox($this->admin));
        $first = $this->chat->sendMessage($this->member, $this->thread, '  Xin chào  ');
        $reply = $this->chat->sendMessage($this->admin, $this->thread, str_repeat('ế', Message::MAX_LENGTH));

        $history = $this->chat->messages($this->member, $this->thread);
        $this->assertSame([$first->id, $reply->id], $history->modelKeys());
        $this->assertSame('Xin chào', $history->first()->body);
        $this->assertTrue($history->last()->sender->is($this->admin));
        $this->assertSame([$reply->id], $this->chat->messages($this->admin, $this->thread, $first->id)->modelKeys());
        $this->assertSame($reply->created_at->toDateTimeString(), $this->thread->fresh()->last_message_at);
    }

    public function test_each_side_marks_only_incoming_messages_through_the_displayed_id(): void
    {
        $first = $this->chat->sendMessage($this->member, $this->thread, 'Hello');
        $reply = $this->chat->sendMessage($this->admin, $this->thread, 'Hi');
        $last = $this->chat->sendMessage($this->member, $this->thread, 'Thanks');
        $inbox = $this->chat->inbox($this->admin)->sole();
        $this->assertSame(2, $inbox->unread_count);
        $this->assertTrue($inbox->latestMessage->is($last));
        $this->assertSame(1, $this->chat->markAsRead($this->admin, $this->thread, $reply->id));
        $this->assertSame(0, $this->chat->markAsRead($this->admin, $this->thread, $reply->id));
        $this->assertTrue((bool) $first->fresh()->is_read);
        $this->assertSame(1, $this->chat->markAsRead($this->member, $this->thread, $last->id));
        $this->assertTrue((bool) $reply->fresh()->is_read);
        $this->assertFalse((bool) $last->fresh()->is_read);
        $this->assertSame(1, $this->chat->inbox($this->admin)->sole()->unread_count);
    }

    public static function invalidBodies(): array
    {
        return [[''], [" \t\n "], [str_repeat('ế', Message::MAX_LENGTH + 1)]];
    }

    #[DataProvider('invalidBodies')]
    public function test_invalid_body_is_rejected(string $body): void
    {
        $this->expectException(BusinessRuleException::class);
        $this->chat->sendMessage($this->member, $this->thread, $body);
    }

    public static function forbiddenActions(): array
    {
        return [['history'], ['send'], ['read'], ['inbox'], ['locked'], ['admin_thread']];
    }

    #[DataProvider('forbiddenActions')]
    public function test_access_is_restricted(string $action): void
    {
        $other = User::factory()->create()->refresh();
        $this->expectException(AuthorizationException::class);
        match ($action) {
            'history' => $this->chat->messages($other, $this->thread),
            'send' => $this->chat->sendMessage($other, $this->thread, 'Hello'),
            'read' => $this->chat->markAsRead($other, $this->thread, 1),
            'inbox' => $this->chat->inbox($other),
            'locked' => $this->chat->messages($this->member->forceFill(['status' => User::STATUS_LOCKED]), $this->thread),
            'admin_thread' => $this->chat->conversationFor($this->admin),
        };
    }

    public function test_conversation_for_returns_the_same_row_when_it_already_exists(): void
    {
        // Covers the race: createOrFirst reads the existing row instead of failing on the unique user_id.
        $again = $this->member->conversation()->createOrFirst();

        $this->assertSame($this->thread->id, $again->id);
        $this->assertSame($this->thread->id, $this->chat->conversationFor($this->member)->id);
        $this->assertSame(1, Conversation::where('user_id', $this->member->id)->count());
    }
}
