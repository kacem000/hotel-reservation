<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Dar El Medina' => [
                ['name' => 'Single', 'capacity' => 1, 'price' => 120],
                ['name' => 'Double', 'capacity' => 2, 'price' => 180],
                ['name' => 'Suite', 'capacity' => 4, 'price' => 300],
            ],

            'Blue Pearl Resort' => [
                ['name' => 'Single', 'capacity' => 1, 'price' => 200],
                ['name' => 'Double', 'capacity' => 2, 'price' => 280],
                ['name' => 'Suite', 'capacity' => 4, 'price' => 500],
            ],

            'Sunset Palace' => [
                ['name' => 'Single', 'capacity' => 1, 'price' => 150],
                ['name' => 'Double', 'capacity' => 2, 'price' => 220],
                ['name' => 'Suite', 'capacity' => 4, 'price' => 400],
            ],

            'Sahara Comfort' => [
                ['name' => 'Single', 'capacity' => 1, 'price' => 90],
                ['name' => 'Double', 'capacity' => 2, 'price' => 140],
                ['name' => 'Suite', 'capacity' => 4, 'price' => 250],
            ],
        ];

        foreach ($types as $hotelName => $roomTypes) {
            $hotel = Hotel::where('name', $hotelName)->firstOrFail();

            foreach ($roomTypes as $type) {
                RoomType::updateOrCreate(
                    [
                        'hotel_id' => $hotel->id,
                        'name' => $type['name'],
                    ],
                    [
                        'description' => $type['name'] . ' room',
                        'capacity' => $type['capacity'],
                        'price_per_night' => $type['price'],
                    ]
                );
            }
        }
    }
}
