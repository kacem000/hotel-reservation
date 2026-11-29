<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    // Display all hotels
    public function index()
    {
        $hotels = Hotel::withCount('roomTypes')
            ->latest()
            ->paginate(10);

        return view('admin.hotels.index', compact('hotels'));
    }

    // Show the creation form
    public function create()
    {
        return view('admin.hotels.create');
    }

    // Save a new hotel
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stars' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('hotels', 'public');
        }

        Hotel::create($validated);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel ajouté avec succès.');
    }

    // Show the editing form
    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    // Update an existing hotel
    public function update(Request $request, Hotel $hotel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stars' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($hotel->image) {
                Storage::disk('public')->delete($hotel->image);
            }

            $validated['image'] = $request->file('image')
                ->store('hotels', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel modifié avec succès.');
    }

    // Delete a hotel safely
    public function destroy(Hotel $hotel)
    {
        $roomTypes = $hotel->roomTypes()->with('rooms.reservations')->get();

        // Prevent deletion if one of the hotel's rooms has reservations
        foreach ($roomTypes as $type) {
            foreach ($type->rooms as $room) {
                if ($room->reservations()->exists()) {
                    return back()->with(
                        'error',
                        'Impossible de supprimer cet hôtel : il possède des réservations.'
                    );
                }
            }
        }

        // Delete rooms, then room types, then the hotel
        foreach ($roomTypes as $type) {
            $type->rooms()->delete();
        }

        $hotel->roomTypes()->delete();

        if ($hotel->image) {
            Storage::disk('public')->delete($hotel->image);
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel supprimé avec succès.');
    }
}
