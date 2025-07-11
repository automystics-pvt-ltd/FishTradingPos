<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $places = ['Main Market', 'Harbour Road', 'Fish Dock', 'Port Area', 'East Bay'];

        foreach ($places as $name) {
            Place::create(['name' => $name]);
        }
    }
}
