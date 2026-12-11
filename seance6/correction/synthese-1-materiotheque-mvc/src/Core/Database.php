<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

class Database
{
    // La connexion est gardée ici après sa création (static : une seule pour tout le script)
    private static ?PDO $pdo = null;

    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            // L'adresse est fabriquée à partir du .env : DB_HOST et DB_NAME
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $_ENV['DB_HOST'], $_ENV['DB_NAME']);

            // Le compte et le mot de passe viennent aussi du .env : DB_USER et DB_PASS
            self::$pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;   // les appels suivants réutilisent la même connexion
    }
}
