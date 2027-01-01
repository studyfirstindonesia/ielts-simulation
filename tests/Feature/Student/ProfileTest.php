<?php

namespace Tests\Feature\Student;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_and_staff_cannot_open_profile(): void
    {
        $this->get('/profil')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/profil')
            ->assertForbidden();
    }

    public function test_profile_shows_account_data(): void
    {
        $student = User::factory()->create(['name' => 'Siswa Uji', 'phone' => '081234567890']);

        $this->actingAs($student)
            ->get('/profil')
            ->assertOk()
            ->assertSee('Siswa Uji')
            ->assertSee($student->email)
            ->assertSee('081234567890');
    }

    public function test_student_can_change_password(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('PasswordBaru123', $student->fresh()->password));
        $this->assertGuest('web');
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'salah',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $student->fresh()->password));
    }

    public function test_weak_or_unconfirmed_password_is_rejected(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'hurufsaja',
                'password_confirmation' => 'hurufsaja',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'Berbeda12345',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_new_password_must_differ_from_current(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_password_with_null_byte_is_rejected_without_changing_password(): void
    {
        $student = User::factory()->create();
        $invalidPassword = "PasswordBaru123\0suffix";

        $this->actingAs($student)->putJson('/profil/password', [
            'current_password' => 'password',
            'password' => $invalidPassword,
            'password_confirmation' => $invalidPassword,
        ])->assertUnprocessable()->assertJsonValidationErrors('password');

        $this->assertTrue(Hash::check('password', $student->fresh()->password));
    }

    public function test_validation_messages_are_indonesian_in_student_area(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->put('/profil/password', [])
            ->assertSessionHasErrors([
                'current_password' => 'Password lama wajib diisi.',
                'password' => 'Password baru wajib diisi.',
            ]);

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'salah',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHasErrors([
                'current_password' => 'Password lama yang dimasukkan tidak sesuai.',
            ]);

        $this->actingAs($student)
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'TidakSama123',
            ])
            ->assertSessionHasErrors([
                'password' => 'Konfirmasi password baru tidak sesuai.',
            ]);
    }

    public function test_password_change_is_rate_limited(): void
    {
        $student = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->actingAs($student)->put('/profil/password', ['current_password' => 'salah']);
        }

        $this->actingAs($student)
            ->put('/profil/password', ['current_password' => 'salah'])
            ->assertTooManyRequests();
    }
}
