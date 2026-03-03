@extends('layouts.app')
@section('title', 'Uredi profil')
@section('content')

<div class="container-sm">
    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Uredi profil</div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Ime i prezime</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="city">Grad</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $user->city) }}">
                    @error('city') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Adresa</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $user->address) }}">
                @error('address') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="bio">O meni</label>
                <textarea name="bio" id="bio" class="form-control" rows="4">{{ old('bio', $user->bio) }}</textarea>
                @error('bio') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="profile_photo">Profilna fotografija</label>
                @if($user->profile_photo)
                    <div class="mb-1">
                        <img src="{{ Storage::url($user->profile_photo) }}" alt="Profil" style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
                    </div>
                @endif
                <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*">
                @error('profile_photo') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Spremi promjene</button>
        </form>
    </div>
</div>

@endsection
