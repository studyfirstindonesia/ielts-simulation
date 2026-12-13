<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'kind' => $this->kind,
            'access' => $this->access,
            'sections' => $this->sections->map(function ($section) {
                return [
                    'id' => $section->id,
                    'skill' => $section->skill,
                    'order_no' => $section->order_no,
                    'duration_min' => $section->duration_min,
                    'question_groups' => $section->questionGroups->map(function ($group) {
                        return [
                            'id' => $group->id,
                            'instruction' => $group->instruction,
                            'passage' => $group->passage?->only(['id', 'title', 'content']),
                            'order_no' => $group->order_no,
                            'questions' => $group->questions->map(function ($q) {
                                return [
                                    'id' => $q->id,
                                    'type' => $q->type,
                                    'body' => $q->body,
                                    'options' => $q->options,
                                    'order_no' => $q->order_no,
                                    // answer_key & explanation sengaja tidak dikirim
                                ];
                            }),
                        ];
                    }),
                ];
            }),
        ];
    }
}
