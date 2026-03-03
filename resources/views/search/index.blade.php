@extends('layouts.app')
@section('title', 'Pronađi majstora')
@section('content')

<div class="container">
    <h1 style="font-size:1.75rem;" class="mb-2">Pronađi majstora</h1>

    <!-- Search Filters -->
    <div class="card mb-2">
        <form action="{{ route('search') }}" method="GET" style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:flex-end;">
            <div class="form-group" style="flex:2; margin-bottom:0;">
                <label class="form-label">Pretraga</label>
                <input type="text" name="q" class="form-control" placeholder="Ime, usluga..." value="{{ request('q') }}">
            </div>
            <div class="form-group" style="flex:1; margin-bottom:0;">
                <label class="form-label">Kategorija</label>
                <select name="category" class="form-control">
                    <option value="">Sve kategorije</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:1; margin-bottom:0;">
                <label class="form-label">Grad</label>
                <input type="text" name="city" class="form-control" placeholder="Npr. Zagreb" value="{{ request('city') }}">
            </div>
            <div class="form-group" style="flex:1; margin-bottom:0;">
                <label class="form-label">Sortiraj</label>
                <select name="sort" class="form-control">
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Najviša ocjena</option>
                    <option value="reviews" {{ request('sort') === 'reviews' ? 'selected' : '' }}>Najviše recenzija</option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Najnoviji</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:0;">Traži</button>
        </form>
    </div>

    <!-- Results -->
    <p class="text-muted mb-2">Pronađeno {{ $tradespeople->total() }} majstora</p>

    <div class="grid grid-3">
        @forelse($tradespeople as $tp)
            <div class="tp-card">
                <div class="tp-card-body">
                    <div class="tp-card-avatar">
                        @if($tp->profile_photo)
                            <img src="{{ Storage::url($tp->profile_photo) }}" alt="{{ $tp->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                        @else
                            {{ strtoupper(substr($tp->name, 0, 1)) }}
                        @endif
                    </div>
                    <a href="{{ route('profile.show', $tp) }}">
                        <div class="tp-card-name">{{ $tp->name }}</div>
                    </a>
                    <div class="tp-card-location">📍 {{ $tp->city ?? 'Nije navedeno' }}</div>
                    @if($tp->bio)
                        <p class="text-sm text-muted mt-1">{{ Str::limit($tp->bio, 80) }}</p>
                    @endif
                    <div class="tp-card-meta mt-1">
                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= round($tp->reviews_received_avg_rating ?? 0) ? '★' : '☆' }}
                            @endfor
                            <span class="text-muted">({{ number_format($tp->reviews_received_avg_rating ?? 0, 1) }})</span>
                        </span>
                        <span>{{ $tp->reviews_received_count }} recenzija</span>
                    </div>
                    <div class="mt-1">
                        <a href="{{ route('profile.show', $tp) }}" class="btn btn-outline btn-sm" style="width:100%;">Pogledaj profil</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1;">
                <p class="text-center text-muted">Nema pronađenih majstora za zadane kriterije.</p>
            </div>
        @endforelse
    </div>

    {{ $tradespeople->links() }}
</div>

@endsection
