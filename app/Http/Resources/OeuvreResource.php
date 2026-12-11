<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\ComposerResource;
use App\Http\Resources\RecordingResource;

class OeuvreResource extends JsonResource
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
            'title' => $this->title,
            'genre' => $this->genre,
            'work_number' => $this->work_number,
            'musical_key' => $this->musical_key,
            'ensemble' => $this->ensemble,
            'cataloque_acronym' => $this->cataloque_acronym,
            'catalogue_number' => $this->catalogue_number,
            'catalogue_subnumber' => $this->catalogue_subnumber,
            'composer_id' => $this->composer_id,

            'composer' => new ComposerResource($this->whenLoaded('composer')),
            'recordings' => RecordingResource::collection($this->whenLoaded('recordings')),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String()
        ];
    }
}
