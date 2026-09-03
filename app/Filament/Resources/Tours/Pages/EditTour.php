<?php

namespace App\Filament\Resources\Tours\Pages;

use App\Filament\Resources\Tours\Schemas\EditTourForm;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\Tours\TourResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Override;

class EditTour extends EditRecord
{
    protected static string $resource = TourResource::class;

    #[Override]
    public function form(Schema $schema): Schema
    {
        return EditTourForm::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view-packages')
                ->button()
                ->label('پکیج ها')
                ->url(fn() => TourResource::getUrl('packages', ['record' => $this->getRecord()->getKey()])),
            DeleteAction::make(),
        ];
    }
}
