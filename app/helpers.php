<?php

use App\Enums\Currencies;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\City;
use App\Models\Hotel;
use App\Models\Location;
use Filament\Support\Contracts\HasIcon;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

// use Morilog\Jalali\Jalalian;

define('SPACE', ' ');
define('COUNTRY_CODE_REGEX', '/^[A-Z]{2}$/');

if (! function_exists('slugify')) {
    function slugify(string $string): string {
        return str_replace(SPACE, '-', $string);
    }
}

if (! function_exists('random_price')) {
    function random_price(Currencies $currency = Currencies::IRT)
    {
        return match ($currency) {
            Currencies::IRT => fake()->numberBetween(10, 2000) * 100_000,
            Currencies::IRR => fake()->numberBetween(10, 2000) * 1_000_000,
            Currencies::USD, Currencies::EUR => fake()->numberBetween(1, 50) * 100,
        };
    }
}

if (! function_exists('convert_to_toman')) {
    function convert_to_toman(int $amount, Currencies $currency = Currencies::USD)
    {
        $exchange_rate = match ($currency) {
            Currencies::USD => 84_000,
            Currencies::EUR => 86_500,
            Currencies::IRR => 10,
        };
        return $amount * $exchange_rate;
    }
}

if (! function_exists('clone_query')) {
    function clone_query(Builder|QueryBuilder $builder): Builder|QueryBuilder
    {
        return clone $builder;
    }
}

if (! function_exists('aggregated_query')) {
    function aggregated_query(Builder|QueryBuilder $builder): QueryBuilder
    {
        $query = clone_query($builder);
        return DB::table(DB::raw("({$query->toSql()}) as aggregate_table"))
            ->mergeBindings($query->getQuery());
    }
}


if (! function_exists('convert_numbers')) {
    /**
     * Converts between English and Persian (Arabic) digits
     * 
     * @param string $string The input string containing numbers to convert
     * @param bool $toPersian If true, converts English to Persian; if false, converts Persian to English
     * @return string The converted string
     */
    function convert_numbers($string, $toPersian = true) {
        $english = array('0','1','2','3','4','5','6','7','8','9');
        $persian = array('۰','۱','۲','۳','۴','۵','۶','۷','۸','۹');
        
        if ($toPersian) {
            return str_replace($english, $persian, $string);
        } else {
            return str_replace($persian, $english, $string);
        }
    }
}

if (! function_exists('swal')) {
    function swal($message, $level = 'success') {
        session()->flash('alert', compact('message', 'level'));
    }
}

if (! function_exists('get_file_url')) {
    function get_file_url(string $path)
    {
        return asset(Storage::url($path));
    }
}

if (! function_exists('get_city_id')) {
    function get_city_id(string $name)
    {
        static $cities = [];
        if (! isset($cities[$name])) {
            $cities[$name] = City::whereName($name)->first()?->id;
        }
        return $cities[$name];
    }
}

// if (! function_exists('jalali')) {
//     function jalali(Carbon $carbon)
//     {
//         return Jalalian::fromCarbon($carbon);
//     }
// }

if (! function_exists('throwRelationshipTypeError')) {
    function throwRelationshipTypeError(string $relationName, string $recordClassName): never
    {
        throw new Exception($relationName . " on class " . $recordClassName . " must be either of type MorphOne or Morphmany");
    }
}

if (! function_exists('format_location_option')) {
    function format_location_option(City|Location $record): string {
        return new HtmlString(
            "
                <div class='flex items-center gap-2 py-1'>
                    <span class='text-xs rounded-full overflow-hidden bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'>
                        <img class='size-6' src='/images/flags/1x1/" . str($record->country_code)->lower() . ".svg' />
                    </span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name_fa}</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>-</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name}</span>
                </div>
            "
        )->toHtml();
    }
}

