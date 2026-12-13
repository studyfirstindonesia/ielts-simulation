<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestDetailResource;
use App\Http\Resources\TestResource;
use App\Models\TestVersion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TestController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $tests = TestVersion::query()
            ->published()
            ->free()
            ->with('sections')
            ->get();

        return TestResource::collection($tests);
    }

    public function show(TestVersion $test): TestDetailResource
    {
        if ($test->status !== 'published' || $test->access !== 'free') {
            abort(404);
        }

        $test->load([
            'sections.questionGroups.questions',
            'sections.questionGroups.passage',
        ]);

        return new TestDetailResource($test);
    }
}
