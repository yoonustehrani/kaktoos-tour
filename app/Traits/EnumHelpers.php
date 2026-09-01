<?php

namespace App\Traits;

use App\Attributes\BadgeColor;
use App\Attributes\EnumIcon;
use App\Attributes\TitleFa;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use ReflectionEnumUnitCase;

trait EnumHelpers
{
    public static function values()
    {
        return array_map(fn(BackedEnum $backedEnum) => $backedEnum->value, self::cases());
    }

    public static function names()
    {
        return array_map(fn(BackedEnum $backedEnum) => $backedEnum->name, self::cases());
    }

    public static function cases_array()
    {
        return array_combine(self::names(), self::values());
    }

    public function getAttribute(string $attribute): mixed
    {
        $attrs = new ReflectionEnumUnitCase($this::class, $this->name)->getAttributes($attribute);
        if (isset($attrs[0])) {
            return $attrs[0]?->getArguments()[0] ?? null;
        }
        return null;
    }

    public function getTitleFa(): string|null
    {
        return $this->getAttribute(TitleFa::class);
    }

    public function getLabel(): ?string
    {
        return $this->getTitleFa();
    }

    public function getColor(): ?string
    {
        return $this->getAttribute(BadgeColor::class);
    }

    public function getIcon(): ?string
    {
        return $this->getAttribute(EnumIcon::class) ?: 'heroicon-o-clock';
    }
}
