<?php

namespace Database\Seeders;

use App\Models\User;
use App\Rules\PasswordByteLength;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::query()->where('role', 'super_admin')->exists()) {
            return;
        }

        $attributes = Validator::make(config('superadmin'), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', Password::defaults(), new PasswordByteLength],
        ])->validate();

        User::query()->create([
            ...$attributes,
            'role' => 'super_admin',
        ]);
    }
}
