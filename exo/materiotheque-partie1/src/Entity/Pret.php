<?php
declare(strict_types=1);

namespace App\Entity;

use App\Enum\StatutPret;
use DateTimeImmutable;
use LogicException;

class Pret
{
    private ?DateTimeImmutable $rendLe = null;   // ?  : une date OU null (pas encore rendu)

    // Un prêt relie un équipement et un emprunteur (composition, séance 2)
    public function __construct(
        private readonly Equipement $equipement,
        private readonly Emprunteur $emprunteur,
        private readonly DateTimeImmutable $retourPrevu,
    ) {
        $equipement->sortir();   // créer le prêt sort l'équipement (exception s'il est déjà sorti)
    }

    public function getEquipement(): Equipement { return $this->equipement; }
    public function getEmprunteur(): Emprunteur { return $this->emprunteur; }
    public function getRetourPrevu(): DateTimeImmutable { return $this->retourPrevu; }
    public function estCloture(): bool { return $this->rendLe !== null; }

    public function estEnRetard(DateTimeImmutable $aujourdhui): bool
    {
        return !$this->estCloture() && $aujourdhui > $this->retourPrevu;
    }

    // Le statut se calcule à partir des dates : il ne peut pas être faux
    public function statut(DateTimeImmutable $aujourdhui): StatutPret
    {
        if ($this->estCloture()) {
            return StatutPret::Rendu;
        }
        return $this->estEnRetard($aujourdhui) ? StatutPret::EnRetard : StatutPret::EnCours;
    }

    public function cloturer(DateTimeImmutable $le): void
    {
        if ($this->estCloture()) {
            throw new LogicException('Ce prêt est déjà clôturé');
        }
        $this->rendLe = $le;
        $this->equipement->rentrer();    // rendre le prêt rentre l'équipement
    }
}
