@extends('layouts.app')
@section('title', 'Početna')
@section('content')

<div class="hero">
    <h1>Pronađite najboljeg majstora</h1>
    <p>Povežite se s provjerenim vodoinstalaterima, električarima, građevinarima, stolarima i ostalim obrtnicima u vašem gradu.</p>
    <form action="{{ route('search') }}" method="GET" style="max-width:600px; margin:0 auto; display:flex; gap:0.75rem;">
        <input type="text" name="q" class="form-control" placeholder="Što vam treba? (npr. vodoinstalater, keramičar...)" style="flex:1">
        <button type="submit" class="btn btn-lg" style="background:var(--secondary); color:white;">Traži</button>
    </form>
</div>

<div class="container">
    <!-- Categories -->
    <h2 class="mb-2" style="font-size:1.5rem;">Kategorije usluga</h2>
    <div class="grid grid-4 mb-3">
        @foreach($categories as $category)
            <a href="{{ route('search', ['category' => $category->id]) }}" class="category-card">
                <div class="category-icon">{{ $category->icon ?? '🔧' }}</div>
                <div class="category-name">{{ $category->name }}</div>
                <div class="category-count">{{ $category->services_count }} usluga</div>
            </a>
        @endforeach
    </div>

    <!-- Recent Jobs -->
    @if($recentJobs->count())
    <div class="flex-between mb-2">
        <h2 style="font-size:1.5rem;">Najnoviji zahtjevi za posao</h2>
        <a href="{{ route('jobs.index') }}" class="btn btn-outline btn-sm">Vidi sve</a>
    </div>
    <div class="grid grid-3 mb-3">
        @foreach($recentJobs as $job)
            <div class="job-card">
                <div class="flex-between mb-1">
                    <span class="badge badge-primary">{{ $job->category->name }}</span>
                    <span class="badge urgency-{{ $job->urgency }}">
                        {{ $job->urgency === 'high' ? 'Hitno' : ($job->urgency === 'medium' ? 'Srednje' : 'Nije hitno') }}
                    </span>
                </div>
                <a href="{{ route('jobs.show', $job) }}">
                    <div class="job-card-title">{{ $job->title }}</div>
                </a>
                <div class="job-card-meta">
                    <span>📍 {{ $job->city }}</span>
                    @if($job->budget)
                        <span>💰 {{ number_format($job->budget, 2) }} €</span>
                    @endif
                    <span>📅 {{ $job->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-muted mt-1">{{ Str::limit($job->description, 100) }}</p>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Featured Tradespeople -->
    @if($featuredTradespeople->count())
    <h2 class="mb-2" style="font-size:1.5rem;">Najbolje ocijenjeni majstori</h2>
    <div class="grid grid-3">
        @foreach($featuredTradespeople as $tp)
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
                    <div class="tp-card-meta">
                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= round($tp->reviews_received_avg_rating ?? 0) ? '★' : '☆' }}
                            @endfor
                        </span>
                        <span>{{ $tp->reviews_received_count }} recenzija</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- CTA -->
    <div class="card mt-3 text-center" style="background: linear-gradient(135deg, #eff6ff 0%, #f5f3ff 100%); padding: 3rem;">
        <h2 class="mb-1">Jeste li obrtnik?</h2>
        <p class="text-muted mb-2">Registrirajte se i pronađite nove kupce u vašem području.</p>
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Registriraj se kao majstor</a>
    </div>
</div>

@endsection
