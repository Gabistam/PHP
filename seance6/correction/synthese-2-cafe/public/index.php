<?php
declare(strict_types=1);

// En haut : le PHP qui prépare les données de la page
require __DIR__ . '/../inc/config.php';

$titre = 'Accueil';
$boissons = ['Expresso' => 1.8, 'Cappuccino' => 3.2, 'Thé vert' => 2.5, 'Chocolat chaud' => 3.0];
$ouvert = (int) date('G') >= 8 && (int) date('G') < 19;    // date('G') : l'heure, de 0 à 23
?>
<?php require __DIR__ . '/../inc/entete.php'; ?>

<h1>Bienvenue !</h1>
<p class="etat"><?= $ouvert ? 'Ouvert en ce moment' : 'Fermé : ouverture à 8 h' ?></p>

<h2>La carte</h2>
<table>
  <?php foreach ($boissons as $nom => $prix): ?>
    <tr>
      <td><?= $nom ?></td>
      <td><?= number_format($prix, 2, ',', ' ') ?> €</td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a class="bouton" href="contact.php">Réserver ou poser une question</a></p>

<?php require __DIR__ . '/../inc/pied.php'; ?>
