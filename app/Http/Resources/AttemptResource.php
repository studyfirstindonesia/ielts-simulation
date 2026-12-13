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
            'test' => new TestDetailResource($this->whenLoaded('testVersion')),
            'sections' => $this->whenLoaded('sections', fn () => $this->sections->map(fn ($section): array => [
                'id' => $section->id,
                'test_section_id' => $section->test_section_id,
                'status' => $section->status,
                'started_at' => $section->started_at?->toIso8601String(),
                'submitted_at' => $section->submitted_at?->toIso8601String(),
            ])),
            'answers' => $this->whenLoaded('answers', fn () => $this->answers->map(fn ($answer): array => [
                'question_id' => $answer->question_id,
                'answer_text' => $answer->answer_text,
            ])),
        ];
    }
}
