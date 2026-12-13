<?php

namespace App\Http\Controllers;

use App\Http\Resources\TourResource;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $slug)
    {
        $tour = Tour::whereSlug($slug);

        $tour->with(['origin', 'destinations', 'gallery', 'packages.hotels.cover_image', 'active_dates.pricings']);

        return response()->json(
            $tour->firstOrFail()
            // new TourResource($tour->firstOrFail())
        );
    }
}
