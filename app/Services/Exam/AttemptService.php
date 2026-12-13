<?php

namespace App\Services\Exam;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\AttemptSection;
use App\Models\Question;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class AttemptService
{
    public function startOrResume(User $user, TestVersion $testVersion): Attempt
    {
        return DB::transaction(function () use ($user, $testVersion) {
            $testVersion = TestVersion::query()->lockForUpdate()->findOrFail($testVersion->id);
            User::query()->lockForUpdate()->findOrFail($user->id);
            abort_unless($testVersion->access === 'free', 404);

            $active = Attempt::query()->where('user_id', $user->id)
                ->where('test_version_id', $testVersion->id)
                ->whereIn('status', ['preparing', 'ongoing'])
                ->lockForUpdate()->first();

            if ($active) {
                abort_unless(in_array($testVersion->status, ['published', 'retired'], true), 404);

                if ($active->status === 'preparing') {
                    $active->update(['status' => 'ongoing', 'started_at' => $active->started_at ?? now()]);
                }

                return $active->load('sections', 'answers');
            }

            abort_unless($testVersion->status === 'published', 404);

            $attempt = Attempt::create([
                'user_id' => $user->id,
                'test_version_id' => $testVersion->id,
                'access_type' => $testVersion->access,
                'status' => 'ongoing',
                'started_at' => now(),
            ]);

            foreach ($testVersion->sections as $section) {
                AttemptSection::create([
                    'attempt_id' => $attempt->id,
                    'test_section_id' => $section->id,
                    'status' => 'ongoing',
                    'started_at' => now(),
                ]);
            }

            return $attempt->load('sections', 'answers');
        }, 3);
    }

    public function storeAnswer(Attempt $attempt, Question $question, ?string $answerText): Answer
    {
        return DB::transaction(function () use ($attempt, $question, $answerText): Answer {
            $attempt = Attempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->ensureCanAnswer($attempt);

            abort_unless(
                $question->questionGroup->testSection->test_version_id === $attempt->test_version_id,
                422,
                'Soal tidak valid untuk attempt ini.',
            );

            return Answer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                ['answer_text' => $answerText],
            );
        }, 3);
    }

    public function remainingSeconds(Attempt $attempt): ?int
    {
        if (! $attempt->started_at || $attempt->isSubmitted()) {
            return null;
        }

        $totalMinutes = $attempt->testVersion->sections->sum('duration_min');
        $elapsed = $attempt->started_at->diffInSeconds(now());
        $remaining = ($totalMinutes * 60) - $elapsed;

        return max(0, (int) $remaining);
    }

    public function ensureCanAnswer(Attempt $attempt): void
    {
        if (! $attempt->isOngoing() || ! $attempt->started_at) {
            throw new ConflictHttpException('Attempt tidak sedang berlangsung.');
        }

        $remaining = $this->remainingSeconds($attempt);
        if ($remaining !== null && $remaining <= 0) {
            throw new ConflictHttpException('Waktu ujian sudah habis.');
        }
    }
}
