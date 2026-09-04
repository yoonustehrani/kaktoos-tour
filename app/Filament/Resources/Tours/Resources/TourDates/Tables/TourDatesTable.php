<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TourDatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('start_date')
                    ->translateLabel()
                    ->jalaliDate()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->translateLabel()
                    ->jalaliDate()
                    ->sortable(),
                TextColumn::make('capacity')
                    ->translateLabel()
                    ->numeric()
                    ->sortable()
                    ->placeholder('∞'),
                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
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
