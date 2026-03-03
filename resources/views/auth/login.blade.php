@extends('layouts.app')
@section('title', 'Prijava')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:2rem;">
        <div class="card-header text-center">Prijavite se</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email adresa</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Lozinka</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                    <input type="checkbox" name="remember">
                    <span class="text-sm">Zapamti me</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Prijavi se</button>

            <p class="text-center text-sm mt-2">
                Nemate račun? <a href="{{ route('register') }}">Registrirajte se</a>
            </p>
        </form>
    </div>
</div>

@endsection
