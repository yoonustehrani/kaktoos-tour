<?php

namespace App\Filament\Traits;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Override;

trait ResourceCommonMethods
{
    public static function getModelLabel(): string
    {
        return __("filament/resources.". parent::getModelLabel() .".label");
    }

    public static function getPluralModelLabel(): string
    {
        return __("filament/resources.". parent::getModelLabel() .".plural_label");
    }

    #[Override]
    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        $title = $record->{static::$recordTitleAttribute} ?: 'شناسه ' . $record->getKey();
        return self::getModelLabel() . ' ' . str($title)->replaceStart(self::getModelLabel(), '');
    }

    public static function getNavigationGroup(): ?string
    {
        if (! isset(self::$navigationGroup)) {
            return null;
        }
        return __(self::$navigationGroup);
    }
}