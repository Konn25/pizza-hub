<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $connection = $app['db']->connection();

        if (
            ! $app->environment('testing')
            || $connection->getDriverName() !== 'pgsql'
            || $connection->getDatabaseName() !== 'pizza_hub_test'
        ) {
            throw new RuntimeException(
                'Tests must use the pizza_hub_test PostgreSQL database.'
            );
        }

        $database = $connection->selectOne(
            'SELECT current_database() AS db'
        );

        if ($database->db !== 'pizza_hub_test') {
            throw new RuntimeException('Unsafe test database.');
        }

        return $app;
    }
}
