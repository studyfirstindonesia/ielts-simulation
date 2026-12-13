<?php

namespace App\Services\Exam;

use App\Models\Attempt;
use App\Models\ScoreConversion;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class ScoringService
{
    public function grade(Attempt $attempt): Attempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = Attempt::query()->lockForUpdate()->findOrFail($attempt->id);

            if ($attempt->isSubmitted()) {
                return $attempt->load('sections', 'answers');
            }

            if (! $attempt->isOngoing() || ! $attempt->started_at) {
                throw new ConflictHttpException('Attempt tidak sedang berlangsung.');
            }

            $answers = $attempt->answers()->with('question')->get();

            foreach ($answers as $answer) {
                $question = $answer->question;

                if (in_array($question->type, ['mcq', 'fill'], true) && $question->answer_key) {
                    $correct = $this->normalize(data_get($question->answer_key, 'answers', $question->answer_key));
                    $given = $this->normalize($answer->answer_text);

                    $answer->is_correct = $given[0] !== '' && in_array($given[0], $correct, true);
                    $answer->save();
                }
            }

            // Hitung per section (sementara fokus reading)
            foreach ($attempt->sections as $attemptSection) {
                $section = $attemptSection->testSection;

                $questionIds = $section->questionGroups
                    ->flatMap->questions
                    ->pluck('id');

                $correctCount = $attempt->answers()
                    ->whereIn('question_id', $questionIds)
                    ->where('is_correct', true)
                    ->count();

                $attemptSection->raw_score = $correctCount;
                $attemptSection->band_score = $this->toBand($section->skill, $correctCount);
                $attemptSection->status = 'graded';
                $attemptSection->submitted_at = now();
                $attemptSection->save();
            }

            $attempt->status = 'graded';
            $attempt->finished_at = now();
            $attempt->overall_band = $attempt->sections->avg('band_score');
            $attempt->save();

            return $attempt->fresh(['sections', 'answers']);
        }, 3);
    }

    private function normalize(mixed $value): array
    {
        if (is_array($value)) {
            return array_map(fn ($v) => strtolower(trim((string) $v)), $value);
        }

        return [strtolower(trim((string) $value))];
    }

    private function toBand(string $skill, int $rawScore): ?float
    {
        $conversion = ScoreConversion::where('skill', $skill)
            ->where('raw_score', $rawScore)
            ->first();

        return $conversion?->band_score;
    }
}
