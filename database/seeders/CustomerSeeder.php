<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Place;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Place::all() as $place) {
            for ($i = 1; $i <= 3; $i++) {
                Customer::create([
                    'name' => $place->name . ' Customer ' . $i,
                    'place_id' => $place->id,
                ]);
            }
        }
    }
}
