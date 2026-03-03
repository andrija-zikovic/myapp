@extends('layouts.app')
@section('title', $user->name)
@section('content')

<div class="container">
    <!-- Profile Header -->
    <div class="card">
        <div class="profile-header">
            <div class="profile-avatar">
                @if($user->profile_photo)
                    <img src="{{ Storage::url($user->profile_photo) }}" alt="{{ $user->name }}">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            <div class="profile-info" style="flex:1;">
                <h1>{{ $user->name }}</h1>
                <div class="text-muted">
                    <span class="badge {{ $user->isTradesperson() ? 'badge-primary' : 'badge-gray' }}">
                        {{ $user->isTradesperson() ? '🔧 Majstor' : '🏠 Kupac' }}
                    </span>
                    @if($user->city)
                        &middot; 📍 {{ $user->city }}
                    @endif
                    @if($user->phone)
                        &middot; 📞 {{ $user->phone }}
                    @endif
                </div>
                @if($user->bio)
                    <p class="mt-1">{{ $user->bio }}</p>
                @endif

                @if($user->isTradesperson())
                <div class="profile-stats">
                    <div class="profile-stat">
                        <div class="profile-stat-value">{{ number_format($user->reviews_received_avg_rating ?? 0, 1) }}</div>
                        <div class="profile-stat-label">Prosječna ocjena</div>
                    </div>
                    <div class="profile-stat">
                        <div class="profile-stat-value">{{ $user->reviews_received_count ?? 0 }}</div>
                        <div class="profile-stat-label">Recenzija</div>
                    </div>
                    <div class="profile-stat">
                        <div class="profile-stat-value">{{ $services->count() }}</div>
                        <div class="profile-stat-label">Usluga</div>
                    </div>
                </div>
                @endif

                @auth
                    @if(auth()->id() !== $user->id)
                        <a href="{{ route('messages.start', $user) }}" class="btn btn-primary mt-2">Pošalji poruku</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    @if($user->isTradesperson())
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
        <!-- Services -->
        <div>
            <h2 style="font-size:1.25rem;" class="mb-1">Usluge</h2>
            @forelse($services as $service)
                <div class="card">
                    <div class="flex-between">
                        <strong>{{ $service->title }}</strong>
                        <span class="badge badge-primary">{{ $service->category->name }}</span>
                    </div>
                    <p class="text-sm text-muted mt-1">{{ $service->description }}</p>
                    <div class="text-sm mt-1" style="font-weight:600; color:var(--success);">
                        @if($service->price_type === 'negotiable')
                            Po dogovoru
                        @elseif($service->price_from && $service->price_to)
                            {{ number_format($service->price_from, 2) }} - {{ number_format($service->price_to, 2) }} €
                            {{ $service->price_type === 'hourly' ? '/sat' : '' }}
                        @elseif($service->price_from)
                            Od {{ number_format($service->price_from, 2) }} €
                        @endif
                    </div>
                </div>
            @empty
                <div class="card text-center text-muted">Nema dodanih usluga.</div>
            @endforelse
        </div>

        <!-- Reviews -->
        <div>
            <h2 style="font-size:1.25rem;" class="mb-1">Recenzije</h2>
            @forelse($reviews as $review)
                <div class="card">
                    <div class="flex-between">
                        <strong>{{ $review->reviewer->name }}</strong>
                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </span>
                    </div>
                    @if($review->comment)
                        <p class="text-sm mt-1">{{ $review->comment }}</p>
                    @endif
                    <div class="text-sm text-muted mt-1">{{ $review->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <div class="card text-center text-muted">Još nema recenzija.</div>
            @endforelse

            {{ $reviews->links() }}
        </div>
    </div>
    @endif
</div>

@endsection
