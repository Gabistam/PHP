<?php
declare(strict_types=1);

namespace App\Exception;

// Lancée quand un emprunteur a déjà le nombre maximal de prêts en cours
class LimitePretsAtteinteException extends MateriothequeException
{
    // Le message est fabriqué ici : celui qui lance l'exception donne juste le nom et la limite
    public function __construct(string $nomEmprunteur, int $limite)
    {
        parent::__construct("$nomEmprunteur a déjà $limite prêts en cours");
    }
}
