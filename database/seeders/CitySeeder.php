<?php

namespace Database\Seeders;

use App\Models\City;
use App\Utils\CSVReader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = new CSVReader(database_path('seeders/data/cities.csv'), ['str', 'q', 'q'])
            ->read()
            ->getData();

        DB::transaction(function() use($cities) {
            City::insert($cities);
        });
    }
}
