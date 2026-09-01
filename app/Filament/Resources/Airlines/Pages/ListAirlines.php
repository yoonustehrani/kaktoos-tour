<?php

namespace App\Filament\Resources\Airlines\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\Airlines\AirlineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAirlines extends ListRecords
{
    protected static string $resource = AirlineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
