<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttemptResource;
use App\Http\Resources\ResultResource;
use App\Models\Attempt;
use App\Models\Answer;
use App\Models\Question;
use App\Models\TestVersion;
use App\Services\Exam\AttemptService;
use App\Services\Exam\ScoringService;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function __construct(
        private AttemptService $attemptService,
        private ScoringService $scoringService,
    ) {}

    public function store(Request $request)
    {
        $data = $request->validate([
            'test_version_id' => ['required', 'exists:test_versions,id'],
        ]);

        $test = TestVersion::with('sections')->findOrFail($data['test_version_id']);

        if ($test->status !== 'published') {
            return response()->json(['message' => 'Tes tidak tersedia.'], 404);
        }

        $attempt = $this->attemptService->startOrResume($request->user(), $test);

        return (new AttemptResource($attempt->load('sections')))
            ->response()
            ->setStatusCode($attempt->wasRecentlyCreated ? 201 : 200);
    }

    public function show(Request $request, Attempt $attempt)
    {
        $this->authorize('view', $attempt);

        $attempt->load('sections.testSection');

        return new AttemptResource($attempt);
    }

    public function storeAnswer(Request $request, Attempt $attempt)
    {
        $this->authorize('update', $attempt);
        $this->attemptService->ensureCanAnswer($attempt);

        $data = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'answer_text' => ['nullable', 'string'],
        ]);

        // Pastikan soal memang bagian dari tes ini
        $question = Question::with('questionGroup.testSection')->findOrFail($data['question_id']);
        if ($question->questionGroup->testSection->test_version_id !== $attempt->test_version_id) {
            return response()->json(['message' => 'Soal tidak valid untuk attempt ini.'], 422);
        }

        $answer = Answer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $data['question_id'],
            ],
            [
                'answer_text' => $data['answer_text'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Jawaban tersimpan.',
            'data' => $answer,
        ]);
    }

    public function submit(Request $request, Attempt $attempt)
    {
        $this->authorize('update', $attempt);

        $attempt = $this->scoringService->grade($attempt);

        return new ResultResource($attempt->load('sections.testSection'));
    }

    public function result(Request $request, Attempt $attempt)
    {
        $this->authorize('view', $attempt);

        if (! $attempt->isSubmitted()) {
            return response()->json(['message' => 'Attempt belum disubmit.'], 409);
        }

        return new ResultResource($attempt->load('sections.testSection'));
    }
}