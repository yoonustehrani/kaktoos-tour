<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;

enum TourStatus: int
{
    use EnumHelpers;

    #[TitleFa('پیش نویس')]
    case DRAFT = 0;

    #[TitleFa('در انتظار تایید')]
    case AWAITING_CONFIRMATION = 1;

    #[TitleFa('رد شده')]
    case REJECTED = 2;

    #[TitleFa('تایید شده')]
    case CONFIRMED = 3;
}
