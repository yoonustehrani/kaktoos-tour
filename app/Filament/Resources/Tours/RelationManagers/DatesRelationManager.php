<?php

namespace App\Filament\Resources\Tours\RelationManagers;

use App\Filament\Resources\Tours\Resources\TourDates\TourDateResource;
use App\Models\TourDate;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class DatesRelationManager extends RelationManager
{
    protected static string $relationship = 'dates';

    protected static ?string $relatedResource = TourDateResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordUrl(fn(TourDate $record) => TourDateResource::getUrl('edit', [
                'tour' => $this->getOwnerRecord()->getKey(),
                'record' => $record->getKey()
            ]))
            ->recordActions([
                EditAction::make()
            ]);
    }
}
