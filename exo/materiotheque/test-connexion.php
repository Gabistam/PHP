<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Core\Database;

// Lit le fichier .env et range ses valeurs dans $_ENV (séance 4)
Dotenv\Dotenv::createImmutable(__DIR__)->load();

$pdo = Database::connexion();

// Formule BONUS : « compte les lignes de la table equipement »
// fetchColumn() renvoie directement la seule valeur du résultat : le nombre
$nombre = $pdo->query('SELECT COUNT(*) FROM equipement')->fetchColumn();

echo "Connexion réussie : $nombre équipements dans la base" . PHP_EOL;
