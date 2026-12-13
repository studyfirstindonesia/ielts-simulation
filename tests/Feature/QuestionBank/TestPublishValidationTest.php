<?php

namespace Tests\Feature\QuestionBank;

use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\TestVersion;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class TestPublishValidationTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    public function test_complete_test_can_be_published(): void
    {
        $test = $this->completeTest();

        $test->update(['status' => 'published']);

        $this->assertSame('published', $test->fresh()->status);
    }

    public function test_complete_test_with_fill_questions_can_be_published(): void
    {
        $test = $this->completeTest();
        self::firstQuestion($test->load('sections.questionGroups.questions'))->update([
            'type' => 'fill',
            'body' => 'The experiment took place in _____.',
            'options' => null,
            'answer_key' => ['answers' => ['1998', 'nineteen ninety-eight']],
        ]);

        $test->update(['status' => 'published']);

        $this->assertSame('published', $test->fresh()->status);
    }

    public function test_test_without_sections_cannot_be_published(): void
    {
        $test = TestVersion::factory()->create();

        $this->assertPublishBlocked($test, 'belum punya section');
    }

    public function test_new_test_cannot_be_created_as_published(): void
    {
        $this->expectException(ValidationException::class);

        TestVersion::factory()->create(['status' => 'published']);
    }

    #[DataProvider('incompleteContentCases')]
    public function test_incomplete_content_cannot_be_published(Closure $break, string $expectedMessage): void
    {
        $test = $this->completeTest();
        $break($test->load('sections.questionGroups.questions'));

        $this->assertPublishBlocked($test->fresh(), $expectedMessage);
    }

    public static function incompleteContentCases(): array
    {
        return [
            'section tanpa grup soal' => [
                fn (TestVersion $t) => QuestionGroup::query()->where('test_section_id', $t->sections->first()->id)->delete(),
                'belum punya grup soal',
            ],
            'durasi kosong' => [
                fn (TestVersion $t) => $t->sections->first()->update(['duration_min' => 0]),
                'durasi belum diisi',
            ],
            'grup tanpa passage' => [
                fn (TestVersion $t) => $t->sections->first()->questionGroups->first()->update(['passage_id' => null]),
                'passage belum diisi',
            ],
            'grup tanpa soal' => [
                fn (TestVersion $t) => Question::query()->where('question_group_id', $t->sections->first()->questionGroups->first()->id)->delete(),
                'belum punya soal',
            ],
            'hanya satu pilihan' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['options' => [['key' => 'A', 'text' => 'x']]]),
                'minimal 2 pilihan',
            ],
            'huruf pilihan kembar' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['options' => [['key' => 'A', 'text' => 'x'], ['key' => 'A', 'text' => 'y']]]),
                'huruf pilihan yang kembar',
            ],
            'huruf pilihan berbeda kapital tetapi bermakna sama' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update([
                    'options' => [['key' => 'A', 'text' => 'x'], ['key' => 'a', 'text' => 'y']],
                    'answer_key' => ['answers' => ['A']],
                ]),
                'huruf pilihan yang kembar',
            ],
            'teks pilihan kosong' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['options' => [['key' => 'A', 'text' => ''], ['key' => 'B', 'text' => 'y']]]),
                'huruf atau teksnya kosong',
            ],
            'kunci tidak ada di pilihan' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['answer_key' => ['answers' => ['Z']]]),
                'tidak ada di antara pilihan',
            ],
            'dua kunci jawaban' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['answer_key' => ['answers' => ['A', 'B']]]),
                'harus tepat satu',
            ],
            'tanpa kunci jawaban' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['answer_key' => null]),
                'harus tepat satu',
            ],
            'fill tanpa kunci jawaban' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update([
                    'type' => 'fill',
                    'options' => null,
                    'answer_key' => null,
                ]),
                'minimal satu kunci jawaban teks',
            ],
            'fill kunci jawaban kosong' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update([
                    'type' => 'fill',
                    'options' => null,
                    'answer_key' => ['answers' => ['   ']],
                ]),
                'kunci jawaban teks tidak boleh kosong',
            ],
            'tipe soal belum didukung' => [
                fn (TestVersion $t) => self::firstQuestion($t)->update(['type' => 'matching']),
                'belum didukung',
            ],
        ];
    }

    private static function firstQuestion(TestVersion $t): Question
    {
        return $t->sections->first()->questionGroups->first()->questions->first();
    }

    private function assertPublishBlocked(TestVersion $test, string $expectedMessage): void
    {
        try {
            $test->update(['status' => 'published']);
            $this->fail('Tes seharusnya tidak bisa diterbitkan.');
        } catch (ValidationException $e) {
            $this->assertStringContainsString($expectedMessage, implode(' ', $e->errors()['status']));
        }

        $this->assertSame('draft', $test->fresh()->status);
    }
}
