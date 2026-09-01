<?php

namespace App\Livewire\Forms;

use App\Enums\TourPaymentType;
use App\Enums\TourStatus;
use App\Enums\TourType;
use App\Models\Image;
use App\Models\Tour;
use App\Models\TourDestination;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Session;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;
use Livewire\WithFileUploads;
use ReflectionObject;

class TourForm extends Form
{
    public ?Tour $tour;
    protected array $meta_keys = ['description', 'return_policy', 'required_documents', 'services', 'installment_policy'];
    /**
     * Step 1
     */
    #[Session]
    public string $title = '';

    #[Session]
    public int $number_of_nights = 0;

    #[Session]
    public ?string $airline_id;

    #[Session]
    public string $image_src = '';
    // public string $image_alt = '';

    /**
     * Step 2
     */
    #[Session]
    public ?TourType $type;

    #[Session]
    public ?TourPaymentType $payment_type;

    #[Session]
    public ?int $origin_id = null;

    #[Session]
    public string $description = '';

    #[Session]
    public string $return_policy = '';

    #[Session]
    public string $required_documents = '';

    #[Session]
    public string $services = '';

    #[Session]
    public string $installment_policy = '';


    /**
     * Step 3
     */
    #[Session]
    public ?string $slug = '';

    // #[Session]
    // public ?Carbon $published_at = null;

    /**
     * @return array Array of Validation rules for each step
     */
    public static function validation_rules(array $data = [])
    {
        return [
            1 => [
                'title' => 'required|string|min:3|max:120',
                'number_of_nights' => 'required|int|min:0|max:20',
                'airline_id' => 'required|string|min:2|max:3|exists:airlines,id',
                'image_src' => 'required|string'
            ],
            2 => [
                'type' => ['required', Rule::enum(TourType::class)],
                'payment_type' => ['required', Rule::enum(TourPaymentType::class)],
                'origin_id' => 'required|exists:locations,id',
                'description' => 'nullable|string|min:3|max:700',
                'return_policy' => 'nullable|string|min:3|max:700',
                'required_documents' => 'nullable|string|min:3|max:700',
                'services' => 'nullable|string|min:3|max:700',
                'installment_policy' => 'required_if:payment_type,I|string|min:3|max:700'
            ],

            3 => [
                'slug' => [
                    'required',
                    // Rule::unique('tours')->ignore($data['id']),
                    'string',
                    'min:2',
                    'max:150'
                ],
                'published_at' => 'required|after:now'
            ]
        ];
    }

    // public function tour()
    public function save()
    {
        if (! isset($this->tour)) {
            $this->tour = new Tour();
        }
        $this->tour->fill($this->except(['tour', 'image_src', 'image_alt', 'description', 'return_policy', 'required_documents', 'services', 'installment_policy']));
        $this->tour->status = TourStatus::DRAFT;
        $this->tour->meta = $this->only($this->meta_keys);
        $image = new Image([
            'path' => 'storage/' . $this->image_src,
            'thumbnail_path' => 'storage/' . $this->image_src
        ]);
        $image->save();
        $this->tour->image()->associate($image);
        return $this->tour->save();
    }

    public function setTour(Tour $tour)
    {
        $this->tour = $tour;
        $keys = array_keys($tour->toArray());
        foreach ($keys as $key) {
            if ($this->hasProperty($key)) {
                $this->{$key} = $tour->{$key};
            }
        }
        foreach ($this->meta_keys as $key) {
            if ($this->hasProperty($key)) {
                $this->{$key} = $tour->meta->{$key} ?? '';
            }
        }
    }
}
