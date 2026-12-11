<?php
declare(strict_types=1);

namespace App\Entity;

use App\Exception\EquipementIndisponibleException;
use InvalidArgumentException;
use LogicException;

abstract class Equipement implements Empruntable
{
    private ?int $id = null;             // NOUVEAU : le numéro en base, null tant que l'objet n'y est pas
    private bool $disponible = true;

    public function __construct(
        protected readonly string $reference,
        protected string $libelle,
    ) {}

    abstract public function dureeMaxJours(): int;
    abstract public function type(): string;             // NOUVEAU : la valeur de la colonne type
    abstract public function caracteristiques(): array;  // NOUVEAU : les colonnes propres à l'enfant

    public function getId(): ?int { return $this->id; }  // NOUVEAU

    // NOUVEAU : le repository donne son numéro à l'objet, une seule fois
    public function attribuerId(int $id): void
    {
        if ($this->id !== null) {
            throw new LogicException("{$this->reference} a déjà l'identifiant {$this->id}");
        }
        $this->id = $id;
    }

    // NOUVEAU : changer le libellé, mais jamais pour une chaîne vide (servira en séance 7)
    public function renommer(string $libelle): void
    {
        if (trim($libelle) === '') {
            throw new InvalidArgumentException('Le libellé ne peut pas être vide');
        }
        $this->libelle = $libelle;
    }

    public function getReference(): string { return $this->reference; }
    public function getLibelle(): string { return $this->libelle; }
    public function estDisponible(): bool { return $this->disponible; }

    public function decrire(): string
    {
        return "{$this->libelle} ({$this->reference})";
    }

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
