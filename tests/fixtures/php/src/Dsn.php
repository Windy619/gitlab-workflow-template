<?php

declare(strict_types=1);

namespace Fixture;

use RuntimeException;

final class Dsn
{
    public static function fromEnvironment(): string
    {
        $host = self::env('DB_HOST');
        $database = self::env('DB_DATABASE');

        return match (self::env('DB_CONNECTION')) {
            'mysql', 'mariadb' => "mysql:host={$host};dbname={$database}",
            'pgsql' => "pgsql:host={$host};dbname={$database}",
            default => throw new RuntimeException('DB_CONNECTION doit valoir mysql, mariadb ou pgsql.'),
        };
    }

    public static function env(string $name): string
    {
        $value = getenv($name);

        if ($value === false) {
            throw new RuntimeException("Variable d'environnement {$name} absente.");
        }

        return $value;
    }
}
