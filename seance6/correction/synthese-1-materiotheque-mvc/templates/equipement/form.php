<?php
// Le formulaire d'ajout. Variables : $saisie (ce qui a été tapé ; vide au départ),
// $erreurs (un message par champ refusé), $csrf (le jeton, donné par render())
?>
<p><a href="/equipements">← Retour au parc</a></p>
<h1>Ajouter un équipement</h1>

<?php if ($erreurs !== []): ?>
  <p class="alerte">Le formulaire contient des erreurs : corrigez les champs signalés.</p>
<?php endif; ?>

<form method="post" action="/equipements" class="formulaire">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

  <label for="type">Type</label>
  <select id="type" name="type">
    <option value="">Choisir…</option>
    <option value="ordinateur" <?= ($saisie['type'] ?? '') === 'ordinateur' ? 'selected' : '' ?>>Ordinateur</option>
    <option value="videoprojecteur" <?= ($saisie['type'] ?? '') === 'videoprojecteur' ? 'selected' : '' ?>>Vidéoprojecteur</option>
    <option value="micro" <?= ($saisie['type'] ?? '') === 'micro' ? 'selected' : '' ?>>Micro</option>
  </select>
  <?php if (isset($erreurs['type'])): ?><p class="erreur"><?= e($erreurs['type']) ?></p><?php endif; ?>

  <label for="reference">Référence (ex. PC-04)</label>
  <input id="reference" name="reference" value="<?= e($saisie['reference'] ?? '') ?>">
  <?php if (isset($erreurs['reference'])): ?><p class="erreur"><?= e($erreurs['reference']) ?></p><?php endif; ?>

  <label for="libelle">Libellé</label>
  <input id="libelle" name="libelle" value="<?= e($saisie['libelle'] ?? '') ?>">
  <?php if (isset($erreurs['libelle'])): ?><p class="erreur"><?= e($erreurs['libelle']) ?></p><?php endif; ?>

  <fieldset>
    <legend>Selon le type, remplissez UN de ces champs</legend>

    <label for="os">Ordinateur : système</label>
    <input id="os" name="os" value="<?= e($saisie['os'] ?? '') ?>">
    <?php if (isset($erreurs['os'])): ?><p class="erreur"><?= e($erreurs['os']) ?></p><?php endif; ?>

    <label for="lumens">Vidéoprojecteur : luminosité (lumens)</label>
    <input id="lumens" name="lumens" value="<?= e($saisie['lumens'] ?? '') ?>">
    <?php if (isset($erreurs['lumens'])): ?><p class="erreur"><?= e($erreurs['lumens']) ?></p><?php endif; ?>

    <label><input type="checkbox" name="sans_fil" <?= !empty($saisie['sans_fil']) ? 'checked' : '' ?>> Micro : sans fil</label>
  </fieldset>

  <button>Ajouter</button>
</form>
