<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** R-26 to R-30. The caller supplies the authenticated user. */
class ChatService
{
    /**
     * The member's conversation, created when they send their first message.
     * createOrFirst: if two first messages arrive together, the second insert hits the unique
     * user_id index and reads the row the first one created, instead of failing with a 500.
     */
    public function conversationFor(User $member): Conversation
    {
        return $this->existingConversationFor($member) ?? $member->conversation()->createOrFirst();
    }

    /** Reading only: a member who never wrote has no conversation yet, and reading must not create one. */
    public function existingConversationFor(User $member): ?Conversation
    {
        $this->requireRole($member, User::ROLE_CUSTOMER);

        return $member->conversation()->first();
    }

    /** Members only see that a reply comes from the shop; the admin's account name stays private. */
    public function senderColumns(User $viewer): string
    {
        return $viewer->isAdmin() ? 'sender:id,name,role' : 'sender:id,role';
    }

    public function sendMessage(User $sender, Conversation $conversation, string $body): Message
    {
        $this->authorizeAccess($sender, $conversation);
        $body = Str::trim($body);

        if ($body === '' || Str::length($body) > Message::MAX_LENGTH) {
            throw new BusinessRuleException(
                'INVALID_MESSAGE',
                'Tin nhắn phải có từ 1 đến '.Message::MAX_LENGTH.' ký tự.',
                'body',
            );
        }

        return DB::transaction(function () use ($sender, $conversation, $body) {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id,
                'body' => $body,
            ]);

            $conversation->last_message_at = $message->created_at;
            $conversation->save();

            return $message;
        });
    }

    /** @return Collection<int, Message> */
    public function messages(User $viewer, Conversation $conversation, int $afterId = 0): Collection
    {
        $this->authorizeAccess($viewer, $conversation);

        return $conversation->messages()
            ->with($this->senderColumns($viewer))
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();
    }

    // Only acknowledge messages already displayed, even if another arrives meanwhile.
    public function markAsRead(User $viewer, Conversation $conversation, int $throughId): int
    {
        $this->authorizeAccess($viewer, $conversation);

        return $conversation->messages()
            ->where('id', '<=', $throughId)
            ->where('sender_id', $viewer->isAdmin() ? '=' : '!=', $conversation->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /** @return Collection<int, Conversation> */
    public function inbox(User $admin): Collection
    {
        $this->requireRole($admin, User::ROLE_ADMIN);

        return Conversation::query()
            ->whereNotNull('last_message_at')
            ->with(['user:id,name', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->whereColumn('messages.sender_id', 'conversations.user_id')
                ->where('is_read', false)])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();
    }

    private function authorizeAccess(User $user, Conversation $conversation): void
    {
        if ($user->isAdmin()) {
            $this->requireRole($user, User::ROLE_ADMIN);

            return;
        }

        $this->requireRole($user, User::ROLE_CUSTOMER);
        if ($user->id !== $conversation->user_id) {
            throw new AuthorizationException;
        }
    }

    private function requireRole(User $user, string $role): void
    {
        if (! $user->exists || $user->status !== User::STATUS_ACTIVE || $user->role !== $role) {
            throw new AuthorizationException;
        }
    }
}
