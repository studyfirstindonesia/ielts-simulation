<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\TestSection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AttemptReviewController extends Controller
{
    public function __invoke(Attempt $attempt): View
    {
        Gate::authorize('review', $attempt);

        $attempt->load(['testVersion', 'sections', 'answers']);

        $testSections = TestSection::query()
            ->where('test_version_id', $attempt->test_version_id)
            ->whereIn('skill', ['listening', 'reading'])
            ->orderBy('order_no')
            ->with([
                'questionGroups' => fn ($groups) => $groups
                    ->orderBy('order_no')
                    ->with(['questions' => fn ($questions) => $questions->orderBy('order_no')]),
            ])
            ->get();

        return view('student.attempts.review', [
            'attempt' => $attempt,
            'testSections' => $testSections,
            'attemptSections' => $attempt->sections->keyBy('test_section_id'),
            'answers' => $attempt->answers->keyBy('question_id'),
        ]);
    }
}
