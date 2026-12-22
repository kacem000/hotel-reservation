
@extends('layouts.app')

@section('content')
<section class="reservation-page">
    <div class="container">
        <div class="reservation-heading">
            <h1>Mes réservations</h1>
            <p>Consultez l'historique de vos séjours.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @forelse($reservations as $reservation)
            <div class="reservation-card">
                <div class="reservation-card-header">
                    <div>
                        <h3>{{ $reservation->room->roomType->hotel->name }}</h3>
                        <p>{{ $reservation->room->roomType->hotel->city }}</p>
                    </div>

                    <span class="reservation-status {{ $reservation->status }}">
                        {{ ucfirst($reservation->status) }}
                    </span>
                </div>

                <div class="reservation-card-details">
                    <div>
                        <span>Chambre</span>
                        <strong>{{ $reservation->room->room_number }}</strong>
                    </div>

                    <div>
                        <span>Type</span>
                        <strong>{{ $reservation->room->roomType->name }}</strong>
                    </div>

                    <div>
                        <span>Arrivée</span>
                        <strong>{{ $reservation->check_in }}</strong>
                    </div>

                    <div>
                        <span>Départ</span>
                        <strong>{{ $reservation->check_out }}</strong>
                    </div>

                    <div>
                        <span>Personnes</span>
                        <strong>{{ $reservation->guests }}</strong>
                    </div>

                    <div>
                        <span>Total</span>
                        <strong>{{ number_format($reservation->total_price, 2) }} DT</strong>
                    </div>
                </div>
<div class="reservation-actions">

                @if($reservation->status === 'pending')
                    <a href="{{ route('payments.create', $reservation) }}"
                    class="reservation-payment-btn">
                        Procéder au paiement
                    </a>
                @endif
                @if ($reservation->status === 'pending')
                    <form
                        action="{{ route('reservations.cancel', $reservation) }}"
                        method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="reservation-cancel-btn">
                            Annuler la réservation
                        </button>
                    </form>
                @endif
</div>
                @if ($reservation->status === 'completed')
                    @if (!$reservation->review)
                        <a href="{{ route('reviews.create', $reservation) }}"
                        class="reservation-review-btn">
                            Donner mon avis
                        </a>
                    @else
                        <span class="review-submitted">
                            Avis publié
                        </span>
                    @endif
                @endif
            </div>
        @empty
            <div class="reservation-empty">
                <h3>Aucune réservation pour le moment</h3>
                <p>Vous n'avez pas encore réservé de chambre.</p>
                <a href="{{ route('reservations.create') }}" class="reservation-submit-btn">
                    Réserver maintenant
                </a>
            </div>
        @endforelse

     
        

        {{ $reservations->links('pagination::default') }}
    </div>
</section>
@endsection
