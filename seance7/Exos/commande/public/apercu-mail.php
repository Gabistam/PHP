<?php
declare(strict_types=1);

/*
 * public/apercu-mail.php (étape 3) : le modèle du mail, affiché comme une simple page web.
 * Plus rapide que d'envoyer un mail à chaque retouche : on règle, on actualise (F5).
 */

require __DIR__ . '/../inc/outils.php';   // e(), utilisée par le modèle
require __DIR__ . '/../inc/carte.php';    // euros(), lignesCommande()

// Une commande d'essai, écrite à la main : le formulaire viendra à l'étape 5.
// 2 sandwichs et 1 cookie : les quantités à 0 ne donnent pas de ligne.
$lignes = lignesCommande(['sandwich' => 2, 'salade' => 0, 'cookie' => 1, 'jus' => 0]);
$commande = [
    'numero' => 42,
    'prenom' => 'Lina',
    'creneau' => '12:15',
    'lignes' => $lignes,
    // array_column() extrait la colonne sousTotal de chaque ligne : [900, 180] ;
    // array_sum() en fait la somme : 1080 centimes, soit 10,80 €
    'total' => array_sum(array_column($lignes, 'sousTotal')),
];

// Le modèle « affiche » le mail : ici, sans capture, il part directement vers le navigateur
require __DIR__ . '/../inc/modele-mail-commande.php';