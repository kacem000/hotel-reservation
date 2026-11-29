<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $hotels = [
            [
                'name' => 'Dar El Medina',
                'city' => 'Tunis',
                'address' => 'Medina, Tunis',
                'description' => 'A charming hotel in the heart of Tunis Medina.',
                'stars' => 4,
                'image' => null,
            ],
            [
                'name' => 'Blue Pearl Resort',
                'city' => 'Sousse',
                'address' => 'Boulevard du 14 Janvier, Sousse',
                'description' => 'A relaxing resort close to the beach.',
                'stars' => 5,
                'image' => null,
            ],
            [
                'name' => 'Sunset Palace',
                'city' => 'Hammamet',
                'address' => 'Zone touristique, Hammamet',
                'description' => 'A comfortable hotel for family holidays.',
                'stars' => 4,
                'image' => null,
            ],
            [
                'name' => 'Sahara Comfort',
                'city' => 'Tozeur',
                'address' => 'Centre-ville, Tozeur',
                'description' => 'A peaceful hotel to discover southern Tunisia.',
                'stars' => 3,
                'image' => null,
            ],
        ];

        foreach ($hotels as $hotel) {
            Hotel::updateOrCreate(
                ['name' => $hotel['name']],
                $hotel
            );
        }
    }
}
