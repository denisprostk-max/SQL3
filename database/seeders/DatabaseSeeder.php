<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Manufacturer;
use App\Models\Person;
use App\Models\TechnicalState;
use Illuminate\Database\Seeder;
use App\Models\Building;
use App\Models\Room;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Manufacturer::insert([
            ['name' => 'HP', 'website' => 'https://hp.com', 'notes' => null],
            ['name' => 'Canon', 'website' => 'https://canon.com', 'notes' => null],
            ['name' => 'Samsung', 'website' => 'https://samsung.com', 'notes' => null],
        ]);

        Location::insert([
            ['building' => 'Главный корпус', 'room' => '2 этаж', 'cabinet' => '209', 'description' => 'Hard'],
            ['building' => 'Главный корпус', 'room' => '2 этаж', 'cabinet' => '216', 'description' => 'Soft'],
        ]);


        TechnicalState::insert([
            ['name' => 'Исправно', 'description' => null],
            ['name' => 'Требует ремонта', 'description' => null],
            ['name' => 'На обслуживании', 'description' => null],
        ]);
    }
}
