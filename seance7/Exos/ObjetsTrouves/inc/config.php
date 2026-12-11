<?php
// strict_types : PHP refuse les types incohérents (un texte là où une fonction attend un entier…)
declare(strict_types=1);

/*
 * inc/config.php : chargé en premier par chaque page (require), il prépare ce qui est commun :
 *   - la session, e() et le jeton CSRF (outils.php, notion 01) ;
 *   - $env : les réglages lus dans le fichier .env ;
 *   - $pdo : la connexion à la base, ouverte une seule fois.
 */

// __DIR__ : le dossier de CE fichier (inc/). Le chemin reste juste, quelle que soit la page qui l'inclut.
require __DIR__ . '/outils.php';

// 1. Lire le .env, rangé à la racine du projet.
//    dirname(__DIR__) remonte d'un dossier : de inc/ à la racine.
//    parse_ini_file() est fournie avec PHP : pas besoin de Composer. Elle rend un tableau :
//      ['DB_HOST' => '127.0.0.1', 'DB_PORT' => '3306', 'DB_NAME' => 'atelier', …]
//    false : ce fichier n'a pas de sections [ ].
//    INI_SCANNER_RAW : chaque valeur est lue telle quelle (un mot de passe avec ! ou ( ne casse rien).
$env = parse_ini_file(dirname(__DIR__) . '/.env', false, INI_SCANNER_RAW);

// false : le fichier est absent, ou une ligne n'a pas pu être comprise.
// throw arrête le script avec ce message (une « exception ») : inutile d'aller plus loin sans réglages.
if ($env === false) {
    throw new RuntimeException('Fichier .env introuvable ou mal écrit : copiez .env.example en .env, puis remplissez-le');
}

// 2. Vérifier que les cinq clés sont là. Mieux vaut s'arrêter tout de suite, avec un message clair,
//    qu'obtenir plus loin une erreur obscure de MySQL.
foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $cle) {
    // isset() : la clé existe-t-elle dans le tableau ? (une valeur vide, comme DB_PASS=, compte)
    if (!isset($env[$cle])) {
        throw new RuntimeException("La clé $cle manque dans le fichier .env");
    }
}

// 3. Ouvrir la connexion à MySQL.
//    Le DSN dit où trouver la base : mysql:host=127.0.0.1;port=3306;dbname=atelier;charset=utf8mb4
//    sprintf() remplace chaque %s par la valeur suivante, dans l'ordre.
$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'], $env['DB_PORT'], $env['DB_NAME']);
$pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // une erreur SQL arrête le script, avec son message
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // chaque ligne lue : ['description' => …, 'lieu' => …]
]);
