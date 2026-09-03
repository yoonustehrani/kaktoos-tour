<?php 

namespace App\Filament\Resources\Tours\Tables;

use App\Enums\TourType;
use App\Models\Location;
use Filament\Actions\{BulkActionGroup, DeleteBulkAction, EditAction, ViewAction};
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ToursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row')
                    ->translateLabel()
                    ->rowIndex(),
                TextColumn::make('title')->searchable()->translateLabel(),
                TextColumn::make('origin.name_fa')->translateLabel(),
                TextColumn::make('destinations')
                    ->formatStateUsing(fn($record) => $record->destinations
                        ->map('format_location_option')
                        // ->map(fn($location) => '<a href="' . LocationResource::getUrl('edit', ['record' => $location->getKey()]) .  '">' . format_location_option($location) . '</a>')
                        ->implode('<span>,</span>')
                    )
                    ->html()
                    ->label('مقصد(ها)'),
                // Tables\Columns\TextColumn::make('destinations.location.name_fa')->translateLabel(),
                TextColumn::make('type')->badge()
                    ->label('Tour type')
                    ->translateLabel(),
                TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->translateLabel(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->schema([
                        Select::make('value')
                            ->label('Tour type')
                            ->translateLabel()
                            ->options(
                                collect(TourType::cases())
                                    ->mapWithKeys(fn ($item) => [
                                        $item->value => sprintf(
                                            '<div class="flex items-center gap-2 p-1">%s <span>%s</span></div>',
                                            svg($item->getIcon(), 'w-5 h-5 text-gray-500')->toHtml(),
                                            $item->getLabel(),
                                        ),
                                    ])
                                    ->toArray()
                            )
                            ->allowHtml(),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            $data['value'] ?? null,
                            fn (Builder $query, $value) => $query->where('type', $value)
                        );
                    }),
                SelectFilter::make('destinations')
                    ->schema([
                        Select::make('id')
                            ->label('مقصد(ها)')
                            ->searchable()
                            ->preload()
                            ->allowHtml()
                            ->options(fn (): array => get_locations(destination: true))
                            ->getSearchResultsUsing(fn (string $search): array => get_locations(destination: true, search: $search))
                            ->getOptionLabelUsing(function ($value): ?string {
                                $location = Location::with('country')->find($value);

                                return $location ? format_location_option($location) : null;
                            })
                            ->multiple(),
                    ])->query(function (Builder $query, array $data) {
                        return $query->when(
                            $data['id'] ?? null,
                            fn (Builder $query, $value) => $query->whereHas('destinations', fn($q) => $q->whereIn('id', $value))
                        );
                    })->columnSpan(2),
                    // ->options(fn (): array => get_locations(destination: true))
                    // ->getSearchResultsUsing(fn (string $search): array => get_locations(destination: true, search: $search))
                    // ->getOptionLabelUsing(function ($value): ?string {
                    //     $location = Location::with('country')->find($value);

                    //     return $location ? format_location_option($location) : null;
                    // }),
            ], FiltersLayout::AboveContentCollapsible)
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}