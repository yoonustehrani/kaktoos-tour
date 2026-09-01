<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum HotelGrade: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('نامشخص')]
    case UNKNOWN = 'XX';

    #[TitleFa('1 ستاره')]
    case ONE_STAR = '1S';

    #[TitleFa('2 ستاره')]
    case TWO_STAR = '2S';

    #[TitleFa('3 ستاره')]
    case THREE_STAR = '3S';

    #[TitleFa('4 ستاره')]
    case FOUR_STAR = '4S';

    #[TitleFa('5 ستاره')]
    case FIVE_STAR = '5S';

    #[TitleFa('متل')]
    case MOTEL = 'MO';

    #[TitleFa('هتل آپارتمان')]
    case HOTEL_APARTMENT = 'HA';

    #[TitleFa('اقامتگاه سنتی')]
    case TRADITIONAL_GUESTHOUSE = 'TG';

    #[TitleFa('اقامتگاه بومگردی')]
    case ECO_LODGE = 'EL';

    #[TitleFa('کشتی کروز')]
    case CRUISE = 'CR';
}
