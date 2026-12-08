<?php

namespace Tests\Feature\QuestionBank;

use App\Models\TestVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class TestVersionScopeTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    public function test_published_scope_returns_only_published_tests(): void
    {
        $draft = $this->completeTest();
        $published = $this->publishedTest();
        $retired = $this->publishedTest();
        $retired->update(['status' => 'retired']);

        $ids = TestVersion::published()->pluck('id');

        $this->assertTrue($ids->contains($published->id));
        $this->assertFalse($ids->contains($draft->id));
        $this->assertFalse($ids->contains($retired->id));
    }
}
