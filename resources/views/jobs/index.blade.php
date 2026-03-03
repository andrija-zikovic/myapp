@extends('layouts.app')
@section('title', 'Poslovi')
@section('content')

<div class="container">
    <div class="flex-between mb-2">
        <h1 style="font-size:1.75rem;">Otvoreni zahtjevi za posao</h1>
        @auth
            @if(auth()->user()->isCustomer())
                <a href="{{ route('jobs.create') }}" class="btn btn-primary">+ Novi zahtjev</a>
            @endif
        @endauth
    </div>

    <!-- Filters -->
    <div class="card mb-2">
        <form action="{{ route('jobs.index') }}" method="GET" style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:flex-end;">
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
                <label class="form-label">Hitnost</label>
                <select name="urgency" class="form-control">
                    <option value="">Sva hitnost</option>
                    <option value="low" {{ request('urgency') === 'low' ? 'selected' : '' }}>Nije hitno</option>
                    <option value="medium" {{ request('urgency') === 'medium' ? 'selected' : '' }}>Srednje</option>
                    <option value="high" {{ request('urgency') === 'high' ? 'selected' : '' }}>Hitno</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:0;">Filtriraj</button>
        </form>
    </div>

    <p class="text-muted mb-2">Pronađeno {{ $jobs->total() }} zahtjeva</p>

    <div class="grid grid-3">
        @forelse($jobs as $job)
            <div class="job-card">
                <div class="flex-between mb-1">
                    <span class="badge badge-primary">{{ $job->category->name }}</span>
                    <span class="badge urgency-{{ $job->urgency }}" style="background: {{ $job->urgency === 'high' ? '#fee2e2' : ($job->urgency === 'medium' ? '#fef3c7' : '#d1fae5') }};">
                        {{ $job->urgency === 'high' ? 'Hitno' : ($job->urgency === 'medium' ? 'Srednje' : 'Nije hitno') }}
                    </span>
                </div>
                <a href="{{ route('jobs.show', $job) }}">
                    <div class="job-card-title">{{ $job->title }}</div>
                </a>
                <div class="job-card-meta">
                    <span>👤 {{ $job->user->name }}</span>
                    <span>📍 {{ $job->city }}</span>
                    @if($job->budget)
                        <span>💰 {{ number_format($job->budget, 2) }} €</span>
                    @endif
                </div>
                <p class="text-sm text-muted mt-1">{{ Str::limit($job->description, 120) }}</p>
                <div class="flex-between mt-1">
                    <span class="text-sm text-muted">{{ $job->created_at->diffForHumans() }}</span>
                    <span class="badge badge-gray">{{ $job->offers_count }} ponuda</span>
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1;">
                <p class="text-center text-muted">Nema otvorenih zahtjeva za posao.</p>
            </div>
        @endforelse
    </div>

    {{ $jobs->links() }}
</div>

@endsection
