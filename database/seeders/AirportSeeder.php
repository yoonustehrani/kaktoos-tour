<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\City;
use App\Utils\CSVReader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $airports = new CSVReader(database_path('seeders/data/airports.csv'), ['str', 'str', 'str', 'str', 'str', 'str', 'bool'])
            ->read()
            ->getData();
        $airports = collect($airports)
            ->filter(fn($x) => $x['country_code'] && $x['iata_code'])
            ->filter(fn($x) => $x['name'] !== $x['iata_code'])
            ->filter(fn($x) => $x['city_name'] !== $x['city_name_fa'])
            ->map(function($x) {
                return [
                    'iata_code' => $x['iata_code'],
                    'name' => $x['name'],
                    'name_fa' => $x['name_fa'],
                    'country_code' => strtoupper($x['country_code']),
                    'city_id' => get_city_id($x['city_name']),
                    'is_international' => $x['is_international']
                ];
            });

        DB::transaction(function() use($airports) {
            $chunks = $airports->chunk(500);
            foreach ($chunks as $chunk) {
                Airport::insert($chunk->toArray());
            }
        });
    }
}
