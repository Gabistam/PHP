<?php
// Le layout : le squelette commun à toutes les pages.
// Il reçoit $titre (le titre de la page) et $contenu (le HTML de la vue, déjà fabriqué),
// et $flash : un message à afficher une fois (ou null).
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= e($titre ?? 'Accueil') ?> · Matériothèque</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <header class="entete">
    <a class="logo" href="/">Matériothèque</a>
    <nav>
      <a href="/equipements">Le parc</a>
      <a href="/equipements/nouveau">Ajouter</a>
    </nav>
  </header>
  <main>
    <?php if ($flash !== null): ?>
      <p class="flash" role="status"><?= e($flash) ?></p>
    <?php endif; ?>
    <?= $contenu ?>
  </main>
</body>
</html>
