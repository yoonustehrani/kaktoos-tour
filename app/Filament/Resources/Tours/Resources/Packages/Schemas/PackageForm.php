<?php

namespace App\Filament\Resources\Tours\Resources\Packages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->default(null),
                TextInput::make('order')
                    ->required()
                    ->numeric(),
            ]);
    }
}
