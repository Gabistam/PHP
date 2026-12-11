<?php
declare(strict_types=1);

/*
 * inc/carte.php : la carte de la cafétéria et deux fonctions de calcul.
 * Les prix sont ici, sur le serveur : le formulaire envoie seulement des QUANTITÉS.
 * Un prix envoyé par le navigateur pourrait être modifié (avec l'inspecteur) : on ne le lit jamais.
 */

// La carte : pour chaque article, une clé courte (sandwich…), son libellé et son prix.
// Les prix sont en centimes, des entiers : 450 pour 4,50 €. Un nombre à virgule comme 0,1
// n'est pas stocké exactement par l'ordinateur, et les petites erreurs d'arrondi s'accumulent.
const CARTE = [
    'sandwich' => ['libelle' => 'Sandwich jambon-beurre', 'prix' => 450],
    'salade' => ['libelle' => 'Salade César', 'prix' => 620],
    'cookie' => ['libelle' => 'Cookie chocolat', 'prix' => 180],
    'jus' => ['libelle' => 'Jus de pomme', 'prix' => 200],
];

// Les heures de retrait proposées, et la quantité maximale par article
const CRENEAUX = ['12:00', '12:15', '12:30', '12:45', '13:00'];
const QUANTITE_MAX = 5;

/**
 * 1080 → « 10,80 € »
 * number_format(nombre, 2 décimales, virgule, espace pour les milliers) : 123456 → « 1 234,56 € »
 */
function euros(int $centimes): string
{
    return number_format($centimes / 100, 2, ',', ' ') . ' €';
}

/**
 * Les lignes de la commande, à partir des quantités : ['sandwich' => 2, 'salade' => 0, …]
 *
 * Renvoie un tableau de lignes, une par article commandé (les quantités à 0 sont ignorées) :
 *   [['libelle' => 'Sandwich jambon-beurre', 'quantite' => 2, 'sousTotal' => 900], …]
 */
function lignesCommande(array $quantites): array
{
    $lignes = [];
    // $cle : 'sandwich', 'salade'… ; $quantite : le nombre commandé
    foreach ($quantites as $cle => $quantite) {
        if ($quantite > 0) {
            $article = CARTE[$cle];   // le libellé et le prix, lus dans la carte
            // $lignes[] = … : ajouter un élément à la fin du tableau
            $lignes[] = [
                'libelle' => $article['libelle'],
                'quantite' => $quantite,
                'sousTotal' => $quantite * $article['prix'],   // le prix vient de la CARTE
            ];
        }
    }
    return $lignes;
}