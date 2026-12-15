<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseSafetyTest extends TestCase
{
    /**
     * This test never touches the database. It only checks the settings,
     * so it can warn us BEFORE any test can erase real data.
     */
    public function test_tests_use_the_separate_test_database(): void
    {
        $connection = config('database.default');

        $this->assertSame('mysql', $connection);
        $this->assertSame(
            'devquest_lite_test',
            config("database.connections.{$connection}.database")
        );
    }
}