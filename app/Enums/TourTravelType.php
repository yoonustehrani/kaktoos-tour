<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum TourTravelType: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('هوایی')]
    case FLIGHT = 'F';

    #[TitleFa('ریلی')]
    case RAIL = 'R';

    #[TitleFa('اتوبوسی')]
    case BUS = 'B';
}
