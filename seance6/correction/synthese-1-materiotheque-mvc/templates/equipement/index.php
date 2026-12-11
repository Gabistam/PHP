<?php
// La liste du parc. Variables reçues du contrôleur : $equipements (des objets Equipement)
?>
<h1>Le parc</h1>
<p><?= count($equipements) ?> équipements · <a href="/equipements/nouveau">Ajouter un équipement</a></p>

<table>
  <tr><th>Référence</th><th>Équipement</th><th>État</th></tr>
  <?php foreach ($equipements as $equipement): ?>
    <tr>
      <td><?= e($equipement->getReference()) ?></td>
      <td><a href="/equipements/<?= $equipement->getId() ?>"><?= e($equipement->getLibelle()) ?></a></td>
      <td>
        <?php if ($equipement->estDisponible()): ?>
          <span class="badge disponible">Disponible</span>
        <?php else: ?>
          <span class="badge sorti">Sorti</span>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
