<?php

namespace Tests\Feature\QuestionBank;

use App\Models\Question;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ContentProtectionTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    public function test_draft_content_can_be_edited(): void
    {
        $test = $this->completeTest();

        $test->sections->first()->update(['duration_min' => 30]);

        $this->assertSame(30, $test->sections()->first()->duration_min);
    }

    public function test_published_question_cannot_be_edited(): void
    {
        $question = Question::query()->whereHas('questionGroup.testSection', fn ($q) => $q->where('test_version_id', $this->publishedTest()->id))->first();

        $this->expectException(DomainException::class);

        $question->update(['body' => 'diubah']);
    }

    public function test_published_section_and_title_cannot_be_edited(): void
    {
        $test = $this->publishedTest();

        try {
            $test->sections->first()->update(['duration_min' => 99]);
            $this->fail('Section tes terbit seharusnya terkunci.');
        } catch (DomainException) {
            $this->assertSame(20, $test->sections()->first()->duration_min);
        }

        $this->expectException(DomainException::class);
        $test->update(['title' => 'Judul baru']);
    }

    public function test_passage_used_by_published_test_is_locked_and_cannot_be_deleted(): void
    {
        $passage = $this->publishedTest()->sections->first()->questionGroups->first()->passage;

        try {
            $passage->update(['title' => 'x']);
            $this->fail('Passage terkunci seharusnya tidak bisa diubah.');
        } catch (DomainException) {
        }

        $this->expectException(DomainException::class);
        $passage->delete();
    }

    public function test_test_with_attempts_cannot_be_deleted(): void
    {
        $test = $this->completeTest();
        $this->addAttempt($test);

        try {
            $test->delete();
            $this->fail('Tes yang punya attempt seharusnya tidak bisa dihapus.');
        } catch (DomainException) {
            $this->assertModelExists($test);
        }
    }

    public function test_published_or_retired_test_without_attempts_can_be_deleted(): void
    {
        $published = $this->publishedTest();
        $retired = $this->publishedTest();
        $retired->update(['status' => 'retired']);

        $published->delete();
        $retired->delete();

        $this->assertModelMissing($published);
        $this->assertModelMissing($retired);
    }

    public function test_published_test_can_be_pulled_back_to_draft_only_without_attempts(): void
    {
        $free = $this->publishedTest();
        $free->update(['status' => 'draft']);
        $this->assertSame('draft', $free->fresh()->status);

        $used = $this->publishedTest();
        $this->addAttempt($used);

        $this->expectException(DomainException::class);
        $used->update(['status' => 'draft']);
    }

    public function test_retired_test_cannot_be_published_again(): void
    {
        $test = $this->publishedTest();
        $test->update(['status' => 'retired']);

        $this->expectException(DomainException::class);
        $test->update(['status' => 'published']);
    }

    public function test_duplicate_creates_independent_publishable_draft(): void
    {
        $original = $this->publishedTest();

        $copy = $original->duplicate();

        $this->assertSame('draft', $copy->status);
        $this->assertNotSame($original->id, $copy->id);

        $originalGroup = $original->sections->first()->questionGroups->first();
        $copyGroup = $copy->sections->first()->questionGroups->first();

        $this->assertSame(2, $copyGroup->questions()->count());
        $this->assertNotSame($originalGroup->passage_id, $copyGroup->passage_id);

        $copy->sections->first()->update(['duration_min' => 45]);
        $this->assertSame(20, $original->sections()->first()->duration_min);

        $copy->update(['status' => 'published']);
        $this->assertSame('published', $copy->fresh()->status);
    }
}
