<?php
declare(strict_types=1);

// Ce fichier n'a pas de classe : Composer le charge à chaque fois (rubrique "files" de composer.json).

// e() comme « échapper ». À utiliser pour TOUT texte affiché dans une vue.
// htmlspecialchars() remplace < > " ' & par des codes HTML :
// un nom qui contient <script> s'affiche comme du texte au lieu d'être exécuté.
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');   // ?? '' : null devient une chaîne vide
}
