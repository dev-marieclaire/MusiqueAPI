<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecordingResource extends JsonResource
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
            'interpreter' => $this->interpreter,
            'recording_year' => $this->recording_year,
            'length' => $this->length,
            'record_label' => $this->record_label,
            'release_name' => $this->album_name,
            'oeuvre_id' => $this->oeuvre_id,

            'oeuvre' => new OeuvreResource($this->whenLoaded('oeuvre')),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String()
        ];
    }
}
