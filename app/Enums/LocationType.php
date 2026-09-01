<?php

namespace App\Enums;

use App\Attributes\BadgeColor;
use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LocationType: string implements HasLabel, HasColor
{
    use EnumHelpers;

    #[BadgeColor('success')]
    #[TitleFa('فقط مبدا')]
    case ORIGIN = 'O';

    #[BadgeColor('info')]
    #[TitleFa('فقط مقصد')]
    case DESTINATION = 'D';

    #[BadgeColor('warning')]
    #[TitleFa('مبدا و مقصد')]
    case BOTH = 'B';
}
