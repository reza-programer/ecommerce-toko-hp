<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::where('user_id', Auth::id())
            ->orderBy('created_at')
            ->get();

        return view('pelanggan.chat', compact('messages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string'],
        ]);

        ChatMessage::create([
            'user_id' => Auth::id(),
            'sender_role' => 'pelanggan',
            'message' => $validated['message'],
        ]);

        return redirect()->route('pelanggan.chat.index');
    }
}
