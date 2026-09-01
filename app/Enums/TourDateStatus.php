<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;

enum TourDateStatus: int
{
    use EnumHelpers;
    
    #[TitleFa('غیرفعال')]
    case INACTIVE = 0;

    #[TitleFa('فعال')]
    case ACTIVE = 1;
}
