<?php

namespace App\Filament\Resources\Tours\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\Tours\TourResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTours extends ListRecords
{
    protected static string $resource = TourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
