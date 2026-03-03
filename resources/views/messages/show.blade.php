@extends('layouts.app')
@section('title', 'Razgovor s ' . $otherUser->name)
@section('content')

<div class="container" style="padding-top:1rem; padding-bottom:1rem;">
    <div class="card" style="padding:0; overflow:hidden;">
        <!-- Chat Header -->
        <div style="padding:1rem 1.5rem; border-bottom:1px solid var(--gray-200); display:flex; align-items:center; gap:1rem; background:white;">
            <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm">&larr;</a>
            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">
                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
            </div>
            <div>
                <a href="{{ route('profile.show', $otherUser) }}"><strong>{{ $otherUser->name }}</strong></a>
                <div class="text-sm text-muted">{{ $otherUser->isTradesperson() ? '🔧 Majstor' : '🏠 Kupac' }} &middot; {{ $otherUser->city ?? '' }}</div>
            </div>
        </div>

        <!-- Messages -->
        <div class="chat-messages" id="chat-messages" style="max-height:60vh; overflow-y:auto; padding:1.5rem; background:var(--gray-50);">
            @forelse($messages as $message)
                <div style="display:flex; flex-direction:column; align-items:{{ $message->sender_id === auth()->id() ? 'flex-end' : 'flex-start' }};">
                    <div class="message-bubble {{ $message->sender_id === auth()->id() ? 'message-sent' : 'message-received' }}">
                        {{ $message->body }}
                    </div>
                    <div class="message-time {{ $message->sender_id === auth()->id() ? 'message-time-sent' : '' }}">
                        {{ $message->created_at->format('d.m.Y H:i') }}
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Započnite razgovor!</p>
            @endforelse
        </div>

        <!-- Input -->
        <form action="{{ route('messages.store', $conversation) }}" method="POST" class="chat-input">
            @csrf
            <input type="text" name="body" class="form-control" placeholder="Napišite poruku..." required autofocus>
            <button type="submit" class="btn btn-primary">Pošalji</button>
        </form>
    </div>
</div>

<script>
    const chatMessages = document.getElementById('chat-messages');
    chatMessages.scrollTop = chatMessages.scrollHeight;
</script>

@endsection
