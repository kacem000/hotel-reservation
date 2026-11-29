<?php

namespace Database\Seeders;

use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = RoomType::all();

        foreach ($roomTypes as $type) {
            for ($i = 1; $i <= 5; $i++) {
                Room::updateOrCreate(
                    [
                        'room_type_id' => $type->id,
                        'room_number' => (string) ($type->id * 100 + $i),
                    ],
                    [
                        'floor' => 1,
                        'status' => 'active',
                    ]
                );
            }
        }
    }
}
