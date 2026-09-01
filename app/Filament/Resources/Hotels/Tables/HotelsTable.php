<?php

namespace App\Filament\Resources\Hotels\Tables;

use App\Models\Hotel;
use App\Models\Location;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class HotelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn() => Hotel::query()->with(['location']))
            ->columns([
                TextColumn::make('location_id')
                    ->label('لوکیشن')
                    ->html()
                    ->formatStateUsing(fn(Hotel $record) => format_location_option($record->location)),
                TextColumn::make('grade')
                    ->label('درجه بندی')
                    ->badge(),
                TextColumn::make('name_fa')
                    ->translateLabel()
                    ->searchable(),
                TextColumn::make('name')
                    ->label('نام لاتین')
                    ->searchable()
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
