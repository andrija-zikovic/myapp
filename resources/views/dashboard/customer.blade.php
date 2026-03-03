@extends('layouts.app')
@section('title', 'Dashboard - Kupac')
@section('content')

<div class="container">
    <div class="flex-between mb-2">
        <h1 style="font-size:1.75rem;">Dobrodošli, {{ $user->name }}</h1>
        <div class="flex gap-1">
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm">Uredi profil</a>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm">+ Novi zahtjev</a>
        </div>
    </div>

    <h2 style="font-size:1.25rem;" class="mb-1">Moji zahtjevi za posao</h2>
    @forelse($jobRequests as $job)
        <div class="card">
            <div class="flex-between">
                <div>
                    <a href="{{ route('jobs.show', $job) }}">
                        <strong style="font-size:1.1rem;">{{ $job->title }}</strong>
                    </a>
                    <div class="text-sm text-muted mt-1">
                        {{ $job->category->name }} &middot; 📍 {{ $job->city }}
                        @if($job->budget) &middot; 💰 {{ number_format($job->budget, 2) }} € @endif
                    </div>
                </div>
                <div class="flex flex-center gap-1">
                    <span class="badge {{ $job->status === 'open' ? 'badge-success' : ($job->status === 'in_progress' ? 'badge-warning' : ($job->status === 'completed' ? 'badge-primary' : 'badge-gray')) }}">
                        @switch($job->status)
                            @case('open') Otvoren @break
                            @case('in_progress') U tijeku @break
                            @case('completed') Završen @break
                            @case('cancelled') Otkazan @break
                        @endswitch
                    </span>
                    <span class="badge badge-gray">{{ $job->offers->count() }} ponuda</span>
                </div>
            </div>
            <p class="text-sm text-muted mt-1">{{ Str::limit($job->description, 150) }}</p>
            <div class="flex gap-1 mt-1">
                <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary btn-sm">Pregledaj</a>
                @if($job->status === 'open')
                    <a href="{{ route('jobs.edit', $job) }}" class="btn btn-secondary btn-sm">Uredi</a>
                @endif
                @if($job->status === 'in_progress')
                    <form action="{{ route('jobs.update', $job) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <input type="hidden" name="category_id" value="{{ $job->category_id }}">
                        <input type="hidden" name="title" value="{{ $job->title }}">
                        <input type="hidden" name="description" value="{{ $job->description }}">
                        <input type="hidden" name="city" value="{{ $job->city }}">
                        <button class="btn btn-success btn-sm">Označi kao završeno</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="card text-center text-muted">
            <p>Nemate aktivnih zahtjeva za posao.</p>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm mt-1">Objavi prvi zahtjev</a>
        </div>
    @endforelse

    @if($reviews->count())
    <h2 style="font-size:1.25rem;" class="mb-1 mt-3">Moje recenzije</h2>
    @foreach($reviews as $review)
        <div class="card">
            <div class="flex-between">
                <a href="{{ route('profile.show', $review->tradesperson) }}">
                    <strong>{{ $review->tradesperson->name }}</strong>
                </a>
                <span class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </span>
            </div>
            @if($review->comment)
                <p class="text-sm mt-1">{{ $review->comment }}</p>
            @endif
        </div>
    @endforeach
    @endif
</div>

@endsection
