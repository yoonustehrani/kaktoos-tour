<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum Currency: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('تومان')]
    case IRT = 'IRT';

    #[TitleFa('دلار')]
    case USD = 'USD';

    #[TitleFa('یورو')]
    case EUR = 'EUR';

    #[TitleFa('درهم')]
    case AED = 'AED';

    #[TitleFa('لیر')]
    case TRY = 'TRY';
}
