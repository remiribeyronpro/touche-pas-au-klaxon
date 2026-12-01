<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    /**
     * Retourne une connexion PDO à la base de données.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            $config = require __DIR__ . '/../../config/database.php';

            $isTesting = getenv('APP_ENV') === 'testing';

            if ($isTesting) {

                $dbName = getenv('DB_NAME');

                if ($dbName !== 'touche_pas_au_klaxon_test') {
                    throw new RuntimeException(
                        'Base de test non autorisée.'
                    );
                }

                $config['dbname'] = $dbName;
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['dbname'],
                $config['charset']
            );

            self::$connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$connection;
    }
}