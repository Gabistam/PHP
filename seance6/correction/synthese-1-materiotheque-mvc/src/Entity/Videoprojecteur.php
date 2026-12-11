<?php
declare(strict_types=1);

namespace App\Entity;

class Videoprojecteur extends Equipement
{
    public function __construct(string $reference, string $libelle, private int $lumens)
    {
        parent::__construct($reference, $libelle);
    }

    public function dureeMaxJours(): int { return 2; }
    public function type(): string { return 'videoprojecteur'; }
    public function caracteristiques(): array { return ['lumens' => $this->lumens]; }
    public function decrire(): string { return parent::decrire() . " · {$this->lumens} lm"; }
}
