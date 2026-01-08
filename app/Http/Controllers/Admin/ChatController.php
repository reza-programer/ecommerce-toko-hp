<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::whereHas('chatMessages')->with(['chatMessages' => function ($q) {
            $q->latest();
        }])->get();

        return view('admin.chat.index', compact('users'));
    }

    public function show(User $user)
    {
        $messages = $user->chatMessages()->orderBy('created_at')->get();

        return view('admin.chat.show', compact('user', 'messages'));
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'message' => ['required', 'string'],
        ]);

        ChatMessage::create([
            'user_id' => $user->id,
            'sender_role' => 'admin',
            'message' => $validated['message'],
        ]);

        return redirect()->route('admin.chat.show', $user);
    }
}
