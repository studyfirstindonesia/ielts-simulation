<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits()
    {
        $this->guardAgainstNonTestDatabase();

        return parent::setUpTraits();
    }

    private function guardAgainstNonTestDatabase(): void
    {
        $connection = config('database.default');
        $database = (string) config("database.connections.$connection.database");
        $host = (string) config("database.connections.$connection.host");

        if ($connection === 'sqlite' && $database === ':memory:') {
            return;
        }

        if ($connection !== 'pgsql' || $database !== 'ielts-simulation-testing' || ! in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            throw new \RuntimeException(
                "Tes dihentikan: koneksi '$connection', database '$database', host '$host' bukan database testing."
            );
        }
    }
}
