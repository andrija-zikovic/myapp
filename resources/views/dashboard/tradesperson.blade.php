@extends('layouts.app')
@section('title', 'Dashboard - Majstor')
@section('content')

<div class="container">
    <div class="flex-between mb-2">
        <h1 style="font-size:1.75rem;">Dobrodošli, {{ $user->name }}</h1>
        <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm">Uredi profil</a>
    </div>

    <!-- Stats -->
    <div class="grid" style="grid-template-columns: repeat(4, 1fr); gap:1rem; margin-bottom:2rem;">
        <div class="card text-center">
            <div style="font-size:2rem; font-weight:700; color:var(--primary);">{{ $services->count() }}</div>
            <div class="text-sm text-muted">Aktivne usluge</div>
        </div>
        <div class="card text-center">
            <div style="font-size:2rem; font-weight:700; color:var(--secondary);">{{ $offers->count() }}</div>
            <div class="text-sm text-muted">Poslane ponude</div>
        </div>
        <div class="card text-center">
            <div style="font-size:2rem; font-weight:700; color:var(--success);">{{ number_format($avgRating, 1) }}</div>
            <div class="text-sm text-muted">Prosječna ocjena</div>
        </div>
        <div class="card text-center">
            <div style="font-size:2rem; font-weight:700; color:var(--gray-700);">{{ $reviewCount }}</div>
            <div class="text-sm text-muted">Recenzija</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
        <!-- Services -->
        <div>
            <div class="flex-between mb-1">
                <h2 style="font-size:1.25rem;">Moje usluge</h2>
                <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">+ Dodaj uslugu</a>
            </div>
            @forelse($services as $service)
                <div class="card">
                    <div class="flex-between">
                        <div>
                            <strong>{{ $service->title }}</strong>
                            <div class="text-sm text-muted">{{ $service->category->name }}</div>
                        </div>
                        <div class="flex gap-1">
                            <span class="badge {{ $service->is_active ? 'badge-success' : 'badge-gray' }}">
                                {{ $service->is_active ? 'Aktivna' : 'Neaktivna' }}
                            </span>
                        </div>
                    </div>
                    <div class="text-sm mt-1">
                        @if($service->price_type === 'negotiable')
                            Po dogovoru
                        @elseif($service->price_from && $service->price_to)
                            {{ number_format($service->price_from, 2) }} - {{ number_format($service->price_to, 2) }} €
                            {{ $service->price_type === 'hourly' ? '/sat' : '' }}
                        @elseif($service->price_from)
                            Od {{ number_format($service->price_from, 2) }} €
                        @endif
                    </div>
                    <div class="flex gap-1 mt-1">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-secondary btn-sm">Uredi</a>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Jeste li sigurni?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Obriši</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card text-center text-muted">
                    <p>Nemate dodanih usluga.</p>
                    <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm mt-1">Dodaj prvu uslugu</a>
                </div>
            @endforelse
        </div>

        <!-- Recent Offers & Reviews -->
        <div>
            <h2 style="font-size:1.25rem;" class="mb-1">Moje ponude</h2>
            @forelse($offers as $offer)
                <div class="card">
                    <div class="flex-between">
                        <a href="{{ route('jobs.show', $offer->jobRequest) }}">
                            <strong>{{ $offer->jobRequest->title }}</strong>
                        </a>
                        <span class="badge {{ $offer->status === 'accepted' ? 'badge-success' : ($offer->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                            {{ $offer->status === 'accepted' ? 'Prihvaćena' : ($offer->status === 'rejected' ? 'Odbijena' : 'Na čekanju') }}
                        </span>
                    </div>
                    <div class="text-sm text-muted mt-1">
                        {{ number_format($offer->price, 2) }} € &middot;
                        {{ $offer->jobRequest->user->name }} &middot;
                        {{ $offer->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="card text-center text-muted">Nemate poslanih ponuda.</div>
            @endforelse

            <h2 style="font-size:1.25rem;" class="mb-1 mt-2">Posljednje recenzije</h2>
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
                <div class="card text-center text-muted">Još nemate recenzija.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
