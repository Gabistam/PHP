<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Emprunteur;
use PDO;

class EmprunteurRepository
{
    public function __construct(private PDO $pdo) {}

    /** Tous les emprunteurs, par ordre alphabétique. @return Emprunteur[] */
    public function findAll(): array
    {
        // Formule 2 : lire en triant
        $lignes = $this->pdo->query('SELECT id, nom, email FROM emprunteur ORDER BY nom')->fetchAll();
        return array_map(fn(array $l) => $this->hydrater($l), $lignes);
    }

    /** Un emprunteur par son email, ou null. */
    public function findByEmail(string $email): ?Emprunteur
    {
        // Formule 4 : chercher une ligne avec un marqueur
        $stmt = $this->pdo->prepare('SELECT id, nom, email FROM emprunteur WHERE email = :email');
        $stmt->execute(['email' => strtolower($email)]);   // les emails sont rangés en minuscules
        $ligne = $stmt->fetch();
        return $ligne ? $this->hydrater($ligne) : null;
    }

    /** Enregistre un nouvel emprunteur et lui donne son numéro. */
    public function insert(Emprunteur $e): void
    {
        // Formule 5 : ajouter une ligne (sans l'id)
        $stmt = $this->pdo->prepare('INSERT INTO emprunteur (nom, email) VALUES (:nom, :email)');
        $stmt->execute(['nom' => $e->getNom(), 'email' => $e->getEmail()]);
        $e->attribuerId((int) $this->pdo->lastInsertId());
    }

    // « Hydrater » : remplir un objet avec une ligne de la table.
    // private : seul le repository s'en sert ; écrite une fois, utilisée deux fois.
    private function hydrater(array $ligne): Emprunteur
    {
        $emprunteur = new Emprunteur($ligne['nom'], $ligne['email']);
        $emprunteur->attribuerId((int) $ligne['id']);
        return $emprunteur;
    }
}
