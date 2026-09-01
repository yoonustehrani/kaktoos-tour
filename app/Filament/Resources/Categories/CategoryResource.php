<?php

namespace App\Filament\Resources\Categories;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Website';

    protected static ?string $model = Category::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->translateLabel()->required()
                ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                        if (!is_null($old) && ($get('slug') ?? '') !== slugify($old)) {
                            return;
                        }
                    
                        $set('slug', slugify($state));
                    }),
                TextInput::make('slug')->translateLabel(),
                Select::make('classification_id')->translateLabel()
                    ->relationship('classification', 'title')
                    // ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('title')->translateLabel()->required(),
                    ])
                    ->required(),
                TextInput::make('icon_class')->translateLabel()->requiredWithout('image_src'),
                FileUpload::make('image_src')
                    ->label('Unique Image')->translateLabel()
                    ->image()->imageEditor()->openable()->moveFiles()
                    ->maxSize(750)
                    ->requiredWithout('icon_class')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->translateLabel(),
                ImageColumn::make('image_src')->label('Unique Image')->translateLabel(),
                TextColumn::make('classification.title')->translateLabel()
                // Tables\Columns\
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
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
