<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Runs when the app boots, BEFORE any database is touched.
     * If the database name does not end with "_test", stop everything.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $default  = $app['config']->get('database.default');
        $database = (string) $app['config']->get("database.connections.{$default}.database");

        if (! str_ends_with($database, '_test')) {
            throw new RuntimeException(
                "STOP! Tests are pointing at database '{$database}', not a test database. "
                . "Nothing was deleted. Check phpunit.xml and run: php artisan config:clear"
            );
        }

        return $app;
    }
}