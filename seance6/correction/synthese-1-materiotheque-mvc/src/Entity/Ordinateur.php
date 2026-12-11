<?php
declare(strict_types=1);

namespace App\Entity;

// extends : Ordinateur hérite de tout ce qu'a Equipement
class Ordinateur extends Equipement
{
    public function __construct(string $reference, string $libelle, private string $os)
    {
        parent::__construct($reference, $libelle);   // le parent range la référence et le libellé
    }

    public function dureeMaxJours(): int { return 14; }
    public function type(): string { return 'ordinateur'; }
    public function caracteristiques(): array { return ['os' => $this->os]; }

    // On reprend la description du parent et on ajoute le système
    public function decrire(): string { return parent::decrire() . " · {$this->os}"; }
}
