<?php

namespace Database\Seeders;

use App\Models\TravelAgency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TravelAgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TravelAgency::factory(count: 15)->create();
    }
}
