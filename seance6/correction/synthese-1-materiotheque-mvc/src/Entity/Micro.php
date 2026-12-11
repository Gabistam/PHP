<?php
declare(strict_types=1);

namespace App\Entity;

class Micro extends Equipement
{
    public function __construct(string $reference, string $libelle, private bool $sansFil)
    {
        parent::__construct($reference, $libelle);
    }

    public function dureeMaxJours(): int { return 3; }
    public function type(): string { return 'micro'; }
    public function caracteristiques(): array { return ['sans_fil' => (int) $this->sansFil]; }
    public function estSansFil(): bool { return $this->sansFil; }

    public function decrire(): string
    {
        // L'opérateur ternaire : condition ? valeur si vrai : valeur si faux
        return parent::decrire() . ' · ' . ($this->sansFil ? 'sans fil' : 'filaire');
    }
}
