<?php
declare(strict_types=1);

/*
 * test-connexion.php : vérifier le .env et la connexion AVANT d'écrire la moindre page.
 * Il se lance dans le terminal, depuis le dossier commande/ :   php test-connexion.php
 */

// config.php lit le .env et ouvre la connexion : il crée les variables $env et $pdo.
// Si quelque chose ne va pas (fichier absent, clé manquante, MySQL injoignable…),
// le script s'arrête ici, avec un message qui dit quoi corriger.
// __DIR__ : le dossier de CE fichier ; le chemin reste juste, d'où que l'on lance le script.
require __DIR__ . '/inc/config.php';

// Une petite requête pour prouver que la base répond : compter les lignes de la table commande.
// fetchColumn() renvoie directement la seule valeur du résultat : ici, le nombre.
$nombre = $pdo->query('SELECT COUNT(*) FROM commande')->fetchColumn();

// PHP_EOL : un retour à la ligne, pour que le terminal reprenne proprement à la ligne suivante
echo "Connexion réussie à {$env['DB_NAME']} : $nombre commande(s) dans la table commande" . PHP_EOL;