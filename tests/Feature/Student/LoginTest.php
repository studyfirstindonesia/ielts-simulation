<?php

namespace Tests\Feature\Student;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_login_page_is_displayed(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_student_can_login_and_is_redirected_to_dashboard(): void
    {
        $student = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $student = User::factory()->create();

        $this->from('/login')->post('/login', [
            'email' => $student->email,
            'password' => 'salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_staff_cannot_login_through_student_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_lead_cannot_login(): void
    {
        $lead = User::factory()->lead()->create();

        $this->post('/login', [
            'email' => $lead->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_staff_cannot_open_student_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_student_can_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $student = User::factory()->create();
        $email = strtolower(trim($student->email));
        $hashedEmail = hash('sha256', $email);
        $ip = '127.0.0.1';

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', [
                'email' => $student->email,
                'password' => 'salah',
            ]);
        }

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'salah',
        ])->assertTooManyRequests();

        RateLimiter::clear('ip:'.$ip);
        RateLimiter::clear('login:'.$hashedEmail.'|'.$ip);
        RateLimiter::clear('email:'.$hashedEmail);
    }
}
