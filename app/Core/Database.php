<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/** Fabrique et partage la connexion PDO de l'application. */
final class Database
{
    private static ?PDO $connection = null;

    /** Retourne la connexion active ou la construit depuis la configuration. */
    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        /** @var array{dsn:string,username:string,password:string,options:array<int,mixed>} $config */
        $config = require dirname(__DIR__, 2) . '/config/database.php';
        self::$connection = new PDO(
            $config['dsn'],
            $config['username'],
            $config['password'],
            $config['options']
        );

        return self::$connection;
    }

    /** Injecte une connexion, notamment pour les tests. */
    public static function setConnection(?PDO $connection): void
    {
        self::$connection = $connection;
    }
}
