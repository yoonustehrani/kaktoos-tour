<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum TourPaymentType: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('عادی')]
    case FULL = 'F';

    #[TitleFa('اقساطی')]
    case INSTALLMENT = 'I';
}
