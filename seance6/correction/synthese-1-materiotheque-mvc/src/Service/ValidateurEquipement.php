<?php
declare(strict_types=1);

namespace App\Service;

// Vérifie la saisie du formulaire d'ajout. Renvoie un message d'erreur par champ refusé
// (tableau vide = tout est bon). Le formulaire du navigateur peut être contourné :
// c'est ici, sur le serveur, que l'on décide.
class ValidateurEquipement
{
    public const TYPES = ['ordinateur', 'videoprojecteur', 'micro'];

    public function valider(array $saisie): array
    {
        $erreurs = [];

        // Le type : une valeur de la liste, rien d'autre
        if (!in_array($saisie['type'], self::TYPES, true)) {
            $erreurs['type'] = 'Choisissez un type dans la liste';
        }

        // La référence : 2 ou 3 lettres majuscules, un tiret, 2 chiffres (PC-04, MIC-12)
        // ^ et $ : toute la saisie doit respecter le format, pas seulement un morceau
        if (!preg_match('/^[A-Z]{2,3}-\d{2}$/', $saisie['reference'])) {
            $erreurs['reference'] = 'Format attendu : 2 ou 3 lettres, un tiret, 2 chiffres (ex. PC-04)';
        }

        // Le libellé : obligatoire, 100 caractères au plus (la taille de la colonne)
        if ($saisie['libelle'] === '') {
            $erreurs['libelle'] = 'Le libellé est obligatoire';
        } elseif (mb_strlen($saisie['libelle']) > 100) {
            $erreurs['libelle'] = 'Le libellé dépasse 100 caractères';
        }

        // Le champ propre à chaque type
        if ($saisie['type'] === 'ordinateur' && $saisie['os'] === '') {
            $erreurs['os'] = 'Indiquez le système de l’ordinateur';
        }
        if ($saisie['type'] === 'videoprojecteur') {
            // filter_var renvoie le nombre si la saisie est un entier entre 100 et 20000, sinon false
            $lumens = filter_var($saisie['lumens'], FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 100, 'max_range' => 20000]]);
            if ($lumens === false) {
                $erreurs['lumens'] = 'La luminosité est un nombre entier entre 100 et 20000';
            }
        }

        return $erreurs;
    }
}
