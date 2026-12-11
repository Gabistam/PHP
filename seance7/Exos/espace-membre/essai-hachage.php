<?php
declare(strict_types=1);

/*
 * essai-hachage.php (étape 2) : voir de ses yeux ce que font password_hash() et password_verify().
 * Il se lance dans le terminal, depuis le dossier espace-membre/ :   php essai-hachage.php
 * Un fichier d'essai : il n'est pas dans public/, le navigateur ne peut pas l'ouvrir.
 */

$mdp = 'cheval-agrafe-12';

// password_hash() calcule un « hachage » : une empreinte du mot de passe.
// On ne peut PAS revenir en arrière : impossible de retrouver le mot de passe à partir du hachage.
// PASSWORD_DEFAULT : l'algorithme conseillé par PHP (bcrypt aujourd'hui), qui pourra changer.
$hachage1 = password_hash($mdp, PASSWORD_DEFAULT);
$hachage2 = password_hash($mdp, PASSWORD_DEFAULT);
$hachage3 = password_hash($mdp, PASSWORD_DEFAULT);

// Un hachage se lit ainsi : $2y$ l'algorithme (bcrypt), 12$ le coût, puis le sel et le résultat
echo "Hachage 1 : $hachage1" . PHP_EOL;
echo "Hachage 2 : $hachage2" . PHP_EOL;
echo "Hachage 3 : $hachage3" . PHP_EOL;

// Deux hachages différents pour le même mot de passe : chacun contient un « sel » tiré au hasard.
// Deux membres qui ont le même mot de passe n'ont donc pas le même hachage dans la base.
echo 'Identiques ? ' . ($hachage1 === $hachage2 ? 'oui' : 'non') . PHP_EOL;

// password_verify() refait le calcul avec le sel rangé dans le hachage, puis compare les résultats
echo 'Bon mot de passe : ' . (password_verify('cheval-agrafe-12', $hachage1) ? 'accepté' : 'refusé') . PHP_EOL;
echo 'Une majuscule de trop : ' . (password_verify('Cheval-agrafe-12', $hachage1) ? 'accepté' : 'refusé') . PHP_EOL;

// Le calcul est volontairement LENT : quelques dixièmes de seconde, rien de gênant pour un visiteur.
// Mais un pirate qui a volé la base ne peut essayer que quelques milliers de mots de passe par seconde.
// microtime(true) : l'heure actuelle, en secondes, avec les décimales.
$debut = microtime(true);
password_hash($mdp, PASSWORD_DEFAULT);
echo 'Durée d’un hachage : ' . round((microtime(true) - $debut) * 1000) . ' ms' . PHP_EOL;

// md5(), lui, ne convient pas : sans sel (toujours le même résultat) et très rapide,
// il laisse un pirate essayer des milliards de mots de passe par seconde.
echo 'md5, toujours le même : ' . md5($mdp) . PHP_EOL;