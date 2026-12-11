<?php
// La fiche d'un équipement. Variable reçue : $equipement (un objet Equipement)
?>
<p><a href="/equipements">← Retour au parc</a></p>
<h1><?= e($equipement->getLibelle()) ?></h1>

<dl class="fiche">
  <dt>Référence</dt>      <dd><?= e($equipement->getReference()) ?></dd>
  <dt>Type</dt>           <dd><?= e($equipement->type()) ?></dd>
  <dt>Durée maximale</dt> <dd><?= $equipement->dureeMaxJours() ?> jours</dd>
  <dt>État</dt>           <dd><?= $equipement->estDisponible() ? 'Disponible' : 'Sorti' ?></dd>
</dl>
