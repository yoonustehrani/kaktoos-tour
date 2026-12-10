<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourDataController extends Controller
{
    public function __invoke(string $id)
    {
        $tour = Tour::query();
        $tour->where('tours.id', $id)
            ->active()
            ->select('tours.*')
            ->with('airlines');
            // function($q) {
            //     $q->where($q->qualifyColumn('start_date'), '>', now()->format('Y-m-d'));
            // }
        $tour->joinRelationship('active_dates');
            $tour->addSelect(DB::raw("MIN(tour_dates.start_date) as earliest_start_date"));
            $tour->addSelect(DB::raw("MIN(tour_dates.min_adult_price) as min_adult_price"));
            $tour->addSelect('tour_dates.min_adult_price_display');
            $tour->groupBy('tours.id');

        return $tour->firstOrFail();
    }
}
