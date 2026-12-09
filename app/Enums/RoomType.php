<?php

namespace App\Enums;

use App\Attributes\TitleFa;
use App\Traits\EnumHelpers;
use Filament\Support\Contracts\HasLabel;

enum RoomType: string implements HasLabel
{
    use EnumHelpers;

    #[TitleFa('یک تخته')]
    case Single = '1B';

    #[TitleFa('دو تخته')]
    case Double = '2B';

    #[TitleFa('کودک با تخت')]
    case ChildWithBed    = 'KB';

    #[TitleFa('کودک بدون تخت')]
    case ChildWithoutBed = 'K0';

    #[TitleFa('نوزاد')]
    case Infant = 'IN';

    #[TitleFa('پنت هاوس')]
    case Penthouse = 'PH';

    #[TitleFa('پرزیدنت')]
    case President = 'PR';

    #[TitleFa('سه تخته')]
    case Triple = '3B';

    #[TitleFa('چهارتخته')]
    case Quadruple  = '4B';
}
