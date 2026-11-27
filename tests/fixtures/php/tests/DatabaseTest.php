<?php

declare(strict_types=1);

namespace Fixture\Tests;

use Fixture\Dsn;
use PDO;
use PHPUnit\Framework\TestCase;

final class DatabaseTest extends TestCase
{
    public function test_sqlite_driver_is_installed_by_default(): void
    {
        self::assertContains('sqlite', PDO::getAvailableDrivers());
    }

    public function test_service_database_answers_with_the_driver_of_db_connection(): void
    {
        $pdo = new PDO(Dsn::fromEnvironment(), Dsn::env('DB_USERNAME'), Dsn::env('DB_PASSWORD'));
        $result = $pdo->query('SELECT 1');

        self::assertNotFalse($result);
        self::assertEquals(1, $result->fetchColumn());
    }
}
