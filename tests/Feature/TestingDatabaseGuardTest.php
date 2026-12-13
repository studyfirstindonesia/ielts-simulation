<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use RuntimeException;
use Tests\TestCase;

class TestingDatabaseGuardTest extends TestCase
{
    /** @return array<string, array{string, string, string}> */
    public static function unsafeConnections(): array
    {
        return [
            'Supabase' => ['pgsql', 'ielts-simulation-testing', 'db.example.supabase.co'],
            'other remote host' => ['pgsql', 'ielts-simulation-testing', 'database.example.com'],
            'application database' => ['pgsql', 'ielts-simulation', '127.0.0.1'],
            'persistent sqlite file' => ['sqlite', 'database/database.sqlite', ''],
            'another driver' => ['mysql', 'ielts-simulation-testing', '127.0.0.1'],
        ];
    }

    #[DataProvider('unsafeConnections')]
    public function test_unsafe_database_is_rejected_before_test_migrations(string $connection, string $database, string $host): void
    {
        config([
            'database.default' => $connection,
            "database.connections.$connection.database" => $database,
            "database.connections.$connection.host" => $host,
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('bukan database testing');
        (new ReflectionMethod(TestCase::class, 'guardAgainstNonTestDatabase'))->invoke($this);
    }
}
