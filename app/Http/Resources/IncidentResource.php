<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentResource extends JsonResource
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
            'reference_number' => $this->reference_number,
            'category' => $this->category->name,
            'reported_at' => $this->reported_at->toIso8601String(),
            'easting' => $this->easting,
            'northing' => $this->northing,
        ];
    }
}
