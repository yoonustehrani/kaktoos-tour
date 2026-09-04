<?php

namespace App\Filament\Resources\Tours\RelationManagers;

use App\Filament\Resources\Tours\Resources\Packages\PackageResource;
use App\Models\Package;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class PackagesRelationManager extends RelationManager
{
    protected static string $relationship = 'packages';

    protected static ?string $relatedResource = PackageResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordUrl(fn(Package $record) => PackageResource::getUrl('edit', [
                'tour' => $this->getOwnerRecord()->getKey(),
                'record' => $record->getKey()
            ]))
            ->recordActions([
                EditAction::make()
            ]);
    }
}
