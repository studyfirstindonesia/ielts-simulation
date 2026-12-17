<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'attempt_id' => $this->id,
            'status' => $this->status,
            'overall_band' => $this->overall_band,
            'finished_at' => $this->finished_at?->toIso8601String(),
            'sections' => $this->sections->map(fn ($s) => [
                'skill' => $s->testSection->skill,
                'raw_score' => $s->raw_score,
                'band_score' => $s->band_score,
            ]),
        ];
    }
}
