<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageOversightController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $conversations = Conversation::query()
            ->with(['participants:id,name', 'latestMessage.sender:id,name'])
            ->withCount('messages')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('subject', 'like', "%{$q}%")
                      ->orWhereHas('participants', fn ($p) => $p->where('users.name', 'like', "%{$q}%"))
                      ->orWhereHas('messages', fn ($m) => $m->where('body', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('last_message_at')
            ->paginate(20)
            ->withQueryString();

        return view('superadmin.messages.index', [
            'conversations'      => $conversations,
            'q'                  => $q,
            'totalConversations' => Conversation::count(),
            'totalMessages'      => Message::count(),
        ]);
    }

    public function show(Conversation $conversation)
    {
        $conversation->load('participants:id,name');

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->oldest()
            ->paginate(50);

        return view('superadmin.messages.show', compact('conversation', 'messages'));
    }
}