<?php
declare(strict_types=1);

namespace App\Enum;

// Une enum : la liste FERMÉE des statuts possibles d'un prêt (pas de faute de frappe possible)
enum StatutPret: string
{
    case EnCours = 'en_cours';
    case Rendu = 'rendu';
    case EnRetard = 'en_retard';

    // Le texte à afficher à l'écran pour chaque statut
    public function libelle(): string
    {
        return match ($this) {
            self::EnCours => 'En cours',
            self::Rendu => 'Rendu',
            self::EnRetard => 'En retard',
        };
    }
}
