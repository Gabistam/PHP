<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repository\{EmprunteurRepository, EquipementRepository};

// Le .env est à la racine du projet, un dossier au-dessus de public/ : dirname(__DIR__)
Dotenv\Dotenv::createImmutable(dirname(__DIR__))->load();

// Si la connexion échoue, on affiche une phrase claire au lieu d'une erreur fatale
try {
    $pdo = Database::connexion();
} catch (PDOException $e) {
    // En développement seulement : le message de MySQL aide à trouver l'erreur dans le .env
    exit('Connexion à la base impossible : ' . htmlspecialchars($e->getMessage()));
}

// Les données viennent maintenant de la base, par les repositories : aucune phrase SQL ici
$equipements = (new EquipementRepository($pdo))->findAll();
$emprunteurs = (new EmprunteurRepository($pdo))->findAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Matériothèque</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Matériothèque</h1>
  <p class="date">Données lues dans la base <code>materiotheque</code></p>

  <h2>Le parc</h2>
  <table>
    <tr><th>N°</th><th>Équipement</th><th>Durée maximale</th><th>État</th></tr>
    <?php foreach ($equipements as $e): ?>
      <tr>
        <td><?= $e->getId() ?></td>
        <td><?= htmlspecialchars($e->decrire()) ?></td>
        <td><?= $e->dureeMaxJours() ?> jours</td>
        <td>
          <?php if ($e->estDisponible()): ?>
            <span class="badge disponible">Disponible</span>
          <?php else: ?>
            <span class="badge sorti">Sorti</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h2>Les emprunteurs</h2>
  <table>
    <tr><th>N°</th><th>Nom</th><th>Email</th></tr>
    <?php foreach ($emprunteurs as $emp): ?>
      <tr>
        <td><?= $emp->getId() ?></td>
        <td><?= htmlspecialchars($emp->getNom()) ?></td>
        <td><?= htmlspecialchars($emp->getEmail()) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
