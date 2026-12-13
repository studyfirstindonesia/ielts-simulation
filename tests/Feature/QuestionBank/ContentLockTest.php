<?php

namespace Tests\Feature\QuestionBank;

use App\Models\TestVersion;
use App\Models\User;
use App\Services\Exam\AttemptService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ContentLockTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    /** @return array<string, array{string, string, string}> */
    public static function lockedChanges(): array
    {
        $cases = [];
        foreach (['published', 'retired'] as $status) {
            foreach (['section', 'group', 'question'] as $level) {
                foreach (['create', 'update', 'delete', 'move'] as $operation) {
                    $cases["$status $level $operation"] = [$status, $level, $operation];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('lockedChanges')]
    public function test_locked_content_cannot_be_added_changed_deleted_or_moved(string $status, string $level, string $operation): void
    {
        $test = $this->publishedTest();
        if ($status === 'retired') {
            $test->update(['status' => 'retired']);
        }
        $draft = $this->completeTest();
        $section = $test->sections->first();
        $group = $section->questionGroups->first();
        $question = $group->questions->first();
        $record = match ($level) {
            'section' => $section,
            'group' => $group,
            'question' => $question,
        };
        $this->expectException(DomainException::class);

        match ($operation) {
            'create' => $record->replicate()->fill(['order_no' => 99])->save(),
            'delete' => $record->delete(),
            'update' => $record->update(match ($level) {
                'section' => ['duration_min' => 99],
                'group' => ['instruction' => 'Changed'],
                'question' => ['body' => 'Changed'],
            }),
            'move' => $record->update(match ($level) {
                'section' => ['test_version_id' => $draft->id, 'order_no' => 99],
                'group' => ['test_section_id' => $draft->sections->first()->id, 'order_no' => 99],
                'question' => ['question_group_id' => $draft->sections->first()->questionGroups->first()->id, 'order_no' => 99],
            }),
        };
    }

    public function test_draft_question_cannot_be_moved_into_a_published_test(): void
    {
        $draft = $this->completeTest();
        $published = $this->publishedTest();
        $question = $draft->sections->first()->questionGroups->first()->questions->first();
        $this->expectException(DomainException::class);
        $question->update(['question_group_id' => $published->sections->first()->questionGroups->first()->id, 'order_no' => 99]);
    }

    public function test_cached_relations_cannot_bypass_publication_lock(): void
    {
        $test = $this->completeTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $question->load('questionGroup.testSection.testVersion');
        $test->update(['status' => 'published']);
        $this->expectException(DomainException::class);
        $question->update(['answer_key' => ['answers' => ['A']]]);
    }

    public function test_stale_draft_version_cannot_change_a_published_title(): void
    {
        $test = $this->completeTest();
        $stale = TestVersion::findOrFail($test->id);
        $test->update(['status' => 'published']);
        $this->expectException(DomainException::class);
        $stale->update(['title' => 'Changed via stale draft']);
    }

    public function test_section_helpers_use_the_parent_test_and_real_attempt_sections(): void
    {
        $draft = $this->completeTest();
        $section = $draft->sections->first();
        $this->assertFalse($section->isContentLocked());
        $this->assertFalse($section->hasAttempts());
        $draft->update(['status' => 'published']);
        $attempt = app(AttemptService::class)
            ->startOrResume(User::factory()->create(), $draft);
        $this->assertTrue($section->isContentLocked());
        $this->assertTrue($section->hasAttempts());
        $this->assertSame($section->id, $attempt->sections->first()->test_section_id);
    }
}
