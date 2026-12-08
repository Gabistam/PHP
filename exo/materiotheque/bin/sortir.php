<?php
declare(strict_types=1);

// Utilisation dans le terminal :  php bin/sortir.php PC-01

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Exception\MateriothequeException;
use App\Repository\EquipementRepository;

Dotenv\Dotenv::createImmutable(dirname(__DIR__))->load();

// $argv : les mots tapés dans le terminal. $argv[0] = bin/sortir.php, $argv[1] = PC-01
$reference = $argv[1] ?? '';      // ?? '' : une chaîne vide si on n'a rien tapé

$repo = new EquipementRepository(Database::connexion());

// 1. Lire : la base nous rend un objet (ou null)
$equipement = $repo->findByReference($reference);
if ($equipement === null) {
    echo "Aucun équipement avec la référence « $reference »" . PHP_EOL;
    exit(1);                      // on arrête le script
}

try {
    // 2. La règle métier est dans l'objet : sortir() refuse un équipement déjà sorti
    $equipement->sortir();
    // 3. Enregistrer : le repository écrit le nouvel état dans la base
    $repo->update($equipement);
    echo "{$equipement->decrire()} est sorti : rechargez la page" . PHP_EOL;
} catch (MateriothequeException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}
