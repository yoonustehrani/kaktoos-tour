<?php

namespace App\Filament\Resources\Tours\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\Tours\TourResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTour extends EditRecord
{
    protected static string $resource = TourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
