<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /** @return list<array{string, string}> */
    private function studentRoutes(): array
    {
        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn (LaravelRoute $route): bool => in_array('student', $route->gatherMiddleware(), true))
            ->map(fn (LaravelRoute $route): array => [
                $route->methods()[0],
                preg_replace('/\{[^}]+\}/', '1', '/'.$route->uri()),
            ])
            ->values()
            ->all();
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/login')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_student_routes_exist_for_smoke_tests(): void
    {
        $this->assertNotEmpty($this->studentRoutes());
    }

    public function test_every_student_route_redirects_guests_to_login(): void
    {
        foreach ($this->studentRoutes() as [$method, $uri]) {
            $this->call($method, $uri)->assertRedirect('/login');
        }
    }

    public function test_no_student_route_is_open_to_staff(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ($this->studentRoutes() as [$method, $uri]) {
            $status = $this->call($method, $uri)->getStatusCode();

            $this->assertContains($status, [403, 404], "{$method} {$uri} returned {$status} for staff.");
        }
    }
}
