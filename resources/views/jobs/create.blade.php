@extends('layouts.app')
@section('title', 'Novi zahtjev za posao')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Objavite zahtjev za posao</div>

        <form method="POST" action="{{ route('jobs.store') }}">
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
                <label class="form-label" for="title">Naslov</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="Npr. Potreban vodoinstalater za popravak cijevi">
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Opis posla</label>
                <textarea name="description" id="description" class="form-control" required rows="5" placeholder="Detaljno opišite što trebate...">{{ old('description') }}</textarea>
                @error('description') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="city">Grad</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', auth()->user()->city) }}" required>
                    @error('city') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="address">Adresa (opcionalno)</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}">
                    @error('address') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="budget">Budžet (€, opcionalno)</label>
                    <input type="number" name="budget" id="budget" class="form-control" step="0.01" min="0" value="{{ old('budget') }}">
                    @error('budget') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="deadline">Rok (opcionalno)</label>
                    <input type="date" name="deadline" id="deadline" class="form-control" value="{{ old('deadline') }}">
                    @error('deadline') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Hitnost</label>
                <div style="display:flex; gap:1rem;">
                    <label style="flex:1; padding:0.75rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center;">
                        <input type="radio" name="urgency" value="low" {{ old('urgency') === 'low' ? 'checked' : '' }} style="margin-right:0.5rem;">
                        Nije hitno
                    </label>
                    <label style="flex:1; padding:0.75rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center;">
                        <input type="radio" name="urgency" value="medium" {{ old('urgency', 'medium') === 'medium' ? 'checked' : '' }} style="margin-right:0.5rem;">
                        Srednje
                    </label>
                    <label style="flex:1; padding:0.75rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center;">
                        <input type="radio" name="urgency" value="high" {{ old('urgency') === 'high' ? 'checked' : '' }} style="margin-right:0.5rem;">
                        Hitno
                    </label>
                </div>
                @error('urgency') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Objavi zahtjev</button>
        </form>
    </div>
</div>

@endsection
