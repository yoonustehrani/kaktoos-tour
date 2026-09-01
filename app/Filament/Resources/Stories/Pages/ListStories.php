<?php

namespace App\Filament\Resources\Stories\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\Stories\StoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStories extends ListRecords
{
    protected static string $resource = StoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
