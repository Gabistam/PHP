<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\{Equipement, Micro, Ordinateur, Videoprojecteur};

class FabriqueEquipement
{
    // Une ligne de la table equipement devient le bon objet, selon la colonne type
    public static function depuisLigne(array $l): Equipement
    {
        $e = match ($l['type']) {
            'ordinateur' => new Ordinateur($l['reference'], $l['libelle'], $l['os']),
            'videoprojecteur' => new Videoprojecteur($l['reference'], $l['libelle'], (int) $l['lumens']),
            'micro' => new Micro($l['reference'], $l['libelle'], (bool) $l['sans_fil']),
        };
        $e->attribuerId((int) $l['id']);   // l'objet retient son numéro en base
        if (!$l['disponible']) {
            $e->sortir();                  // un équipement sorti en base est sorti en PHP
        }
        return $e;
    }
}
