<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function administratorRoles(): array
    {
        return [
            'super admin' => ['super_admin'],
        ];
    }

    #[DataProvider('administratorRoles')]
    public function test_administrator_can_register_a_student_who_can_then_login(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]));

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Registered Student',
                'email' => 'student@example.com',
                'phone' => '081234567890',
                'role' => 'student',
                'password' => 'Secret123456',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $student = User::query()->where('email', 'student@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('Secret123456', $student->password));

        $this->app['auth']->guard('web')->logout();
        $this->app['auth']->forgetGuards();

        $this->postJson('/api/v1/auth/login', [
            'email' => 'student@example.com',
            'password' => 'Secret123456',
        ])->assertOk()
            ->assertJsonPath('data.user.id', $student->id)
            ->assertJsonPath('data.user.role', 'student')
            ->assertJsonStructure(['data' => ['token']]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function nonAdministratorRoles(): array
    {
        return [
            'lead' => ['lead'],
            'student' => ['student'],
            'evaluator' => ['evaluator'],
            'admin' => ['admin'],
        ];
    }

    #[DataProvider('nonAdministratorRoles')]
    public function test_non_administrators_cannot_manage_or_register_users(string $role): void
    {
        $user = User::factory()->create([
            'role' => $role,
            'consented_at' => $role === 'lead' ? now() : null,
        ]);
        $this->actingAs($user);

        $this->get(UserResource::getUrl('index'))->assertForbidden();
        $this->get(UserResource::getUrl('create'))->assertForbidden();
        $this->get(UserResource::getUrl('edit', ['record' => $user]))->assertForbidden();

        Livewire::test(CreateUser::class)->assertForbidden();
        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])->assertForbidden();
    }

    public function test_lead_can_be_created_with_consent_and_without_password(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Prospective Student',
                'email' => 'lead@example.com',
                'phone' => '081234567890',
                'role' => 'lead',
                'consented_at' => now()->format('Y-m-d H:i:s'),
                'password' => null,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $lead = User::query()->where('email', 'lead@example.com')->firstOrFail();

        $this->assertSame('lead', $lead->role);
        $this->assertNull($lead->password);
        $this->assertNotNull($lead->consented_at);
    }

    public function test_lead_requires_consent_even_when_a_password_is_provided(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Prospective Student',
                'email' => 'lead@example.com',
                'phone' => '081234567890',
                'role' => 'lead',
                'password' => 'Secret123456',
                'consented_at' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['consented_at' => 'required']);

        $this->assertDatabaseMissing('users', ['email' => 'lead@example.com']);
    }

    public function test_student_requires_password(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Student',
                'email' => 'student@example.com',
                'phone' => '081234567890',
                'role' => 'student',
                'password' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['password' => 'required']);

        $this->assertDatabaseMissing('users', ['email' => 'student@example.com']);
    }

    public function test_promoting_a_passwordless_lead_requires_password(): void
    {
        $lead = User::factory()->lead()->create();

        Livewire::test(EditUser::class, ['record' => $lead->getRouteKey()])
            ->fillForm(['role' => 'student', 'password' => null])
            ->call('save')
            ->assertHasFormErrors(['password' => 'required']);

        $this->assertSame('lead', $lead->refresh()->role);
    }

    public function test_lead_can_be_promoted_with_a_password(): void
    {
        $lead = User::factory()->lead()->create();

        Livewire::test(EditUser::class, ['record' => $lead->getRouteKey()])
            ->fillForm(['role' => 'student', 'password' => 'Secret123456'])
            ->call('save')
            ->assertHasNoFormErrors();

        $lead->refresh();

        $this->assertSame('student', $lead->role);
        $this->assertTrue(Hash::check('Secret123456', $lead->password));
    }

    public function test_editing_student_does_not_expose_or_replace_existing_password(): void
    {
        $student = User::factory()->create();
        $originalPassword = $student->password;

        Livewire::test(EditUser::class, ['record' => $student->getRouteKey()])
            ->assertFormSet(['password' => null])
            ->fillForm(['name' => 'Updated Student', 'password' => null])
            ->call('save')
            ->assertHasNoFormErrors();

        $student->refresh();

        $this->assertSame('Updated Student', $student->name);
        $this->assertSame($originalPassword, $student->password);
    }

    public function test_super_admin_cannot_be_deleted_or_demoted(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->assertFalse(UserResource::canDelete($superAdmin));

        Livewire::test(EditUser::class, ['record' => $superAdmin->getRouteKey()])
            ->assertActionHidden('delete')
            ->fillForm(['role' => 'student'])
            ->call('save')
            ->assertHasFormErrors(['role']);

        $this->assertSame('super_admin', $superAdmin->refresh()->role);
    }

    public function test_unused_account_can_be_deleted_and_credentials_are_cleaned_up(): void
    {
        $student = User::factory()->create();
        $student->createToken('device');
        DB::table('password_reset_tokens')->insert([
            'email' => $student->email,
            'token' => 'reset-token',
            'created_at' => now(),
        ]);
        DB::table('sessions')->insert([
            'id' => 'student-session',
            'user_id' => $student->id,
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);

        Livewire::test(EditUser::class, ['record' => $student->getRouteKey()])
            ->callAction('delete');

        $this->assertModelMissing($student);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('sessions', ['id' => 'student-session']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $student->email]);
    }

    public function test_bulk_deletion_preserves_super_admin_and_accounts_with_history(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $studentWithHistory = User::factory()->create();
        $unusedStudent = User::factory()->create();
        DB::table('audit_logs')->insert([
            'user_id' => $studentWithHistory->id,
            'action' => 'login',
            'entity' => 'users',
            'entity_id' => $studentWithHistory->id,
        ]);

        $this->assertFalse(UserResource::canDelete($studentWithHistory));

        Livewire::test(ListUsers::class)
            ->selectTableRecords([$superAdmin->id, $studentWithHistory->id, $unusedStudent->id])
            ->callAction(TestAction::make('delete')->table()->bulk());

        $this->assertModelExists($superAdmin);
        $this->assertModelExists($studentWithHistory);
        $this->assertModelMissing($unusedStudent);
        $this->assertDatabaseHas('audit_logs', ['user_id' => $studentWithHistory->id]);
    }

    public function test_editing_password_or_role_revokes_existing_access_and_reset_codes(): void
    {
        $student = User::factory()->create();
        $student->createToken('device');
        DB::table('password_reset_tokens')->insert([
            'email' => $student->email, 'token' => 'code:'.Hash::make('123456'), 'created_at' => now(),
        ]);

        Livewire::test(EditUser::class, ['record' => $student->getRouteKey()])
            ->fillForm(['role' => 'evaluator', 'password' => 'NewPassword123'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $student->email]);
        $this->assertSame('evaluator', $student->refresh()->role);
        $this->assertTrue(Hash::check('NewPassword123', $student->password));
    }

    public function test_changing_email_revokes_access_and_resets_email_verification(): void
    {
        $student = User::factory()->create();
        $oldEmail = $student->email;
        $student->createToken('device');
        DB::table('password_reset_tokens')->insert([
            'email' => $oldEmail, 'token' => 'code:'.Hash::make('123456'), 'created_at' => now(),
        ]);

        Livewire::test(EditUser::class, ['record' => $student->getRouteKey()])
            ->fillForm(['email' => 'Changed@Example.COM'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertSame('changed@example.com', $student->refresh()->email);
        $this->assertNull($student->email_verified_at);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $oldEmail]);
    }

    public function test_email_casing_cannot_be_used_to_create_duplicate_accounts(): void
    {
        $student = User::factory()->create(['email' => 'student@example.com']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Duplicate Student', 'email' => strtoupper($student->email),
                'phone' => '081234567890', 'role' => 'student', 'password' => 'NewPassword123',
            ])->call('create')->assertHasFormErrors(['email' => 'unique']);

        $this->assertDatabaseCount('users', 2);
    }
}
