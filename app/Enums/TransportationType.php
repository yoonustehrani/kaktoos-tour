<?php

namespace App\Enums;

use App\Attributes\EnumIcon;
use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TransportationType: string implements HasLabel, HasIcon
{
    use EnumHelpers;

    #[TitleFa('پرواز')]
    #[EnumIcon('fas-plane')]
    case AIRPLANE = 'A';

    #[TitleFa('کشتی')]
    #[EnumIcon('fas-ship')]
    case SHIP = 'S';

    #[TitleFa('اتوبوس')]
    #[EnumIcon('fas-bus')]
    case BUS = 'B';

    #[TitleFa('قطار')]
    #[EnumIcon('fas-train')]
    case TRAIN = 'T';
}
