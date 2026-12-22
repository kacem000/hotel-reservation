<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Reservation $reservation)
    {
        //Vérifier que la réservation appartient au client connecté
        abort_unless($reservation->user_id === auth()->id(), 403);

        // Vérifier que la réservation est encore en attente
        if ($reservation->status !== 'pending') {
            return redirect()->route('reservations.index')
                ->with('error', 'Cette réservation ne nécessite plus de paiement.');
        }

        return view('payments.create', compact('reservation'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'method' => 'required|string|in:simulated_card',
            'cardholder' => 'required|string|min:3|max:100|regex:/^[a-zA-Z\s]+$/|alpha',
            'card_number' => 'required|string|digits_between:13,19',
            'expiry' => [
                'required',
                'string',
                'regex:/^(0[1-9]|1[0-2])\/\d{2}$/',
            ],
            'cvv' => 'required|digits_between:3,4',
        ], [
            'method.required' => 'Veuillez choisir un mode de paiement.',
            'method.in' => 'Le mode de paiement sélectionné est invalide.',
            'cardholder.required' => 'Le nom du titulaire est obligatoire.',
            'cardholder.min' => 'Le nom du titulaire doit contenir au moins 3 caractères.',
            'cardholder.max' => 'Le nom du titulaire ne peut pas dépasser 100 caractères.',
            'card_number.required' => 'Le numéro de carte est obligatoire.',
            'card_number.digits_between' => 'Le numéro de carte doit contenir chiffres entre 13 et 19 chiffres.',
            'expiry.required' => 'La date d\'expiration est obligatoire.',
            'expiry.regex' => 'La date d\'expiration doit être au format MM/YY.',
            'cvv.required' => 'Le CVV est obligatoire.',
            'cvv.digits_between' => 'Le CVV doit contenir entre 3 et 4 chiffres.',
        ]);

        DB::transaction(function () use ($reservation, $validated) {

            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status !== 'pending') {
                abort(403, 'Cette réservation a déjà été traitée.');
            }

            $reservation->payments()->create([
                'amount' => $reservation->total_price,
                'method' => $validated['method'],
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $reservation->update([
                'status' => 'confirmed',
            ]);
        });

        return redirect()->route('reservations.index')
            ->with('success', 'Paiement simulé effectué avec succès ! Votre réservation est confirmée.');
    }
}