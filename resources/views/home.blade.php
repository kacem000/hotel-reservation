
@extends('layouts.app')

@section('title', 'Accueil - StayEasy')

@section('content')

<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">
            <span class="hero-label">
                Découvrez votre prochaine destination
            </span>

            <h1>
                Trouvez le séjour parfait pour vos prochaines vacances.
            </h1>

            <p>
                Explorez les meilleurs hôtels en Tunisie
                et réservez votre chambre en quelques clics.
            </p>

            <a href="{{ route('hotels.index') }}" class="btn-primary">
                Découvrir les hôtels
            </a>
        </div>

    </div>
</section>


<section class="featured-hotels">
    <div class="container">

        <h2>Nos hôtels populaires</h2>
        <p>Découvrez quelques-uns de nos hôtels sélectionnés.</p>

        <div class="hotels-grid">

            @forelse ($hotels as $hotel)

                <div class="hotel-card">

                    <h3>{{ $hotel->name }}</h3>

                    <p>{{ $hotel->city }}</p>

                    <p>{{ $hotel->stars }} étoiles</p>

                    <a href="{{ route('hotels.show', $hotel->id) }}">
                        Découvrir
                    </a>

                </div>

            @empty

                <p>Aucun hôtel disponible.</p>

            @endforelse

        </div>

        <a href="{{ route('hotels.index') }}" class="btn-primary">
            Voir tous les hôtels
        </a>

    </div>
</section>

@endsection
