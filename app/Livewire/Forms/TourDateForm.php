<?php

namespace App\Livewire\Forms;

use App\Enums\TourDateStatus;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TourDateForm extends Form
{
    #[Validate('required|after:today')]
    public ?Carbon $start_date = null;

    #[Validate('required|after:start_date')]
    public ?Carbon $end_date = null;

    #[Validate('nullable|int|min:0')]
    public ?int $capacity = null;

    #[Validate('required')]
    public TourDateStatus $status = TourDateStatus::ACTIVE;

    public function removeDateCapacity()
    {
        $this->capacity = null;
    }
}
