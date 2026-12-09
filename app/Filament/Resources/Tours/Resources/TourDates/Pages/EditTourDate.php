<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Pages;

use App\Filament\Resources\Tours\Resources\TourDates\Pages\Traits\MountTourDateForms;
use App\Filament\Resources\Tours\Resources\TourDates\Schemas\TourDateForm;
use App\Filament\Resources\Tours\Resources\TourDates\TourDateResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Override;

class EditTourDate extends EditRecord
{
    protected static string $resource = TourDateResource::class;

    #[Override]
    public function form(Schema $schema): Schema
    {
        return TourDateForm::configure($schema, $this->getParentRecord());
    }

    #[Override]
    public function mount(int|string $record): void
    {
        parent::mount($record);
        if (!isset($this->data['meta']['journeys']) || empty($this->data['meta']['journeys'])) {
            $tour = $this->getParentRecord();
            $tour->load('origin', 'destinations');
            $defaultJourney = [];
            $destinations = $tour->destinations;
            for ($i=0; $i < $destinations->count() + 1; $i++) { 
                $prev = $destinations[$i - 1] ?? $tour->origin;
                $next = $destinations[$i] ?? $tour->origin;
                $defaultJourney[] = [
                    'origin_location' => $prev->city_id,
                    'destination_location' => $next->city_id,
                    'transportation_type' => null,
                    'transportation_firm' => null,
                    'departure' => null,
                    'departure_time' => null,
                    'duration' => null,
                    'arrival' => null,
                    'baggage' => null,
                    'order' => $i + 1
                ];
            }
            $data = $this->data;
            $data['meta.journeys'] = $defaultJourney;
            $this->data = Arr::undot($data);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pricing')
                ->icon(Heroicon::CurrencyDollar)
                ->label('قیمت‌گذاری')
                ->url(TourDateResource::getUrl('pricing', ['tour' => $this->parentRecord->getKey(), 'record' => $this->record->getKey()])),
            DeleteAction::make(),
        ];
    }
}
