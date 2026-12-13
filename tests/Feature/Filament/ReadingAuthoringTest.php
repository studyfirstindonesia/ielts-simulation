<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Passages\Pages\CreatePassage;
use App\Filament\Resources\QuestionGroups\Pages\CreateQuestionGroup;
use App\Filament\Resources\QuestionGroups\Pages\EditQuestionGroup;
use App\Filament\Resources\QuestionGroups\RelationManagers\QuestionsRelationManager;
use App\Filament\Resources\TestVersions\Pages\CreateTestVersion;
use App\Filament\Resources\TestVersions\Pages\EditTestVersion;
use App\Filament\Resources\TestVersions\RelationManagers\SectionsRelationManager;
use App\Models\Passage;
use App\Models\QuestionGroup;
use App\Models\TestVersion;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Livewire\Livewire;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ReadingAuthoringTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    public function test_superadmin_can_author_publish_and_deliver_a_reading_test(): void
    {
        Livewire::test(CreateTestVersion::class)->fillForm([
            'title' => 'Reading authored through panel', 'kind' => 'mini', 'access' => 'free',
        ])->call('create')->assertHasNoFormErrors();
        $test = TestVersion::query()->sole();
        $this->assertSame('draft', $test->status);

        Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $test, 'pageClass' => EditTestVersion::class])
            ->callAction(TestAction::make('create')->table(), data: ['skill' => 'reading', 'duration_min' => 20, 'order_no' => 1])
            ->assertHasNoActionErrors();
        $section = $test->sections()->sole();

        Livewire::test(CreatePassage::class)->fillForm([
            'title' => 'A local library', 'content' => 'The library opens at nine every morning.', 'source' => 'Original test text',
        ])->call('create')->assertHasNoFormErrors();
        $passage = Passage::query()->sole();

        Livewire::test(CreateQuestionGroup::class)->fillForm([
            'test_section_id' => $section->id, 'passage_id' => $passage->id,
            'instruction' => 'Choose one answer.', 'order_no' => 1,
        ])->call('create')->assertHasNoFormErrors();
        $group = QuestionGroup::query()->sole();

        Livewire::test(QuestionsRelationManager::class, ['ownerRecord' => $group, 'pageClass' => EditQuestionGroup::class])
            ->callAction(TestAction::make('create')->table(), data: [
                'type' => 'mcq', 'body' => 'When does the library open?',
                'options' => [['key' => 'A', 'text' => 'Nine'], ['key' => 'B', 'text' => 'Ten']],
                'mcq_answer' => 'A', 'order_no' => 1,
            ])->assertHasNoActionErrors();

        Livewire::test(EditTestVersion::class, ['record' => $test->id])
            ->callAction('publish')->assertNotified('Tes berhasil diterbitkan');
        $this->assertSame('published', $test->fresh()->status);

        $this->app['auth']->forgetGuards();
        Sanctum::actingAs(User::factory()->create());
        $this->getJson("/api/v1/tests/{$test->id}")->assertOk()
            ->assertJsonPath('data.sections.0.question_groups.0.passage.content', $passage->content)
            ->assertJsonPath('data.sections.0.question_groups.0.questions.0.options.0.text', 'Nine')
            ->assertJsonMissingPath('data.sections.0.question_groups.0.questions.0.answer_key');
    }

    public function test_incomplete_panel_test_stays_draft_when_publish_is_attempted(): void
    {
        $test = TestVersion::factory()->create();
        Livewire::test(EditTestVersion::class, ['record' => $test->id])->callAction('publish')
            ->assertNotified('Tes belum bisa diterbitkan');
        $this->assertSame('draft', $test->fresh()->status);
    }

    public function test_create_group_form_rejects_a_published_section(): void
    {
        $test = $this->publishedTest();
        $group = $test->sections->first()->questionGroups->first();
        Livewire::test(CreateQuestionGroup::class)->fillForm([
            'test_section_id' => $group->test_section_id, 'passage_id' => $group->passage_id, 'order_no' => 99,
        ])->call('create')->assertHasFormErrors(['test_section_id']);
        $this->assertDatabaseCount('question_groups', 1);
    }

    public function test_published_question_and_section_actions_are_read_only(): void
    {
        $test = $this->publishedTest();
        $group = $test->sections->first()->questionGroups->first();
        Livewire::test(QuestionsRelationManager::class, ['ownerRecord' => $group, 'pageClass' => EditQuestionGroup::class])
            ->assertActionHidden(TestAction::make('create')->table())
            ->assertActionHidden(TestAction::make('delete')->table($group->questions->first()));
        Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $test, 'pageClass' => EditTestVersion::class])
            ->assertActionHidden(TestAction::make('create')->table())
            ->assertActionHidden(TestAction::make('edit')->table($test->sections->first()));
    }

    public function test_other_roles_cannot_open_create_or_edit_pages(): void
    {
        $test = $this->completeTest();
        $group = $test->sections->first()->questionGroups->first();
        foreach (['admin', 'evaluator', 'student'] as $role) {
            $this->actingAs(User::factory()->role($role)->create());
            $this->assertFalse(QuestionsRelationManager::canViewForRecord($group, EditQuestionGroup::class));
            $this->assertFalse(SectionsRelationManager::canViewForRecord($test, EditTestVersion::class));
            foreach (['test-versions' => $test->id, 'question-groups' => $group->id, 'passages' => $group->passage_id] as $resource => $id) {
                $this->get("/admin/$resource/create")->assertForbidden();
                $this->get("/admin/$resource/$id/edit")->assertForbidden();
            }
        }
    }
}
