<?php

use App\Http\Controllers;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('files', Controllers\FileController::class);

Route::get('countries/search', Controllers\CountrySearchController::class);

Route::get('locations/destination/search', Controllers\DestinationSearchController::class);

Route::get('locations/origin/search', Controllers\OriginSearchController::class);

Route::get('locations/{name}', function(string $name) {
    $location = Location::whereNameFa($name)->firstOrFail();
    $location->load('gallery', 'country');
    return $location;
});

Route::post('tours/search', Controllers\TourSearchController::class); // ->middleware('throttle:10,1')

Route::get('tours/{slug}', Controllers\TourShowController::class);
Route::get('tours/{id}/data', Controllers\TourDataController::class);
Route::get('tours/{slug}/details', Controllers\TourDetailsController::class);
Route::get('tours/{tourId}/dates/{dateId}/journey', Controllers\TourDateJourneyController::class);

Route::get('categories', Controllers\CategoryListController::class);
Route::get('stories', Controllers\StoryListController::class);
Route::get('countries', [Controllers\CountryController::class, 'index']);
Route::get('countries/{code}', [Controllers\CountryController::class, 'show']);

Route::get('settings', function() {
    return Cache::rememberForever(
        key: Setting::getGeneralCacheKey(), 
        callback: fn() => Setting::all()->mapWithKeys(fn(Setting $setting) => [$setting->name => $setting->value])
    );
});