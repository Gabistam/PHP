<?php
declare(strict_types=1);

// 1. Charger les classes. Ce fichier est dans public/ : vendor/ est un dossier au-dessus (..)
require __DIR__ . '/../vendor/autoload.php';

use App\Entity\{Emprunteur, Micro, Ordinateur, Videoprojecteur};
use App\Exception\MateriothequeException;
use App\Service\RegistrePrets;

// 2. Les données, créées en mémoire (elles sont recréées à chaque affichage de la page)
$parc = [
    new Ordinateur('PC-01', 'Portable Dell', 'Linux'),
    new Ordinateur('PC-02', 'MacBook Air', 'macOS'),
    new Videoprojecteur('VP-03', 'Epson EB', 3300),
    new Micro('MIC-07', 'Shure SM58', false),
];
[$pc1, $pc2, $vp, $micro] = $parc;      // on donne un nom à chacun des quatre objets

$lea = new Emprunteur('Léa Martin', 'lea.martin@campus.fr');
$tom = new Emprunteur('Tom Durand', 'tom.durand@campus.fr');

$aujourdhui = new DateTimeImmutable('today');
$registre = new RegistrePrets();

// 3. Les demandes de prêt : [équipement, emprunteur, date de début]
$demandes = [
    [$pc1, $lea, $aujourdhui],
    [$pc1, $tom, $aujourdhui],                     // refusée : PC-01 est déjà sorti
    [$vp, $lea, $aujourdhui->modify('-5 days')],   // commencée il y a 5 jours (2 jours maxi) : en retard
    [$micro, $lea, $aujourdhui],
    [$pc2, $lea, $aujourdhui],                     // refusée : Léa a déjà 3 prêts en cours
];

$prets = [];    // les prêts acceptés (objets Pret)
$refus = [];    // les messages des demandes refusées (textes)

foreach ($demandes as [$equipement, $emprunteur, $debut]) {
    try {
        $prets[] = $registre->preter($equipement, $emprunteur, $debut);
    } catch (MateriothequeException $e) {
        $refus[] = $e->getMessage();
    }
}

// 4. L'affichage : on ferme la balise PHP, la suite est du HTML
//    dans lequel on glisse les valeurs avec de petites balises PHP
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
  <p class="date">Situation du <?= $aujourdhui->format('d/m/Y') ?></p>

  <h2>Le parc</h2>
  <table>
    <tr><th>Équipement</th><th>Durée maximale</th><th>État</th></tr>
    <?php foreach ($parc as $e): ?>
      <tr>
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

  <h2>Les prêts</h2>
  <table>
    <tr><th>Équipement</th><th>Emprunteur</th><th>Retour prévu</th><th>Statut</th></tr>
    <?php foreach ($prets as $p): ?>
      <?php $statut = $p->statut($aujourdhui); ?>
      <tr>
        <td><?= htmlspecialchars($p->getEquipement()->getLibelle()) ?></td>
        <td><?= htmlspecialchars($p->getEmprunteur()->getNom()) ?></td>
        <td><?= $p->getRetourPrevu()->format('d/m/Y') ?></td>
        <td><span class="badge <?= $statut->value ?>"><?= $statut->libelle() ?></span></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h2>Demandes refusées</h2>
  <ul class="refus">
    <?php foreach ($refus as $message): ?>
      <li><?= htmlspecialchars($message) ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
