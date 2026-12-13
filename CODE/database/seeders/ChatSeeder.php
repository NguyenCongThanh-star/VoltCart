<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * One sample chat (M-13) for the demo: a member asks, the shop answers, and the member's last
 * message is still unread so the admin inbox shows an unread count. Safe to run again.
 */
class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $member = User::where('email', 'nam.le@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@voltcart.vn')->firstOrFail();

        $conversation = Conversation::firstOrCreate(['user_id' => $member->id]);
        $conversation->messages()->delete();

        $start = Carbon::now()->subDay()->setTime(9, 15);
        $lines = [
            [$member, 'Chào shop, iPhone 15 128GB còn màu đen không ạ?', true],
            [$admin, 'Chào anh, màu đen hiện còn hàng. Anh đặt trước 17h hôm nay thì mai giao ạ.', true],
            [$member, 'Mã VOLT200K dùng được cho máy này không shop?', false],
        ];

        foreach ($lines as $i => [$sender, $body, $isRead]) {
            // is_read and the time are not fillable (users never set them), so the seeder sets them directly.
            $message = $conversation->messages()->make(['sender_id' => $sender->id, 'body' => $body]);
            $message->forceFill(['is_read' => $isRead, 'created_at' => $start->copy()->addMinutes($i * 7)])->save();
        }

        $conversation->forceFill(['last_message_at' => $start->copy()->addMinutes((count($lines) - 1) * 7)])->save();
    }
}
