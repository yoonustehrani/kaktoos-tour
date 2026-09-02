<?php

namespace App\Enums;

use App\Attributes\BadgeColor;
use App\Attributes\EnumIcon;
use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum TourType: string implements HasLabel, HasColor, HasIcon
{
    use EnumHelpers;

    #[TitleFa('داخلی')]
    #[EnumIcon('fas-map-marker-alt')]
    #[BadgeColor('sky')]
    case INBOUND = 'I';

    #[TitleFa('خارجی')]
    #[BadgeColor('danger')]
    #[EnumIcon('fas-passport')]
    case OUTBOUND = 'O';

    #[TitleFa('زیارتی')]
    #[BadgeColor('warning')]
    #[EnumIcon('fas-mosque')]
    case PILGRIMAGE = 'P';

    #[BadgeColor('gray')]
    #[TitleFa('یکروزه')]
    #[EnumIcon('fas-calendar-day')]
    case ONEDAY = '1';
}
