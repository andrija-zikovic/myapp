@extends('layouts.app')
@section('title', $jobRequest->title)
@section('content')

<div class="container">
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem;">
        <!-- Job Details -->
        <div>
            <div class="card">
                <div class="flex-between mb-1">
                    <span class="badge badge-primary">{{ $jobRequest->category->name }}</span>
                    <span class="badge {{ $jobRequest->status === 'open' ? 'badge-success' : ($jobRequest->status === 'in_progress' ? 'badge-warning' : ($jobRequest->status === 'completed' ? 'badge-primary' : 'badge-gray')) }}">
                        @switch($jobRequest->status)
                            @case('open') Otvoren @break
                            @case('in_progress') U tijeku @break
                            @case('completed') Završen @break
                            @case('cancelled') Otkazan @break
                        @endswitch
                    </span>
                </div>

                <h1 style="font-size:1.5rem; margin-bottom:1rem;">{{ $jobRequest->title }}</h1>

                <div class="job-card-meta mb-2">
                    <span>👤 <a href="{{ route('profile.show', $jobRequest->user) }}">{{ $jobRequest->user->name }}</a></span>
                    <span>📍 {{ $jobRequest->city }}{{ $jobRequest->address ? ', ' . $jobRequest->address : '' }}</span>
                    @if($jobRequest->budget)
                        <span>💰 Budžet: {{ number_format($jobRequest->budget, 2) }} €</span>
                    @endif
                    @if($jobRequest->deadline)
                        <span>📅 Rok: {{ $jobRequest->deadline->format('d.m.Y') }}</span>
                    @endif
                    <span class="urgency-{{ $jobRequest->urgency }}">
                        ⚡ {{ $jobRequest->urgency === 'high' ? 'Hitno' : ($jobRequest->urgency === 'medium' ? 'Srednja hitnost' : 'Nije hitno') }}
                    </span>
                </div>

                <div style="white-space: pre-wrap;">{{ $jobRequest->description }}</div>
                <div class="text-sm text-muted mt-2">Objavljeno {{ $jobRequest->created_at->diffForHumans() }}</div>
            </div>

            <!-- Offers -->
            <h2 style="font-size:1.25rem;" class="mb-1 mt-2">Ponude ({{ $jobRequest->offers->count() }})</h2>
            @forelse($jobRequest->offers as $offer)
                <div class="card">
                    <div class="flex-between">
                        <div class="flex flex-center gap-1">
                            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">
                                {{ strtoupper(substr($offer->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('profile.show', $offer->user) }}"><strong>{{ $offer->user->name }}</strong></a>
                                <div class="text-sm text-muted">{{ $offer->user->city ?? '' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div style="font-size:1.25rem; font-weight:700; color:var(--success);">{{ number_format($offer->price, 2) }} €</div>
                            @if($offer->estimated_days)
                                <div class="text-sm text-muted">~{{ $offer->estimated_days }} dana</div>
                            @endif
                        </div>
                    </div>
                    <p class="mt-1">{{ $offer->message }}</p>
                    <div class="flex-between mt-1">
                        <span class="text-sm text-muted">{{ $offer->created_at->diffForHumans() }}</span>
                        <div class="flex gap-1">
                            <span class="badge {{ $offer->status === 'accepted' ? 'badge-success' : ($offer->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                                {{ $offer->status === 'accepted' ? 'Prihvaćena' : ($offer->status === 'rejected' ? 'Odbijena' : 'Na čekanju') }}
                            </span>
                            @auth
                                @if(auth()->id() === $jobRequest->user_id && $offer->status === 'pending' && $jobRequest->status === 'open')
                                    <form action="{{ route('offers.accept', $offer) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Prihvati</button>
                                    </form>
                                    <form action="{{ route('offers.reject', $offer) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn-danger btn-sm">Odbij</button>
                                    </form>
                                @endif
                                @if(auth()->id() !== $offer->user_id)
                                    <a href="{{ route('messages.start', ['user' => $offer->user, 'job_request_id' => $jobRequest->id]) }}" class="btn btn-secondary btn-sm">Poruka</a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="card text-center text-muted">Još nema ponuda za ovaj zahtjev.</div>
            @endforelse

            <!-- Review Form (if completed) -->
            @auth
                @if($jobRequest->status === 'completed' && auth()->id() === $jobRequest->user_id && $jobRequest->acceptedOffer())
                    <div class="card mt-2">
                        <div class="card-header">Ostavite recenziju</div>
                        <form method="POST" action="{{ route('reviews.store', $jobRequest) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Ocjena</label>
                                <div class="stars stars-lg">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label style="cursor:pointer;">
                                            <input type="radio" name="rating" value="{{ $i }}" style="display:none;" {{ old('rating') == $i ? 'checked' : '' }}>
                                            <span class="star-btn" data-rating="{{ $i }}">☆</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="comment">Komentar</label>
                                <textarea name="comment" id="comment" class="form-control" placeholder="Opišite vaše iskustvo...">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Pošalji recenziju</button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <!-- Sidebar -->
        <div>
            @auth
                @if(auth()->user()->isTradesperson() && $jobRequest->status === 'open' && !$jobRequest->offers->where('user_id', auth()->id())->count())
                    <div class="card">
                        <div class="card-header">Pošalji ponudu</div>
                        <form method="POST" action="{{ route('offers.store', $jobRequest) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="price">Cijena (€)</label>
                                <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" required value="{{ old('price') }}">
                                @error('price') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="estimated_days">Procijenjeno trajanje (dana)</label>
                                <input type="number" name="estimated_days" id="estimated_days" class="form-control" min="1" value="{{ old('estimated_days') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="message">Poruka</label>
                                <textarea name="message" id="message" class="form-control" required placeholder="Opišite zašto ste pravi izbor...">{{ old('message') }}</textarea>
                                @error('message') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">Pošalji ponudu</button>
                        </form>
                    </div>
                @endif
            @else
                <div class="card text-center">
                    <p class="text-muted mb-1">Prijavite se da biste poslali ponudu</p>
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">Prijavi se</a>
                </div>
            @endauth

            <!-- Job Info Card -->
            <div class="card mt-1">
                <h3 style="font-size:1rem; margin-bottom:0.75rem;">Informacije</h3>
                <div style="display:grid; gap:0.5rem; font-size:0.9rem;">
                    <div class="flex-between">
                        <span class="text-muted">Kategorija</span>
                        <strong>{{ $jobRequest->category->name }}</strong>
                    </div>
                    <div class="flex-between">
                        <span class="text-muted">Grad</span>
                        <strong>{{ $jobRequest->city }}</strong>
                    </div>
                    @if($jobRequest->budget)
                    <div class="flex-between">
                        <span class="text-muted">Budžet</span>
                        <strong>{{ number_format($jobRequest->budget, 2) }} €</strong>
                    </div>
                    @endif
                    <div class="flex-between">
                        <span class="text-muted">Ponuda</span>
                        <strong>{{ $jobRequest->offers->count() }}</strong>
                    </div>
                    <div class="flex-between">
                        <span class="text-muted">Objavljeno</span>
                        <strong>{{ $jobRequest->created_at->format('d.m.Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.star-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const rating = this.dataset.rating;
        document.querySelectorAll('.star-btn').forEach((b, i) => {
            b.textContent = (i + 1) <= rating ? '★' : '☆';
        });
    });
});
</script>

@endsection
