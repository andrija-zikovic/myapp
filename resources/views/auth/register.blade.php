@extends('layouts.app')
@section('title', 'Registracija')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:2rem;">
        <div class="card-header text-center">Kreirajte račun</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Tip računa</label>
                <div style="display:flex; gap:1rem;">
                    <label style="flex:1; padding:1rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center; transition: border-color 0.2s;">
                        <input type="radio" name="role" value="customer" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }} style="margin-bottom:0.5rem;">
                        <div style="font-weight:600;">🏠 Kupac</div>
                        <div class="text-sm text-muted">Tražim majstora</div>
                    </label>
                    <label style="flex:1; padding:1rem; border:2px solid var(--gray-300); border-radius:var(--radius); cursor:pointer; text-align:center; transition: border-color 0.2s;">
                        <input type="radio" name="role" value="tradesperson" {{ old('role') === 'tradesperson' ? 'checked' : '' }} style="margin-bottom:0.5rem;">
                        <div style="font-weight:600;">🔧 Majstor</div>
                        <div class="text-sm text-muted">Nudim usluge</div>
                    </label>
                </div>
                @error('role') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Ime i prezime</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email adresa</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="city">Grad</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
                    @error('city') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Lozinka</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Potvrdite lozinku</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Registriraj se</button>

            <p class="text-center text-sm mt-2">
                Već imate račun? <a href="{{ route('login') }}">Prijavite se</a>
            </p>
        </form>
    </div>
</div>

@endsection
