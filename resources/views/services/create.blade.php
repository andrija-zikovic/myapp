@extends('layouts.app')
@section('title', 'Dodaj uslugu')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Dodaj novu uslugu</div>

        <form method="POST" action="{{ route('services.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="category_id">Kategorija</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Odaberi kategoriju</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Naziv usluge</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="Npr. Popravak curenja vode">
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Opis usluge</label>
                <textarea name="description" id="description" class="form-control" required placeholder="Opišite detaljno što nudite...">{{ old('description') }}</textarea>
                @error('description') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="price_type">Tip cijene</label>
                <select name="price_type" id="price_type" class="form-control">
                    <option value="negotiable" {{ old('price_type') === 'negotiable' ? 'selected' : '' }}>Po dogovoru</option>
                    <option value="fixed" {{ old('price_type') === 'fixed' ? 'selected' : '' }}>Fiksna cijena</option>
                    <option value="hourly" {{ old('price_type') === 'hourly' ? 'selected' : '' }}>Po satu</option>
                </select>
                @error('price_type') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="price_from">Cijena od (€)</label>
                    <input type="number" name="price_from" id="price_from" class="form-control" step="0.01" min="0" value="{{ old('price_from') }}">
                    @error('price_from') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="price_to">Cijena do (€)</label>
                    <input type="number" name="price_to" id="price_to" class="form-control" step="0.01" min="0" value="{{ old('price_to') }}">
                    @error('price_to') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Dodaj uslugu</button>
        </form>
    </div>
</div>

@endsection
