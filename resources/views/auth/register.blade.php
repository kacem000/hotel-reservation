
@extends('layouts.app')

@section('title', 'Inscription - StayEasy')

@section('content')
<section class="auth-section">
    <div class="auth-container">
        <h1>Créer un compte</h1>
        <p>Rejoignez StayEasy pour réserver votre prochain séjour.</p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name"
                value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="phone">Téléphone</label>
            <input type="text" id="phone" name="phone"
                value="{{ old('phone') }}">
            @error('phone') <p class="error">{{ $message }}</p> @enderror

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation" required>

            <button type="submit">Créer mon compte</button>
        </form>

        <p class="auth-link">
            Déjà inscrit ?
            <a href="{{ route('login') }}">Se connecter</a>
        </p>
    </div>
</section>
@endsection
