<?php

namespace App\Filament\Resources\Tours\Resources\Packages;

use App\Filament\Resources\Tours\Resources\Packages\Pages\CreatePackage;
use App\Filament\Resources\Tours\Resources\Packages\Pages\EditPackage;
use App\Filament\Resources\Tours\Resources\Packages\Pages\ViewPackage;
use App\Filament\Resources\Tours\Resources\Packages\RelationManagers\HotelsRelationManager;
use App\Filament\Resources\Tours\Resources\Packages\Schemas\PackageForm;
use App\Filament\Resources\Tours\Resources\Packages\Schemas\PackageInfolist;
use App\Filament\Resources\Tours\Resources\Packages\Tables\PackagesTable;
use App\Filament\Resources\Tours\TourResource;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Package;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class PackageResource extends Resource
{
    use ResourceCommonMethods;

    protected static ?string $model = Package::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = TourResource::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PackageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PackageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // HotelsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'create' => CreatePackage::route('/create'),
            'view' => ViewPackage::route('/{record}'),
            'edit' => EditPackage::route('/{record}/edit'),
        ];
    }
}
