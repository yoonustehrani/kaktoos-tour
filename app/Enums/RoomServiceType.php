<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum RoomServiceType: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('فقط صبحانه')]
    case BED_AND_BREAKFAST = 'BNB';

    #[TitleFa('صبحانه و یک وعده دیگر')]
    case HALF_BOARD = 'HFB';

    #[TitleFa('هر سه وعده')]
    case FULL_BOARD = 'FBD';

    #[TitleFa('آل اینکلوسیو')]
    case ALL_INCLUSIVE = 'ALL';

    #[TitleFa('یوآل')]
    case ULTRA_ALL_INCLUSIVE = 'UAL';
}
