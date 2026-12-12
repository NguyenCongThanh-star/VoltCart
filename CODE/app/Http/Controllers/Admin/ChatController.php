<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request, ChatService $chat): JsonResponse|View
    {
        if (! $request->expectsJson()) {
            return view('admin.chat');
        }

        return response()->json([
            'ok' => true,
            'conversations' => $chat->inbox($request->user()),
        ]);
    }
}
