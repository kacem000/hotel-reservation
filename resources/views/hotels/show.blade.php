
@extends('layouts.app')

@section('title', $hotel->name . ' - StayEasy')

@section('content')

<section class="hotel-details">
    <div class="container">

        <a href="{{ route('hotels.index') }}" class="back-link">
            &larr; Retour aux hôtels
        </a>

        <div class="hotel-header">
            <div>
                <h1>{{ $hotel->name }}</h1>
                <p>{{ $hotel->city }} - {{ $hotel->address }}</p>
                <p>{{ $hotel->stars }} étoiles</p>
            </div>
        </div>

        @if ($hotel->image)
            <div class="hotel-details-image">
                <img
                    src="{{ asset('storage/' . $hotel->image) }}"
                    alt="{{ $hotel->name }}"
                >
            </div>
        @endif

        <div class="hotel-description">
            <h2>À propos de cet hôtel</h2>
            <p>{{ $hotel->description ?? 'Aucune description disponible.' }}</p>
        </div>

        <div class="room-types-section">
            <h2>Nos catégories de chambres</h2>

            <div class="room-types-grid">

                @forelse ($hotel->roomTypes as $type)

                    <div class="room-type-card">

                        <h3>{{ $type->name }}</h3>

                        <p>{{ $type->description }}</p>

                        <p>
                            Capacité :
                            {{ $type->capacity }}
                            personne(s)
                        </p>

                        <p>
                            Chambres disponibles :
                            {{ $type->rooms->where('status', 'active')->count() }}
                        </p>

                        <div class="room-type-footer">
                            <div class="room-price">
                                {{ number_format($type->price_per_night, 2) }}
                                TND / nuit
                            </div>
                            <a href="{{ route('reservations.create', [
                                'hotel_id' => $hotel->id,
                                'room_type_id' => $type->id
                            ]) }}" class="reservation-submit-btn">
                                Réserver une chambre
                            </a>
                        </div>
                    </div>

                @empty

                    <p>Aucune catégorie de chambre disponible.</p>

                @endforelse

            </div>
        </div>

        {{-- Section des avis --}}
<section class="hotel-reviews">

    <div class="reviews-heading">
        <h2>Avis des clients</h2>

        <div class="reviews-summary">
            <span class="average-rating">
                {{ number_format($averageRating, 1) }} / 5
            </span>

            <span class="review-stars">
                @for ($i = 1; $i <= 5; $i++)
                    {{ $i <= round($averageRating) ? '★' : '☆' }}
                @endfor
            </span>

            <span class="review-count">
                ({{ $reviewCount }} avis)
            </span>
        </div>
    </div>

    @forelse ($reviews as $review)

        <div class="review-card">

            <div class="review-card-header">
                <div>
                    <h3>{{ $review->user->name }}</h3>

                    <span class="review-date">
                        {{ $review->created_at->format('d/m/Y') }}
                    </span>
                </div>

                <div class="review-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </div>
            </div>

            @if ($review->comment)
                <p class="review-comment">
                    {{ $review->comment }}
                </p>
            @endif

        </div>

    @empty

        <p class="no-reviews">
            Aucun avis pour cet hôtel pour le moment.
        </p>

    @endforelse

</section>

    </div>
</section>

@endsection
