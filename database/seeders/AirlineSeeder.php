<?php

namespace Database\Seeders;

use App\Enums\FileType;
use App\Models\Airline;
use App\Models\Country;
use App\Models\File;
use App\Models\Image;
use App\Utils\CSVReader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
// use Symfony\Component\DomCrawler\Crawler;

class AirlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $airlines = new CSVReader(database_path('seeders/data/airlines-name-fa.csv'), ['str', 'str', 'q', 'str', 'str'])
            ->read()
            ->getData();
        // $airlines = array_map(function ($item) {
        //     if (! is_null($item['name_fa']) && ! str_starts_with('"', $item['name_fa'])) {
        //         $item['name_fa'] = '"'. $item['name_fa'] .'"';
        //     }
        //     return $item;
        // }, $airlines);
        // foreach ($airlines as $airline) {
        //     # code...
        // }
        // $i = 1;
        // foreach ($airlines as $airline) {
        //     $this->command->line("airline #{$i}: {$airline['code']}");
        //     if (! $airline['name_fa']) {
        //         $airline['name_fa'] = $this->getPersianTitle($airline['name']);
        //     }
        //     $this->command->line("done.");
        //     $i++;
        // }
        // for ($i=0; $i < count($airlines); $i++) { 
        //     $airline = &$airlines[$i];
        //     $this->command->line("airline #{$i}: {$airline['code']}");
        //     if (! $airline['name_fa']) {
        //         $persian_name = $this->getPersianTitle($airline['name']);
        //         $airline['name_fa'] = $persian_name ? '"' . $persian_name . '"' : null;
        //     }
        //     $this->command->line("done.");
        // }

        // file_put_contents(
        //     database_path('seeders/data/airlines3.csv'),
        //     "code,name,name_fa,icao,logo,country_code\n" .
        //     implode("\n", array_map(fn($x) => implode(',', $x), $airlines))
        // );
        // var_dump(
        //     collect($airlines)->map(fn($item) => $item->except('logo'))
        // );
        DB::transaction(function() use($airlines) {
            Airline::insert(
                collect($airlines)
                    ->map(fn($item) => collect($item)->except(['logo'])->all())
                    ->toArray()
            );
            collect($airlines)
                ->filter(fn($a) => !is_null($a['logo']))
                ->each(function ($a) {
                    $airline = Airline::select('id')
                        ->where('iata_code', $a['iata_code'])
                        ->where('icao_code', $a['icao_code'])
                        ->where('name', $a['name'])
                        ->where('country_code', $a['country_code'])
                        ->firstOrFail();
                    $filename = array_last(explode('/', $a['logo']));
                    if ($filename) {
                        $file = File::firstOrCreate([
                            'type' => FileType::Image,
                            'filename' => $filename,
                            'original_name' => $filename,
                            'thumbnail' => $filename,
                            'directory' => 'storage/images/airlines',
                            'ext' => 'png',
                        ], []);
                        $airline->logo()->updateOrCreate(
                            ['file_id' => $file->getKey(), 'collection' => 'logo'],
                            [
                                'title'      => $airline->label,
                                'alt'        => 'لوگو ایرلاین ' . $airline->label,
                                'order'      => 1
                            ]
                        );
                    }
                });
        });
    }

    // public function getPersianTitle(string $name): ?string
    // {
    //     $url = "https://en.wikipedia.org/wiki/";
    //     $url .= str_replace(' ', '_', $name);
    //     $response = Http::withHeader('User-Agent', 'MyCustomUserAgent/1.0')->get($url);
    //     if ($response->notFound()) {
    //         return null;
    //     }
    //     $contents = $response->body();
    //     $crawler = new Crawler(node: $contents);
    //     $element = $crawler->filter('a[hreflang="fa"]');
    //     if (! $element->getNode(0)) {
    //         return null;
    //     }
    //     return trim(str_replace('– Persian', '', $element->first()->attr('title')));
    // }
}
