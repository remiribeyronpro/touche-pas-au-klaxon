<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use PDO;
use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    public function testDatabaseConnection(): void
    {
        $connection = Database::getConnection();

        $this->assertInstanceOf(PDO::class, $connection);
    }

    public function testConnectionUsesTestDatabase(): void
    {
        $connection = Database::getConnection();

        $database = $connection
            ->query('SELECT DATABASE()')
            ->fetchColumn();

        $this->assertSame(
            'touche_pas_au_klaxon_test',
            $database
        );
    }

    public function testConnectionIsReused(): void
    {
        $firstConnection = Database::getConnection();
        $secondConnection = Database::getConnection();

        $this->assertSame(
            $firstConnection,
            $secondConnection
        );
    }
}