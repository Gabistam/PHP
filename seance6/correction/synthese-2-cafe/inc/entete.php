<?php
// Le haut de toutes les pages. Variable attendue : $titre
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre) ?> · <?= CAFE_NOM ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="entete">
    <a class="logo" href="index.php"><?= CAFE_NOM ?></a>
    <nav>
      <a href="index.php">Accueil</a>
      <a href="contact.php">Nous écrire</a>
    </nav>
  </header>
  <main>
