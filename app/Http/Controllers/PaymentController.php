<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Reservation $reservation)
    {
        // Vérifier que la réservation appartient au client connecté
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

        $request->validate([
            'method' => 'required|in:simulated_card',
        ]);

        DB::transaction(function () use ($reservation, $request) {

            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status !== 'pending') {
                abort(403, 'Cette réservation a déjà été traitée.');
            }

            $reservation->payments()->create([
                'amount' => $reservation->total_price,
                'method' => $request->method,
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