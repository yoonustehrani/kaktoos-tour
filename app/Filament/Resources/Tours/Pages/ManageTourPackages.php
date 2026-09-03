<?php

namespace App\Filament\Resources\Tours\Pages;

use App\Filament\Resources\Packages\PackageResource;
use App\Filament\Resources\Tours\TourResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class ManageTourPackages extends ManageRelatedRecords
{
    protected static string $resource = TourResource::class;

    protected static string $relationship = 'packages';

    protected static ?string $relatedResource = PackageResource::class;

    #[Override]
    public function getTitle(): string|Htmlable
    {
        return 'پکیج های ' . $this->getOwnerRecord()->title;
    }

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
