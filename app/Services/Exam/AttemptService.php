<?php

namespace App\Services\Exam;

use App\Models\Attempt;
use App\Models\AttemptSection;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class AttemptService
{
    public function startOrResume(User $user, TestVersion $testVersion): Attempt
    {
        // Cari attempt aktif (preparing / ongoing)
        $active = Attempt::where('user_id', $user->id)
            ->where('test_version_id', $testVersion->id)
            ->whereIn('status', ['preparing', 'ongoing'])
            ->first();

        if ($active) {
            return $active;
        }

        return DB::transaction(function () use ($user, $testVersion) {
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

            return $attempt->load('sections');
        });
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
        if ($attempt->isSubmitted()) {
            throw new ConflictHttpException('Attempt sudah disubmit.');
        }

        $remaining = $this->remainingSeconds($attempt);
        if ($remaining !== null && $remaining <= 0) {
            throw new ConflictHttpException('Waktu ujian sudah habis.');
        }
    }
}
