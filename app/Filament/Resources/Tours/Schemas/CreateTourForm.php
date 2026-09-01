<?php

namespace App\Filament\Resources\Tours\Schemas;

use App\Enums\TourPaymentType;
use App\Enums\TourStatus;
use App\Enums\TourType;
use App\Filament\Forms\Components\PhotoPicker;
use App\Models\Tour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class CreateTourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // self::StepOne(),
                    self::StepTwo()
                ])
                // TextInput::make('slug')
                //     ->required(),
                // TextInput::make('origin_id')
                //     ->required()
                //     ->numeric(),
                // Select::make('status')
                //     ->options(TourStatus::class)
                //     ->required(),
                // TextInput::make('airline_id')
                //     ->required()
                //     ->numeric(),
                // TextInput::make('meta')
                //     ->required()
                //     ->default('null'),
                // FileUpload::make('image_id')
                //     ->image()
                //     ->required(),
            ]);
    }

    protected static function StepOne(): Step
    {
        return Step::make('تور جدید')
            ->schema([
                Select::make('type')
                    ->label('نوع تور')
                    ->options(TourType::class)
                    ->required()
                    ->afterStateUpdated(function(?TourType $state, Set $set) {
                        if ($state === TourType::ONEDAY) {
                            $set('number_of_nights', 0);
                        }
                    })
                    ->reactive(),
                TextInput::make('title')
                    ->label('عنوان تور')
                    ->required(),
                TextInput::make('number_of_nights')
                    ->label('شب های اقامت')
                    ->numeric()
                    ->disabled(fn(Get $get) => $get('type') === TourType::ONEDAY)
                    ->default(0)
                    ->minValue(0)
                    ->required(),
            ]);
    }

    protected static function StepTwo(): Step
    {
        return Step::make('تصویر تور')
            ->schema([
                PhotoPicker::make('cover_image')
                    ->collection('cover_image')
                // Select::make('payment_type')
                //     ->label('روش پرداختی')
                //     ->options(TourPaymentType::class)
                //     ->required(),
            ]);
    }
}