if (! function_exists('format_airport_option')) {
    function format_airport_option(Airport $record)
    {
        return new HtmlString(
            "
                <div class='flex items-center gap-2 py-1'>
                    <span class='text-xs rounded-full overflow-hidden bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'>
                        <img class='size-6' src='/images/flags/1x1/" . str($record->country_code)->lower() . ".svg' />
                    </span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->iata_code}:</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name_fa}</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>-</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name}</span>
                </div>
            "
        )->toHtml();
    }
}

if (! function_exists('format_airline_option')) {
    function format_airline_option(Airline $record)
    {
        $logo = $record->logo?->file
            ? "<img class='size-6' src='{$record->logo->file->thumbnail_url}' />"
            : '';
        return new HtmlString(
            "
                <div class='flex items-center gap-2 py-1'>
                    <span class='text-xs rounded-full overflow-hidden bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'>
                        {$logo}
                    </span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name_fa}</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>-</span>
                    <span class='font-semibold text-gray-900 dark:text-white'>{$record->name}</span>
                </div>
            "
        )->toHtml();
    }
}

if (! function_exists('format_hotel_option')) {
    function format_hotel_option(Hotel $record) {
        // $logo = '';
        // if ($record->logo?->file) {
        //     $logo = "<img class='h-8 w-auto' src='{$record->logo->file->thumbnail_url}'/>";
        // }
        $secondName = $record->name_fa ? $record->name_fa . ' - ' : '';
        return sprintf(<<<HTML
            <div class="flex items-center gap-3"><span>%s{$record->name}</span></div>
        HTML, $secondName);
    }
}

if (! function_exists('get_locations')) {
    function get_locations(?bool $destination = null, ?string $search = null): array {
        $query =  Location::query();
        
        if ($destination !== null) {
            if ($destination) {
                $query->notOrigin();
            } else {
                $query->origin();
            }
        }

        return $query
            ->when(
                $search,
                fn ($query) => $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('name_fa', 'ilike', "%{$search}%")
                        ->orWhereHas(
                            'country', fn ($cq) => $cq->where('name', 'ilike', "%{$search}%")->orWhere('name_fa', 'ilike', "%{$search}%")
                        );
                })
            )
            ->limit(5)
            ->get()
            ->mapWithKeys(fn (Location $location) => [
                $location->id => format_location_option($location),
            ])
            ->toArray();
    };
}

if (! function_exists('get_airlines')) {
    function get_airlines(?string $search = null)
    {
        return Airline::query()
            ->when($search, function ($q) use($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_fa', 'like', "%{$search}%");
            })
            ->with('logo')
            ->limit(5)
            ->get()
            ->mapWithKeys(fn (Airline $airline) => [
                $airline->id => format_airline_option($airline),
            ])
            ->toArray();
    }
}

if (! function_exists('get_cities')) {
    function get_cities(?string $search = null) {
        return City::query()
            ->when($search, function ($q) use($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_fa', 'like', "%{$search}%");
            })
            ->limit(5)
            ->get()
            ->mapWithKeys(fn (City $city) => [
                $city->id => format_location_option($city),
            ])
            ->toArray();
    }
}

if (! function_exists('get_airports')) {
    function get_airports(?string $search = null)
    {
        return Airport::query()
            ->when($search, function ($q) use($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_fa', 'like', "%{$search}%")
                    ->orWhere('iata_code', 'like', "%{$search}%");
            })
            ->limit(5)
            ->get()
            ->mapWithKeys(fn (Airport $airport) => [
                $airport->id => format_airport_option($airport),
            ])
            ->toArray();
    }
}

if (! function_exists('get_enum_icon_options')) {
    function get_enum_icon_options(array $enum_cases): array {
        return collect($enum_cases)->mapWithKeys(fn($item) => [$item->value => sprintf(
            '<div class="flex items-center gap-2 p-1">%s <span>%s</span></div>',
            svg($item?->getIcon(), 'w-5 h-5 text-gray-500')->toHtml(),
            $item?->getLabel()
        )])->toArray();
    }
}