<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\Hotel;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::with('hotel')
            ->withCount('rooms')
            ->latest()
            ->paginate(10);

        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        $hotels = Hotel::orderBy('name')->get();

        return view('admin.room-types.create', compact('hotels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
        ]);

        RoomType::create($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Type de chambre ajouté avec succès.');
    }

    public function edit(RoomType $roomType)
    {
        $hotels = Hotel::orderBy('name')->get();

        return view('admin.room-types.edit', compact('roomType', 'hotels'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
        ]);

        $roomType->update($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Type de chambre modifié avec succès.');
    }

    public function destroy(RoomType $roomType)
    {
        foreach ($roomType->rooms as $room) {
            if ($room->reservations()->exists()) {
                return back()->with(
                    'error',
                    'Impossible de supprimer ce type : certaines chambres possèdent des réservations.'
                );
            }
        }

        $roomType->rooms()->delete();
        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Type de chambre supprimé avec succès.');
    }
}
