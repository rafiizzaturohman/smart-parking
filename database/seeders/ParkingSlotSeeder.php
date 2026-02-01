<?php

namespace Database\Seeders;

use App\Models\ParkingSlot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParkingSlotSeeder extends Seeder
{
    public function run(): void
    {
        ParkingSlot::firstOrCreate(
            ['id' => 1],
            ['occupied' => false]
        );
    }
}
