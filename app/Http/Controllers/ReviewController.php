<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        if ($reservation->status !== 'completed') {
            return redirect()->route('reservations.index')
                ->with('error', 'Vous devez terminer votre séjour avant de laisser un avis.');
        }

        if ($reservation->review) {
            return redirect()->route('reservations.index')
                ->with('error', 'Vous avez déjà laissé un avis pour cette réservation.');
        }

        return view('reviews.create', compact('reservation'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === auth()->id(), 403);

        if ($reservation->status !== 'completed' || $reservation->review) {
            return redirect()->route('reservations.index')
                ->with('error', 'Impossible de laisser cet avis.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $reservation->review()->create([
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Votre avis a été ajouté avec succès. Merci !');
    }

}