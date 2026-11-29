<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType.hotel')
            ->latest()
            ->paginate(10);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::with('hotel')
            ->orderBy('name')
            ->get();

        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:255',
            'floor' => 'nullable|integer',
            'status' => 'required|in:active,maintenance',
        ]);

        $exists = Room::where('room_type_id', $validated['room_type_id'])
            ->where('room_number', $validated['room_number'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'room_number' => 'Ce numéro existe déjà pour ce type de chambre.'
                ]);
        }

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Chambre ajoutée avec succès.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::with('hotel')
            ->orderBy('name')
            ->get();

        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:255',
            'floor' => 'nullable|integer',
            'status' => 'required|in:active,maintenance',
        ]);

        $exists = Room::where('room_type_id', $validated['room_type_id'])
            ->where('room_number', $validated['room_number'])
            ->where('id', '!=', $room->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'room_number' => 'Ce numéro existe déjà pour ce type de chambre.'
                ]);
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Chambre modifiée avec succès.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer cette chambre : elle possède un historique de réservations.'
            );
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Chambre supprimée avec succès.');
    }
}
