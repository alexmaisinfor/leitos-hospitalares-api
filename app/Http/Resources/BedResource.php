<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BedResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'identifier' => $this->identifier,
            'occupied' => $this->relationLoaded('occupation') ? $this->occupation !== null : null,
            'patient' => $this->relationLoaded('occupation') && $this->occupation
                ? new PatientResource($this->occupation->patient)
                : null,
            'occupied_at' => $this->relationLoaded('occupation') && $this->occupation
                ? $this->occupation->occupied_at?->toISOString()
                : null,
        ];
    }
}
