<?php

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourDateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(
            parent::toArray($request),
            [
                'package_pricings' => 
                    $this->pricings->groupBy('package_id')
                        ->map(function(Collection $item) {
                            return $item->toResourceCollection()->groupBy('room_type');
                        })
            ]
        );
    }
}
