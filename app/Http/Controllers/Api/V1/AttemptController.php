<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttemptResource;
use App\Http\Resources\ResultResource;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\TestVersion;
use App\Services\Exam\AttemptService;
use App\Services\Exam\ScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function __construct(
        private AttemptService $attemptService,
        private ScoringService $scoringService,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'test_version_id' => ['required', 'integer', 'exists:test_versions,id'],
        ]);

        $test = TestVersion::with('sections')->findOrFail($data['test_version_id']);

        $attempt = $this->attemptService->startOrResume($request->user(), $test);

        return (new AttemptResource($attempt->load(
            'sections', 'answers', 'testVersion.sections.questionGroups.questions', 'testVersion.sections.questionGroups.passage',
        )))
            ->response()
            ->setStatusCode($attempt->wasRecentlyCreated ? 201 : 200);
    }

    public function show(Request $request, Attempt $attempt): AttemptResource
    {
        $this->authorize('view', $attempt);

        $attempt->load('sections.testSection', 'answers', 'testVersion.sections.questionGroups.questions', 'testVersion.sections.questionGroups.passage');

        return new AttemptResource($attempt);
    }

    public function storeAnswer(Request $request, Attempt $attempt): JsonResponse
    {
        $this->authorize('update', $attempt);
        $data = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'answer_text' => ['nullable', 'string'],
        ]);

        $question = Question::with('questionGroup.testSection')->findOrFail($data['question_id']);
        $answer = $this->attemptService->storeAnswer($attempt, $question, $data['answer_text'] ?? null);

        return response()->json([
            'message' => 'Jawaban tersimpan.',
            'data' => $answer,
        ]);
    }

    public function submit(Request $request, Attempt $attempt): ResultResource
    {
        $this->authorize('update', $attempt);

        $attempt = $this->scoringService->grade($attempt);

        return new ResultResource($attempt->load('sections.testSection'));
    }

    public function result(Request $request, Attempt $attempt): ResultResource|JsonResponse
    {
        $this->authorize('view', $attempt);

        if (! $attempt->isSubmitted()) {
            return response()->json(['message' => 'Attempt belum disubmit.'], 409);
        }

        return new ResultResource($attempt->load('sections.testSection'));
    }
}
