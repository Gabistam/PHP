<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Pret;
use PDO;
use Throwable;

class PretRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Enregistre un prêt : une ligne dans pret ET l'équipement passé à « sorti ».
     * Les deux écritures doivent réussir ensemble ou pas du tout : c'est une transaction.
     * Si la seconde échoue, rollBack() annule la première.
     */
    public function enregistrer(Pret $pret): void
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO pret (equipement_id, emprunteur_id, retour_prevu)
                 VALUES (:equipement, :emprunteur, :retour)'
            );
            $stmt->execute([
                'equipement' => $pret->getEquipement()->getId(),
                'emprunteur' => $pret->getEmprunteur()->getId(),
                'retour' => $pret->getRetourPrevu()->format('Y-m-d'),   // le format d'une colonne DATE
            ]);

            $maj = $this->pdo->prepare('UPDATE equipement SET disponible = 0 WHERE id = :id');
            $maj->execute(['id' => $pret->getEquipement()->getId()]);

            $this->pdo->commit();       // les deux écritures deviennent définitives
        } catch (Throwable $e) {
            $this->pdo->rollBack();     // rien n'est écrit
            throw $e;                   // et l'erreur continue de remonter
        }
    }
}
