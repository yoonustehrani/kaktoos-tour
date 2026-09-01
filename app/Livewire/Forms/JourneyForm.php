<?php

namespace App\Livewire\Forms;

use App\Enums\TransportationType;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\City;
use App\Models\Location;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class JourneyForm extends Form
{
    public ?TransportationType $transportation_type = null;
    public ?Location $origin_location = null;
    public ?Location $destination_location = null;
    public ?array $departure = null;
    public ?string $duration = null;
    public ?string $transition_time = null;
    public ?array $arrival = null;
    public ?string $transportation_firm_type = null;
    public ?array $transportation_firm_data = null;
    public ?string $item_number = null;
    public ?int $baggage = null;

    public function getRules()
    {
        return [
            // 'order' => 'required|int|min:0',
            'transportation_type' => ['required', Rule::enum(\App\Enums\TransportationType::class)],
            'origin_location' => ['required'],
            'destination_location' => ['required'],
            'departure.type' => ['required', Rule::in([Airport::class, City::class])],
            'departure.data' => ['required', 'array'],
            'departure.date' => ['required', 'date'],
            'departure.time' => ['required', 'time'],
            'duration' => ['required', 'time'],
            'transition_time' => ['required', 'time'],
            'arrival.type' => ['required', Rule::in([Airport::class, City::class])],
            'arrival.date' => ['required', 'date'],
            'arrival.time' => ['required', 'time'],
            'arrival.data' => ['required', 'array'],
            'transportation_firm_type' => ['required', Rule::in([Airline::class])],
            'transportation_firm_data' => ['required', 'array'],
            'item_number' => 'required|string',
            'baggage' => 'nullable|int'
        ];
    }

    public function getRawInitialData(): Collection
    {
        return collect([
            'transportation_type' => null,
            'origin_location' => null,
            'destination_location' => null,
            'departure' => [
                'type' => null,
                'data' => null,
                'date' => null,
                'time' => null
            ],
            'duration' => null,
            'transition_time' => null,
            'arrival' => [
                'type' => null,
                'data' => null,
                'date' => null,
                'time' => null
            ],
            'transportation_firm_type' => null,
            'transportation_firm_data' => null,
            'item_number' => null,
            'baggage' => null
        ]);
    }

    public function setData(Collection $data)
    {
        $keys = array_keys($data->toArray());
        foreach ($keys as $key) {
            if ($this->hasProperty($key)) {
                $this->{$key} = $data->{$key};
            }
        }
        // foreach ($this->meta_keys as $key) {
        //     if ($this->hasProperty($key)) {
        //         $this->{$key} = $data->meta->{$key} ?? '';
        //     }
        // }
    }
}
