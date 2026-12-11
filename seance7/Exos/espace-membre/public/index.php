<?php
declare(strict_types=1);

/*
 * public/index.php (étape 5) : l'accueil n'affiche rien, il envoie chaque visiteur au bon endroit.
 */

require __DIR__ . '/../inc/outils.php';   // la session
require __DIR__ . '/../inc/auth.php';     // membreConnecte()

// Connecté : son espace ; sinon : la page de connexion.
// condition ? valeur si vrai : valeur si faux (l'opérateur « ternaire »)
header('Location: ' . (membreConnecte() !== null ? '/espace.php' : '/connexion.php'));
exit;