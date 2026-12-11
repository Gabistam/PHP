<?php
declare(strict_types=1);

// Ce fichier n'a pas de classe : src/autoload.php le charge à chaque fois (avec Composer, c'était la rubrique "files").

// e() comme « échapper ». À utiliser pour TOUT texte affiché dans une vue.
// htmlspecialchars() remplace < > " ' & par des codes HTML :
// un nom qui contient <script> s'affiche comme du texte au lieu d'être exécuté.
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');   // ?? '' : null devient une chaîne vide
}

// Lit le fichier .env et range ses réglages dans $_ENV : le travail de phpdotenv, sans Composer.
// parse_ini_file() est fournie avec PHP (notion 02). Elle rend un tableau : ['DB_HOST' => '127.0.0.1', …]
// false : le fichier n'a pas de sections [ ] ; INI_SCANNER_RAW : chaque valeur est lue telle quelle.
function chargerEnv(string $fichier): void
{
    $reglages = parse_ini_file($fichier, false, INI_SCANNER_RAW);
    if ($reglages === false) {
        throw new RuntimeException("Fichier .env introuvable ou mal écrit : $fichier");
    }
    // += n'ajoute que les clés absentes : un réglage déjà défini (par le serveur) n'est pas écrasé
    $_ENV += $reglages;
}