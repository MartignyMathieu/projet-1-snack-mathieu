<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Connexion unique à la base. Requêtes préparées partout : aucune injection SQL possible. */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                config('db.dsn'),
                config('db.user'),
                config('db.password'),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $requete = self::pdo()->prepare($sql);
        $requete->execute($params);
        return $requete;
    }
}
