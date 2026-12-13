<?php

use App\Http\Controllers;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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
Route::get('calendar/tours-count', function(Request $request) {
    $request->validate([
        'start_date' => 'required|date|after:yesterday',
        'end_date' => 'required|date|after:start_date'
    ]);
    return response()->json(
        TourDate::query()
            ->select('id', 'tour_id', 'start_date', DB::raw('COUNT(tour_id) as tours_count'))
            ->where('start_date', '>=', $request->start_date)
            ->where('start_date', '<=', $request->end_date)
            ->groupBy('start_date', 'tour_id')
            ->get()
            ->pluck('tours_count', 'start_date')
    );
});
Route::get('calendar/{date}/tours', function(string $date) {
    return response()->json(
        Tour::query()
            ->select('tours.id', 'tours.title', 'tours.slug')
            ->whereHas('dates', fn($q) => $q->whereDate('start_date', $date))
            ->with([
                'cover_image.file',
                'dates' => fn($q) => $q->select(
                    $q->qualifyColumn('id'), 'tour_id', 'start_date', 'end_date', 'min_adult_price_display'
                )->whereDate('start_date', $date)])
            ->get()
    );
});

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