<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with([
            'user',
            'room.roomType.hotel'
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->paginate(10)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled',
        ]);

        if (
            $validated['status'] === 'completed' &&
            $reservation->check_out > now()->toDateString()
        ) {
            return back()->with(
                'error',
                'Impossible de terminer une réservation avant la date de départ.'
            );
        }

        if ($reservation->status === 'completed') {
            return back()->with(
                'error',
                'Cette réservation est déjà terminée.'
            );
        }

        $reservation->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Statut de la réservation mis à jour.');
    }
}