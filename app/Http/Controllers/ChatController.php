<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();

        return view('chatclient.chat', compact('messages'));
    }

    public function send(Request $request)
    {
        Message::create([
            'sender' => 'client',
            'message' => $request->message,
        ]);

        return back();
    }

    public function reply(Request $request)
    {
        Message::create([
            'sender' => 'admin',
            'message' => $request->message,
        ]);

        return back();
    }
}