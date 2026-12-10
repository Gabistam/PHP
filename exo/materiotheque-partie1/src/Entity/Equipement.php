<?php
declare(strict_types=1);

namespace App\Entity;

use App\Exception\EquipementIndisponibleException;

// abstract : on ne crée jamais un « Equipement » tout court,
// seulement un Ordinateur, un Videoprojecteur ou un Micro (ses enfants)
abstract class Equipement implements Empruntable
{
    private bool $disponible = true;     // un équipement neuf est disponible

    public function __construct(
        protected readonly string $reference,   // readonly : fixée à la création, jamais modifiée
        protected string $libelle,              // protected : visible aussi dans les classes enfants
    ) {}

    // Chaque enfant DOIT dire combien de jours on peut l'emprunter
    abstract public function dureeMaxJours(): int;

    public function getReference(): string { return $this->reference; }
    public function getLibelle(): string { return $this->libelle; }
    public function estDisponible(): bool { return $this->disponible; }

    // Les enfants complètent cette description avec parent::decrire()
    public function decrire(): string
    {
        return "{$this->libelle} ({$this->reference})";
    }

    // La règle métier est DANS l'objet : on ne sort pas un équipement déjà sorti
    public function sortir(): void
    {
        if (!$this->disponible) {
            throw new EquipementIndisponibleException("{$this->reference} est déjà sorti");
        }
        $this->disponible = false;
    }

    public function rentrer(): void
    {
        $this->disponible = true;
    }
}
