<?php

namespace App\Enums;

use App\Attributes\BadgeColor;
use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TourType: string implements HasLabel, HasColor
{
    use EnumHelpers;

    #[TitleFa('داخلی')]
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
