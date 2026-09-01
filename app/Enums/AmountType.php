<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;

enum AmountType: string
{
    use EnumHelpers;

    #[TitleFa('درصد')]
    case PERCENTAGE = '%';

    #[TitleFa('مبلغ')]
    case AMOUNT = '$';
}
