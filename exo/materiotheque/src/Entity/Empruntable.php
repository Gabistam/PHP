<?php
declare(strict_types=1);

namespace App\Entity;

// Une interface est un contrat : toute classe qui « implements Empruntable »
// DOIT écrire ces trois méthodes. Elle ne contient aucun code.
interface Empruntable
{
    public function estDisponible(): bool;
    public function dureeMaxJours(): int;
    public function decrire(): string;
}
