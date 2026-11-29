<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Review;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::with('roomTypes')
            ->withMin('roomTypes', 'price_per_night');

        // Recherche par ville
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Filtre par nombre d'étoiles
        if ($request->filled('stars')) {
            $query->where('stars', $request->stars);
        }

        // Tri des résultats
        switch ($request->sort) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'stars_desc':
                $query->orderBy('stars', 'desc');
                break;

            case 'price_asc':
                $query->orderBy('room_types_min_price_per_night', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('room_types_min_price_per_night', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $hotels = $query->paginate(9)->withQueryString();

        $cities = Hotel::select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('hotels.index', compact('hotels', 'cities'));
    }


        public function show($id)
    {
        $hotel = Hotel::with('roomTypes.rooms')->findOrFail($id);

        // Récupérer les avis associés à cet hôtel
        $reviews = Review::with('user')
            ->whereHas('reservation.room.roomType', function ($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id);
            })
            ->latest()
            ->get();

        // Calculer la note moyenne
        $averageRating = $reviews->avg('rating') ?? 0;

        // Nombre total d'avis
        $reviewCount = $reviews->count();

        return view('hotels.show', compact(
            'hotel',
            'reviews',
            'averageRating',
            'reviewCount'
        ));
    }

}
