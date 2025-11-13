<?php

// app/Http/Resources/LocationResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->name, // Eloquent 'name' maps to JSON 'title'
            'position' => [
                'lat' => $this->location->getY(), // Use the accessor from the Point object
                'lng' => $this->location->getX(), // Use the accessor from the Point object
            ],
        ];
    }
}
