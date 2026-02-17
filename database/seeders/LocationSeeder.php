<?php

namespace Database\Seeders;

use App\Enums\LocationType;
use App\Models\Location;
use App\Utils\CSVReader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use ParseCsv\Csv;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = new CSVReader(database_path('seeders/data/locations.csv'), ['str', 'str', 'q', 'q', 's'])
            ->read()
            ->getData();
        
        $locations = collect($locations)
            ->map(function ($item) {
                $item['city_id'] = get_city_id($item['city_name']);
                return collect($item)->except(['city_name']);
            })
            ->filter(fn($x) => ! is_null($x['city_id']))->values()->toArray();
        DB::transaction(function() use($locations) {
            Location::insert($locations);
        });
    }
}
