<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $conversations = Conversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne', 'userTwo', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->get()
            ->sortByDesc(fn($c) => $c->messages->first()?->created_at);

        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless(
            $conversation->user_one_id === $user->id || $conversation->user_two_id === $user->id,
            403
        );

        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()->with('sender')->oldest()->get();
        $otherUser = $conversation->user_one_id === $user->id
            ? $conversation->userTwo
            : $conversation->userOne;

        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless(
            $conversation->user_one_id === $user->id || $conversation->user_two_id === $user->id,
            403
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('messages.show', $conversation);
    }

    public function startConversation(Request $request, User $user)
    {
        $authUser = Auth::user();
        abort_if($authUser->id === $user->id, 403);

        $userIds = [min($authUser->id, $user->id), max($authUser->id, $user->id)];

        $conversation = Conversation::firstOrCreate(
            ['user_one_id' => $userIds[0], 'user_two_id' => $userIds[1]],
            ['job_request_id' => $request->get('job_request_id')]
        );

        return redirect()->route('messages.show', $conversation);
    }
}
