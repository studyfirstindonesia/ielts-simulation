<?php

namespace App\Http\Resources;

use App\Services\Exam\AttemptService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $service = app(AttemptService::class);

        return [
            'id' => $this->id,
            'test_version_id' => $this->test_version_id,
            'status' => $this->status,
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'remaining_seconds' => $service->remainingSeconds($this->resource),
            'sections' => $this->whenLoaded('sections'),
        ];
    }
}