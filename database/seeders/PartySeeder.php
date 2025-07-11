<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Party;

class PartySeeder extends Seeder
{
    public function run(): void
    {
        Party::create(['name' => 'Party 1']);
        Party::create(['name' => 'Party 2']);
    }
}
