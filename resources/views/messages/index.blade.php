@extends('layouts.app')
@section('title', 'Poruke')
@section('content')

<div class="container">
    <h1 style="font-size:1.75rem;" class="mb-2">Poruke</h1>

    <div class="card" style="padding:0; overflow:hidden;">
        @forelse($conversations as $conversation)
            @php
                $other = $conversation->user_one_id === auth()->id() ? $conversation->userTwo : $conversation->userOne;
                $lastMsg = $conversation->messages->first();
                $unread = $conversation->unreadCountFor(auth()->user());
            @endphp
            <a href="{{ route('messages.show', $conversation) }}" style="text-decoration:none; color:inherit;">
                <div class="conversation-item {{ $unread > 0 ? 'unread' : '' }}">
                    <div style="width:48px;height:48px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.25rem;flex-shrink:0;">
                        {{ strtoupper(substr($other->name, 0, 1)) }}
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div class="flex-between">
                            <strong>{{ $other->name }}</strong>
                            @if($lastMsg)
                                <span class="text-sm text-muted">{{ $lastMsg->created_at->diffForHumans() }}</span>
                            @endif
                        </div>
                        @if($lastMsg)
                            <p class="text-sm text-muted" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $lastMsg->sender_id === auth()->id() ? 'Vi: ' : '' }}{{ Str::limit($lastMsg->body, 60) }}
                            </p>
                        @endif
                    </div>
                    @if($unread > 0)
                        <span class="badge badge-primary" style="border-radius:50%; width:24px; height:24px; display:flex; align-items:center; justify-content:center;">{{ $unread }}</span>
                    @endif
                </div>
            </a>
        @empty
            <div style="padding:3rem; text-align:center;" class="text-muted">
                <p>Nemate poruka.</p>
                <p class="text-sm mt-1">Započnite razgovor s majstorom sa stranice njegovog profila.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
