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
    // #[EnumIcon()]
    #[BadgeColor('success')]
    case INBOUND = 'I';

    #[TitleFa('خارجی')]
    #[BadgeColor('danger')]
    case OUTBOUND = 'O';

    #[TitleFa('زیارتی')]
    #[BadgeColor('warning')]
    case PILGRIMAGE = 'P';

    #[BadgeColor('info')]
    #[TitleFa('یکروزه')]
    case ONEDAY = '1';
}
