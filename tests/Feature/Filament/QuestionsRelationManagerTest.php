<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\QuestionGroups\Pages\EditQuestionGroup;
use App\Filament\Resources\QuestionGroups\RelationManagers\QuestionsRelationManager;
use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\TestSection;
use App\Models\TestVersion;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class QuestionsRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    public function test_can_create_mcq_question(): void
    {
        $group = $this->createDraftReadingGroup();

        Livewire::test(QuestionsRelationManager::class, [
            'ownerRecord' => $group,
            'pageClass' => EditQuestionGroup::class,
        ])
            ->callAction(TestAction::make('create')->table(), data: [
                'type' => 'mcq',
                'body' => 'What is the main topic?',
                'options' => [
                    ['key' => 'A', 'text' => 'Climate'],
                    ['key' => 'B', 'text' => 'History'],
                ],
                'mcq_answer' => 'A',
                'explanation' => 'Paragraph 1.',
                'order_no' => 1,
            ])
            ->assertHasNoActionErrors();

        $question = $group->questions()->first();

        $this->assertNotNull($question);
        $this->assertSame('mcq', $question->type);
        $this->assertSame(['answers' => ['A']], $question->answer_key);
    }

    public function test_can_create_fill_in_the_blank_question(): void
    {
        $group = $this->createDraftReadingGroup();

        Livewire::test(QuestionsRelationManager::class, [
            'ownerRecord' => $group,
            'pageClass' => EditQuestionGroup::class,
        ])
            ->callAction(TestAction::make('create')->table(), data: [
                'type' => 'fill',
                'body' => 'The main material used was _____.',
                'fill_answers' => [
                    ['answer' => 'copper'],
                    ['answer' => 'Copper'],
                ],
                'explanation' => 'Mentioned in paragraph 2.',
                'order_no' => 1,
            ])
            ->assertHasNoActionErrors();

        $question = $group->questions()->first();

        $this->assertNotNull($question);
        $this->assertSame('fill', $question->type);
        $this->assertNull($question->options);
        $this->assertSame(['answers' => ['copper', 'Copper']], $question->answer_key);
    }

    public function test_can_convert_mcq_question_to_fill_and_clear_options(): void
    {
        $group = $this->createDraftReadingGroup();
        $question = Question::factory()->for($group)->create(['order_no' => 1]);

        Livewire::test(QuestionsRelationManager::class, [
            'ownerRecord' => $group,
            'pageClass' => EditQuestionGroup::class,
        ])
            ->callAction(TestAction::make('edit')->table($question), data: [
                'type' => 'fill',
                'body' => 'The city expanded in _____.',
                'fill_answers' => [
                    ['answer' => '1920'],
                ],
                'explanation' => 'See paragraph 3.',
                'order_no' => 1,
            ])
            ->assertHasNoActionErrors();

        $question->refresh();

        $this->assertSame('fill', $question->type);
        $this->assertNull($question->options);
        $this->assertSame(['answers' => ['1920']], $question->answer_key);
    }

    private function createDraftReadingGroup(): QuestionGroup
    {
        $test = TestVersion::factory()->create(['status' => 'draft']);
        $section = TestSection::factory()->for($test)->create([
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ]);

        return QuestionGroup::factory()
            ->for($section)
            ->for(Passage::factory()->create())
            ->create(['order_no' => 1]);
    }
}
