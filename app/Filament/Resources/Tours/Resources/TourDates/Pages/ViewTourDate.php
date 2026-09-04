<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Pages;

use App\Filament\Resources\Tours\Resources\TourDates\TourDateResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTourDate extends ViewRecord
{
    protected static string $resource = TourDateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
