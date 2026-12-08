<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class QuestionBankAccessTest extends TestCase
{
    use RefreshDatabase;

    private const URLS = ['/admin/passages', '/admin/test-versions', '/admin/question-groups'];

    public static function urls(): array
    {
        return array_map(fn ($url) => [$url], self::URLS);
    }

    public static function forbiddenCases(): array
    {
        $cases = [];

        foreach (['admin', 'evaluator', 'student'] as $role) {
            foreach (self::URLS as $url) {
                $cases["$role $url"] = [$role, $url];
            }
        }

        return $cases;
    }

    #[DataProvider('urls')]
    public function test_super_admin_can_open_question_bank_pages(string $url): void
    {
        $user = User::factory()->role('super_admin')->create();

        $this->actingAs($user)->get($url)->assertOk();
    }

    #[DataProvider('forbiddenCases')]
    public function test_other_roles_are_forbidden(string $role, string $url): void
    {
        $user = User::factory()->role($role)->create();

        $this->actingAs($user)->get($url)->assertForbidden();
    }

    #[DataProvider('urls')]
    public function test_guest_is_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect();
    }

    public function test_student_cannot_enter_the_panel(): void
    {
        $student = User::factory()->role('student')->create();

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }
}
