<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Afficher le formulaire de réservation
   public function create(Request $request)
{
    $hotels = Hotel::with([
        'roomTypes' => function ($query) {
            $query->whereHas('rooms', function ($rooms) {
                $rooms->where('status', 'active');
            });
        }
    ])->orderBy('name')->get();

    $hotelData = $hotels->map(function ($hotel) {
        return [
            'id' => $hotel->id,
            'room_types' => $hotel->roomTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'price' => $type->price_per_night,
                    'capacity' => $type->capacity,
                ];
            })->values(),
        ];
    })->values();

    $selectedHotelId = $request->query('hotel_id');
$selectedRoomTypeId = $request->query('room_type_id');

    return view('reservations.create', compact(
        'hotels',
        'hotelData',
        'selectedHotelId',
        'selectedRoomTypeId'
    ));
}

    // Enregistrer une réservation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
        ]);

        $roomType = RoomType::where('id', $validated['room_type_id'])
            ->where('hotel_id', $validated['hotel_id'])
            ->first();

        if (!$roomType) {
            return back()->withInput()->withErrors([
                'room_type_id' => 'Ce type de chambre ne correspond pas à cet hôtel.'
            ]);
        }

        if ($validated['guests'] > $roomType->capacity) {
            return back()->withInput()->withErrors([
                'guests' => 'Le nombre de personnes dépasse la capacité de cette chambre.'
            ]);
        }

        $reservation = DB::transaction(function () use ($validated, $roomType, $request) {

            // Chercher une chambre active et disponible
            $room = Room::where('room_type_id', $roomType->id)
                ->where('status', 'active')
                ->whereDoesntHave('reservations', function ($query) use ($validated) {
                    $query->where('status', '!=', 'cancelled')
                        ->where('check_in', '<', $validated['check_out'])
                        ->where('check_out', '>', $validated['check_in']);
                })
                ->lockForUpdate()
                ->first();

            if (!$room) {
                return null;
            }

            // Calculer le nombre de nuits
            $nights = Carbon::parse($validated['check_in'])
                ->diffInDays(Carbon::parse($validated['check_out']));

            $totalPrice = $nights * $roomType->price_per_night;

            // Créer la réservation
            return $request->user()->reservations()->create([
                'room_id' => $room->id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'guests' => $validated['guests'],
                'price_per_night' => $roomType->price_per_night,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);
        });

        if (!$reservation) {
            return back()->withInput()->withErrors([
                'check_in' => 'Aucune chambre disponible pour ces dates.'
            ]);
        }

        return redirect()->route('reservations.index')
            ->with('success', 'Votre réservation a été créée avec succès. Vous pouvez maintenant procéder au paiement.');
    }

    // Historique des réservations du client connecté
    public function index(Request $request)
    {
        $reservations = $request->user()
            ->reservations()
            ->with('room.roomType.hotel')
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }
    public function cancel(Reservation $reservation)
    {
        // Vérifier que la réservation appartient au client connecté
        abort_unless($reservation->user_id === auth()->id(), 403);

        // Autoriser l'annulation uniquement si elle est en attente de paiement
        if ($reservation->status !== 'pending') {
            return redirect()->route('reservations.index')
                ->with('error', 'Cette réservation ne peut plus être annulée directement.');
        }

        $reservation->update([
            'status' => 'cancelled'
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Votre réservation a été annulée avec succès.');
    }
}
