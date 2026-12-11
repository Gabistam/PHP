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

    // NOUVEAU : une saisie de formulaire DÉJÀ VALIDÉE devient le bon objet
    public static function depuisSaisie(array $s): Equipement
    {
        return match ($s['type']) {
            'ordinateur' => new Ordinateur($s['reference'], $s['libelle'], $s['os']),
            'videoprojecteur' => new Videoprojecteur($s['reference'], $s['libelle'], (int) $s['lumens']),
            'micro' => new Micro($s['reference'], $s['libelle'], $s['sans_fil']),
        };
    }
}
