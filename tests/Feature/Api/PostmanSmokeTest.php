<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Database\Seeders\ReadingMiniTestSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class PostmanSmokeTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUpTraits(): array
    {
        if (config('database.default') !== 'pgsql' || ! is_file((string) getenv('NEWMAN_CLI'))) {
            $this->markTestSkipped('Requires local PostgreSQL and NEWMAN_CLI pointing to newman/bin/newman.js.');
        }

        return parent::setUpTraits();
    }

    public function test_postman_smoke_and_negative_folders_over_real_http(): void
    {
        $this->seed(ReadingMiniTestSeeder::class);
        User::factory()->create(['email' => 'qa-smoke@example.com', 'password' => 'LocalQaPassword123!']);
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
        $this->assertIsResource($socket, $errorMessage);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $server = new Process([
            PHP_BINARY, '-S', $address,
            base_path('vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'),
        ], public_path(), [
            'APP_ENV' => 'testing', 'APP_DEBUG' => 'false', 'APP_KEY' => config('app.key'),
            'DB_URL' => '', 'DB_CONNECTION' => 'pgsql', 'DB_HOST' => config('database.connections.pgsql.host'),
            'DB_PORT' => (string) config('database.connections.pgsql.port'),
            'DB_DATABASE' => 'ielts-simulation-testing', 'DB_USERNAME' => config('database.connections.pgsql.username'),
            'DB_PASSWORD' => config('database.connections.pgsql.password'),
            'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync', 'MAIL_MAILER' => 'array',
        ]);
        $report = tempnam(sys_get_temp_dir(), 'ielts-newman-');

        try {
            $server->start();
            $this->assertTrue($server->waitUntil(fn (string $type, string $output): bool => str_contains($output, 'started')), $server->getErrorOutput());
            $newman = new Process([
                'node', getenv('NEWMAN_CLI'), 'run', resource_path('backend-qa.postman_collection.json'),
                '-e', resource_path('backend-qa.postman_environment.json'),
                '--folder', '01 Smoke', '--folder', '02 Negative',
                '--env-var', 'base_url=http://'.$address.'/api/v1',
                '--env-var', 'student_email=qa-smoke@example.com',
                '--env-var', 'student_password=LocalQaPassword123!',
                '--reporters', 'cli,json', '--reporter-json-export', $report,
                '--timeout-request', '10000',
            ], base_path());
            $newman->setTimeout(120);
            $newman->run();
            $this->assertTrue($newman->isSuccessful(), $newman->getOutput().$newman->getErrorOutput());
            $results = json_decode(file_get_contents($report), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame(0, $results['run']['stats']['assertions']['failed']);
            $this->assertGreaterThan(20, $results['run']['stats']['requests']['total']);
            $this->assertGreaterThan(20, $results['run']['stats']['assertions']['total']);
        } finally {
            if ($server->isRunning()) {
                $server->stop();
            }
            if (is_file($report)) {
                unlink($report);
            }
        }
    }
}
