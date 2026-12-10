<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Emprunteur;
use App\Entity\Equipement;
use App\Entity\Pret;
use App\Exception\LimitePretsAtteinteException;
use DateTimeImmutable;

// Le registre garde la liste des prêts et applique la règle « 3 prêts maximum »
class RegistrePrets
{
    public const MAX_EN_COURS = 3;       // une constante : la même valeur pour tout le monde

    /** @var Pret[] */
    private array $prets = [];

    // Combien de prêts non rendus pour cet emprunteur ?
    public function nbEnCours(Emprunteur $emprunteur): int
    {
        return count(array_filter(
            $this->prets,
            fn(Pret $p) => $p->getEmprunteur() === $emprunteur && !$p->estCloture(),
        ));
    }

    public function preter(Equipement $e, Emprunteur $emp, DateTimeImmutable $debut): Pret
    {
        if ($this->nbEnCours($emp) >= self::MAX_EN_COURS) {
            throw new LimitePretsAtteinteException($emp->getNom(), self::MAX_EN_COURS);
        }
        // Date de retour = début + durée maximale de CET équipement (14, 2 ou 3 jours)
        $pret = new Pret($e, $emp, $debut->modify('+' . $e->dureeMaxJours() . ' days'));
        $this->prets[] = $pret;
        return $pret;
    }
}
