
@extends('layouts.app')

@section('title', 'Nos hôtels - StayEasy')

@section('content')

<section class="hotels-section">
    <div class="container">
        <form action="{{ route('hotels.index') }}" method="GET" class="filter-form">

    <div class="filter-group">
        <label for="city">Ville</label>
        <select name="city" id="city">
            <option value="">Toutes les villes</option>

            @foreach ($cities as $city)
                <option value="{{ $city }}"
                    {{ request('city') == $city ? 'selected' : '' }}>
                    {{ $city }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="filter-group">
        <label for="stars">Étoiles</label>
        <select name="stars" id="stars">
            <option value="">Toutes</option>

            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}"
                    {{ request('stars') == $i ? 'selected' : '' }}>
                    {{ $i }} étoile(s)
                </option>
            @endfor
        </select>
    </div>

    <div class="filter-group">
        <label for="sort">Trier par</label>
        <select name="sort" id="sort">
            <option value="">Plus récents</option>
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                Nom (A-Z)
            </option>
            <option value="stars_desc" {{ request('sort') == 'stars_desc' ? 'selected' : '' }}>
                Nombre d'étoiles
            </option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                Prix croissant
            </option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                Prix décroissant
            </option>
        </select>
    </div>

    <button type="submit">Rechercher</button>

    <a href="{{ route('hotels.index') }}">Réinitialiser</a>

</form>
        <h1>Découvrez nos hôtels</h1>
        <p>Explorez notre sélection d'hôtels en Tunisie.</p>

        <div class="hotels-grid">

            @forelse ($hotels as $hotel)

                <div class="hotel-card">

                    <div class="hotel-image">
                        @if ($hotel->image)
                            <img src="{{ asset('storage/' . $hotel->image) }}"
                                 alt="{{ $hotel->name }}">
                        @else
                            <div class="no-image">
                                IMAGE COMING SOON
                            </div>
                        @endif
                    </div>

                    <div class="hotel-info">

                        <h2>{{ $hotel->name }}</h2>

                        <p>{{ $hotel->city }}</p>

                        <p>{{ $hotel->stars }} étoiles</p>

                        <p>{{ $hotel->description }}</p>

                        <a href="{{ route('hotels.show', $hotel->id) }}">
                            Découvrir
                        </a>

                    </div>
                </div>

            @empty

                <p>Aucun hôtel disponible pour le moment.</p>

            @endforelse

        </div>

        <div class="pagination-container">
        {{ $hotels->links('pagination::default') }}
        </div>

    </div>
</section>


@endsection
