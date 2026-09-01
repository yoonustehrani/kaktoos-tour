<?php

namespace App\Filament\Resources\Tours\Pages;

use App\Enums\TourStatus;
use App\Filament\Resources\Tours\Schemas\CreateTourForm;
use App\Filament\Resources\Tours\TourResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Override;

class CreateTour extends CreateRecord
{
    protected static string $resource = TourResource::class;

    protected string $view = 'filament.resources.tours.pages.create-tour';


    // public function get()
    // {
    //     ;
    // }

    #[Override]
    public function form(Schema $schema): Schema
    {
        return CreateTourForm::configure($schema);
    }

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = TourStatus::DRAFT;
        $data['slug'] = str_replace(' ', '-', $data['title']);
        return $data;
    }
}
