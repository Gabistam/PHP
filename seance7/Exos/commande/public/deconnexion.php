<?php
declare(strict_types=1);

/*
 * public/deconnexion.php (étape 4) : se déconnecter, puis revenir à la page de connexion.
 * La même qu'en notion 03. Elle n'affiche rien : elle est appelée par le bouton « Se déconnecter »
 * du formulaire de commande (un formulaire POST).
 */

// Pas besoin de la base ici : outils.php suffit (la session, verifierCsrf())
require __DIR__ . '/../inc/outils.php';
require __DIR__ . '/../inc/auth.php';     // deconnecter()

// Le jeton : seul le bouton de NOS pages peut déconnecter.
// Ouverte par un lien (en GET, sans jeton), la page répond 403 « Requête refusée ».
verifierCsrf();

deconnecter();   // la session est vidée, et son identifiant changé

// La nouvelle session, toute vide, peut porter le message « flash »
$_SESSION['flash'] = 'Vous êtes déconnecté';
header('Location: /connexion.php');
exit;