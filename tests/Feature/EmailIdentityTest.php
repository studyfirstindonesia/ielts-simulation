<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EmailIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_duplicate_email_casing_even_when_bypassing_model_normalization(): void
    {
        $user = User::factory()->create(['email' => 'student@example.com']);

        $this->expectException(QueryException::class);

        DB::table('users')->insert([
            'name' => 'Duplicate Student',
            'email' => strtoupper($user->email),
            'phone' => '081234567890',
            'password' => $user->password,
            'role' => 'student',
        ]);
    }
}
