<?php

namespace App\Filament\Resources\Classifications\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\Classifications\ClassificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClassifications extends ListRecords
{
    protected static string $resource = ClassificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
