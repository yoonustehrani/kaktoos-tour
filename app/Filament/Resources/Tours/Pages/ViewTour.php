<?php

namespace App\Filament\Resources\Tours\Pages;

use App\Filament\Resources\Tours\TourResource;
use App\Models\Location;
use App\Models\Tour;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Override;

class ViewTour extends ViewRecord
{
    protected static string $resource = TourResource::class;

    #[Override]
    public function infolist(Schema $schema): Schema
    {
        return $schema->columns(6)->schema([
            Grid::make(1)->columnSpan(4)
                ->schema([
                    Section::make([
                        TextEntry::make('title')
                            ->translateLabel(),
                        TextEntry::make('type')
                            ->label('نوع تور')
                            ->badge(),
                        TextEntry::make('travel_type')
                            ->label('نوع سفر'),
                        TextEntry::make('status')
                            ->label('وضعیت')
                            ->badge(),
                    ])->columns(3),
                    Section::make('مبدا و مقصد')
                        ->icon('fas-map-marker-alt')
                        ->columns(3)
                        ->schema([
                            TextEntry::make('origin')
                                ->label('مبدا')
                                ->html()
                                ->formatStateUsing(fn($state) => format_location_option($state)),
                            TextEntry::make('destinations')
                                ->label('مقصدها')
                                ->html()
                                ->formatStateUsing(fn(Tour $record) => $record->destinations
                                    ->map(fn(Location $location) => sprintf(
                                        '<div class="flex items-center gap-2">%s<span>(%s شب)</span></div>',
                                        format_location_option($location),
                                        $location->pivot->number_of_nights
                                    ))->implode('<span>،</span><br>')
                                )
                                ->columnSpan(2),
                        ])
                ]),
            Grid::make(1)->columnSpan(2)
                ->schema([
                    Section::make([
                        ImageEntry::make('cover_image.file.url')
                            ->hiddenLabel()
                            ->alignCenter()
                    ])
                ])
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
