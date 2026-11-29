
@extends('layouts.app')

@section('title', 'Connexion - StayEasy')

@section('content')
<section class="auth-section">
    <div class="auth-container">
        <h1>Connexion</h1>
        <p>Connectez-vous à votre compte StayEasy.</p>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">Se connecter</button>
        </form>

        <p class="auth-link">
            Pas encore de compte ?
            <a href="{{ route('register') }}">S'inscrire</a>
        </p>
    </div>
</section>
@endsection
