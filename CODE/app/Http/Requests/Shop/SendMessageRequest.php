<?php

namespace App\Http\Requests\Shop;

use App\Models\Message;
use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'body' => ['bail', 'required', 'string', 'max:'.Message::MAX_LENGTH],
            'sender_id' => ['missing'],
            'conversation_id' => ['missing'],
            'is_read' => ['missing'],
        ];
    }
}
