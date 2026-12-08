<?php

namespace Tests\Concerns;

use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\TestSection;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

trait BuildsQuestionBank
{
    protected function completeTest(array $attributes = []): TestVersion
    {
        $test = TestVersion::factory()->create($attributes);
        $section = TestSection::factory()->for($test)->create(['order_no' => 1, 'duration_min' => 20]);
        $group = QuestionGroup::factory()->for($section)->for(Passage::factory()->create())->create(['order_no' => 1]);

        Question::factory()->for($group)->count(2)
            ->sequence(['order_no' => 1], ['order_no' => 2])
            ->create();

        return $test->refresh();
    }

    protected function publishedTest(): TestVersion
    {
        $test = $this->completeTest();
        $test->update(['status' => 'published']);

        return $test->refresh();
    }

    protected function addAttempt(TestVersion $test): void
    {
        DB::table('attempts')->insert([
            'user_id' => User::factory()->create()->id,
            'test_version_id' => $test->id,
            'access_type' => 'free',
        ]);
    }
}
