<?php

namespace App\Filament\Resources\Stories;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Stories\Pages\ListStories;
use App\Filament\Resources\Stories\Pages\CreateStory;
use App\Filament\Resources\Stories\Pages\EditStory;
use App\Filament\Resources\StoryResource\Pages;
use App\Filament\Resources\StoryResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Story;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StoryResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Website';

    protected static ?string $model = Story::class;

    protected static string | \BackedEnum | null $navigationIcon = 'fab-instagram';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->translateLabel()->required(),
                Select::make('tour_id')->translateLabel()
                    ->relationship('tour', 'title', function($query) {
                        $query->active();
                    })
                    ->searchable()
                    ->preload()
                    ->nullable(),
                FileUpload::make('cover_image_src')
                    ->label('کاور هایلایت')
                    ->image()->imageEditor()->openable()->moveFiles()
                    ->maxSize(100)
                    ->required(),
                FileUpload::make('image_src')
                    ->label('تصویر استوری')
                    ->image()->imageEditor()->openable()->moveFiles()
                    ->maxSize(750)
                    ->required(),
                DateTimePicker::make('expires_at')
                    ->translateLabel()
                    ->required()
                    ->jalali()
                    ->default(now()->addDay()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row')
                    ->translateLabel()
                    ->rowIndex(),
                TextColumn::make('title')
                    ->translateLabel(),
                ImageColumn::make('cover_image_src')
                    ->label('')
                    ->url(fn($state) => filled($state) ? asset('storage/' . $state) : null, shouldOpenInNewTab: true),
                TextColumn::make('created_at')
                    ->translateLabel()
                    ->jalaliDate(),
                TextColumn::make('expires_at')
                    ->translateLabel()
                    ->jalaliDateTime(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStories::route('/'),
            'create' => CreateStory::route('/create'),
            'edit' => EditStory::route('/{record}/edit'),
        ];
    }
}
