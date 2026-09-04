<?php

namespace App\Enums;

use App\Attributes\EnumIcon;
use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TourTravelType: string implements HasLabel, HasIcon
{
    use EnumHelpers;

    #[TitleFa('هوایی')]
    #[EnumIcon('fas-plane')]
    case FLIGHT = 'F';

    #[TitleFa('ریلی')]
    #[EnumIcon('fas-train')]
    case RAIL = 'R';

    #[TitleFa('اتوبوسی')]
    #[EnumIcon('fas-bus')]
    case BUS = 'B';
}
