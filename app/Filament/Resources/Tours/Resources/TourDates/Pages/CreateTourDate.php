<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Pages;

use App\Filament\Resources\Tours\Resources\TourDates\Schemas\TourDateForm;
use App\Filament\Resources\Tours\Resources\TourDates\TourDateResource;
use App\Models\Tour;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Override;

class CreateTourDate extends CreateRecord
{
    protected static string $resource = TourDateResource::class;

    #[Override]
    public function form(Schema $schema): Schema
    {
        return TourDateForm::configure($schema, $this->getParentRecord());
    }

    #[Override]
    public function mount(): void
    {
        $tour = $this->getParentRecord();
        if (!isset($this->data['meta']['journeys']) || empty($this->data['meta']['journeys'])) {
            // $tour = $this->getRecord()->tour;
            $tour->load('origin', 'destinations');
            $defaultJourney = [];
            $destinations = $tour->destinations;
            for ($i=0; $i < $destinations->count() + 1; $i++) { 
                $prev = $destinations[$i - 1] ?? $tour->origin;
                $next = $destinations[$i] ?? $tour->origin;
                $defaultJourney[] = [
                    'origin_location' => $prev->city_id,
                    'destination_location' => $next->city_id,
                    'transportation_type' => null,
                    'transportation_firm' => null,
                    'departure' => null,
                    'departure_time' => null,
                    'duration' => null,
                    'arrival' => null,
                    'baggage' => null,
                    'order' => $i + 1
                ];
            }
            $data = [
                'start_date' => null,
                'end_date' => null,
                'capacity' => null,
                'is_active' => true
            ];
            $data['meta.journeys'] = $defaultJourney;
            $this->data = Arr::undot($data);
        }
    }
}
