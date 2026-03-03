@extends('layouts.app')
@section('title', 'Uredi uslugu')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Uredi uslugu</div>

        <form method="POST" action="{{ route('services.update', $service) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="category_id">Kategorija</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Naziv usluge</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Opis usluge</label>
                <textarea name="description" id="description" class="form-control" required>{{ old('description', $service->description) }}</textarea>
                @error('description') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="price_type">Tip cijene</label>
                <select name="price_type" id="price_type" class="form-control">
                    <option value="negotiable" {{ $service->price_type === 'negotiable' ? 'selected' : '' }}>Po dogovoru</option>
                    <option value="fixed" {{ $service->price_type === 'fixed' ? 'selected' : '' }}>Fiksna cijena</option>
                    <option value="hourly" {{ $service->price_type === 'hourly' ? 'selected' : '' }}>Po satu</option>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="price_from">Cijena od (€)</label>
                    <input type="number" name="price_from" id="price_from" class="form-control" step="0.01" min="0" value="{{ old('price_from', $service->price_from) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="price_to">Cijena do (€)</label>
                    <input type="number" name="price_to" id="price_to" class="form-control" step="0.01" min="0" value="{{ old('price_to', $service->price_to) }}">
                </div>
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}>
                    <span>Aktivna usluga</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Spremi promjene</button>
        </form>
    </div>
</div>

@endsection
