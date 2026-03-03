@extends('layouts.app')
@section('title', 'Uredi zahtjev')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Uredi zahtjev za posao</div>

        <form method="POST" action="{{ route('jobs.update', $jobRequest) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="category_id">Kategorija</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $jobRequest->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Naslov</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $jobRequest->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Opis posla</label>
                <textarea name="description" id="description" class="form-control" required rows="5">{{ old('description', $jobRequest->description) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="city">Grad</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $jobRequest->city) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="address">Adresa</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $jobRequest->address) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="budget">Budžet (€)</label>
                    <input type="number" name="budget" id="budget" class="form-control" step="0.01" min="0" value="{{ old('budget', $jobRequest->budget) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="deadline">Rok</label>
                    <input type="date" name="deadline" id="deadline" class="form-control" value="{{ old('deadline', $jobRequest->deadline?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Hitnost</label>
                <div style="display:flex; gap:1rem;">
                    @foreach(['low' => 'Nije hitno', 'medium' => 'Srednje', 'high' => 'Hitno'] as $val => $label)
                        <label style="flex:1; padding:0.75rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center;">
                            <input type="radio" name="urgency" value="{{ $val }}" {{ $jobRequest->urgency === $val ? 'checked' : '' }} style="margin-right:0.5rem;">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Spremi promjene</button>
        </form>
    </div>
</div>

@endsection
