
@extends('layouts.app')

@section('content')
<section class="reservation-page">
    <div class="container">

        <div class="reservation-heading">
            <h1>Paiement de votre réservation</h1>
            <p>Vérifiez les informations avant de confirmer.</p>
        </div>

        <div class="reservation-form-container">

            <h2>Récapitulatif</h2>

            <p><strong>Réservation :</strong> #{{ $reservation->id }}</p>

            <p><strong>Hôtel :</strong>
                {{ $reservation->room->roomType->hotel->name }}
            </p>

            <p><strong>Arrivée :</strong> {{ $reservation->check_in }}</p>

            <p><strong>Départ :</strong> {{ $reservation->check_out }}</p>

            <p><strong>Montant total :</strong>
                {{ number_format($reservation->total_price, 2) }} DT
            </p>

            <hr>

            <form action="{{ route('payments.store', $reservation) }}" method="POST">
                @csrf

                <div class="reservation-form-group">
                    <label for="method">Mode de paiement</label>

                    <select name="method" id="method" required>
                        <option value="">Choisir une méthode</option>
                        <option value="simulated_card">Visa</option>
                        <option value="simulated_card">Mastercard</option>
                        <option value="simulated_card">E-dinar</option>
                        <option value="simulated_card">Edinar-smart</option>
                    </select>

                    @error('method')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div id="card-form" style="display: none;">

                    <div class="reservation-form-group">
                        <label for="cardholder">Nom du titulaire</label>
                        <input type="text" id="cardholder"
                               name="cardholder" required disabled>
                    </div>

                    <div class="reservation-form-group">
                        <label for="card_number">Numéro de carte</label>
                        <input type="text" id="card_number"
                               name="card_number" required disabled>
                    </div>

                    <div class="reservation-form-group">
                        <label for="expiry">Date d'expiration</label>
                        <input type="text" id="expiry"
                               name="expiry" placeholder="MM/YY"
                               required disabled>
                    </div>

                    <div class="reservation-form-group">
                        <label for="cvv">CVV</label>
                        <input type="password" id="cvv"
                               name="cvv" required disabled>
                    </div>

                </div>

                <button type="submit" class="reservation-submit-btn">
                    payer
                </button>
            </form>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const methodSelect = document.getElementById('method');
        const cardForm = document.getElementById('card-form');
        const cardInputs = cardForm.querySelectorAll('input');

        methodSelect.addEventListener('change', function () {
            const selected = this.value !== '';

            cardForm.style.display = selected ? 'block' : 'none';

            cardInputs.forEach(function (input) {
                input.disabled = !selected;
            });
        });
    });
</script>
@endsection
