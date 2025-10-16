<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Show chat for a course/class
    public function show($chatId)
    {
        $chat = \App\Models\Chat::findOrFail($chatId);
        $messages = $chat->messages()->with('user')->get();
        return view('chat.show', compact('chat', 'messages'));
    }

    // Send a message
    public function send(\Illuminate\Http\Request $request, $chatId)
    {
        $chat = \App\Models\Chat::findOrFail($chatId);
        $chat->messages()->create([
            'user_id' => Auth::id(),
            'message' => $request->input('message'),
        ]);
        return back();
    }
} 