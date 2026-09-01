<?php

namespace App\Livewire;

use App\Livewire\Forms\JourneyForm;
use App\Models\Tour;
use App\Models\TourDate;
use Illuminate\Support\Collection;
use Livewire\Component;

class EditTourDate extends Component
{
    public TourDate $date;

    public Tour $tour;

    public JourneyForm $journey_form;

    public Collection $journeys;

    public function mount(TourDate $date)
    {
        $this->tour = Tour::with('origin', 'destinations')->findOrFail($date->tour_id);
        $this->date = $date;
        $this->journeys = collect();
        for ($i=0; $i < count($this->tour->destinations) + 1; $i++) { 
            $destination = isset($this->tour->destinations[$i]) ? $this->tour->destinations[$i]->except('pivot') : $this->tour->origin;
            $data = $this->journey_form->getRawInitialData();
            $origin = $i == 0 ? $this->tour->origin : $this->tour->destinations[$i - 1]->except('pivot');
            
            $data->put('origin_location', $origin);
            $data->put('destination_location', $destination);
            $this->journeys->push($data);
        }
        // dd($this->journeys->toArray());
    }

    public function render()
    {
        return view('livewire.edit-tour-date')->title('ویرایش تاریخ تور');
    }
}
