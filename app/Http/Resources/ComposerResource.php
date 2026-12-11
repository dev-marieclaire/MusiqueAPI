<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\OeuvreResource;

class ComposerResource extends JsonResource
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
            'name' => $this->name,
            'lastname' => $this->lastname,
            'birth_year' => $this->birth_year?->toDateString(),
            'death_year' => $this->death_year?->toDateString(),
            'period' => $this->period,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'oeuvres' => OeuvreResource::collection($this->whenLoaded('oeuvres'))
        ];
    }
}
