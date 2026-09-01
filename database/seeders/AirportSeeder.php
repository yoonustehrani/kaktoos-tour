<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\City;
use App\Utils\CSVReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        // Load cities once instead of querying for every airport.
        $cities = City::query()
            ->pluck('id', 'name')
            ->mapWithKeys(fn ($id, $name) => [
                mb_strtolower(trim($name)) => $id,
            ]);

        $airports = new CSVReader(
            database_path('seeders/data/airports.csv'),
            ['str', 'str', 'str', 'str', 'str', 'str', 'bool']
        )
            ->read()
            ->getData();

        $rows = [];

        foreach ($airports as $airport) {
            if (
                empty($airport['country_code']) ||
                empty($airport['iata_code']) ||
                $airport['name'] === $airport['iata_code'] ||
                $airport['city_name'] === $airport['city_name_fa']
            ) {
                continue;
            }

            $cityId = $cities[mb_strtolower(trim($airport['city_name']))] ?? null;

            if (!$cityId) {
                continue;
            }

            $rows[] = [
                'iata_code' => $airport['iata_code'],
                'name' => $airport['name'],
                'name_fa' => $airport['name_fa'],
                'country_code' => strtoupper($airport['country_code']),
                'city_id' => $cityId,
                'is_international' => $airport['is_international'],
            ];
        }

        DB::transaction(function () use ($rows) {
            foreach (array_chunk($rows, 1000) as $chunk) {
                DB::table('airports')->insert($chunk);
            }
        });
    }
}