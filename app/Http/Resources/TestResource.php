<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'kind' => $this->kind,
            'access' => $this->access,
            'sections_count' => $this->whenLoaded('sections', fn () => $this->sections->count()),
            'total_duration_min' => $this->whenLoaded('sections', fn () => $this->sections->sum('duration_min')),
        ];
    }
}
