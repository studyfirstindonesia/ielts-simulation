<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PasswordResetCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PasswordResetQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_code_job_is_encrypted_at_rest(): void
    {
        $user = User::factory()->create();
        $job = new SendQueuedNotifications($user, new PasswordResetCode('123456'), ['mail']);
        $job->beforeCommit();

        Queue::connection('database')->push($job);

        $payload = json_decode(DB::table('jobs')->sole()->payload, true, flags: JSON_THROW_ON_ERROR);
        $command = $payload['data']['command'];

        $this->assertStringNotContainsString(PasswordResetCode::class, $command);
        $this->assertStringContainsString('123456', Crypt::decrypt($command));
        $this->assertStringContainsString('PasswordResetCode', Crypt::decrypt($command));
    }
}
