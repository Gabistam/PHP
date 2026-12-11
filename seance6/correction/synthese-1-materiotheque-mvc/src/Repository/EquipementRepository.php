<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Equipement;
use App\Service\FabriqueEquipement;
use PDO;

class EquipementRepository
{
    // Le Repository range TOUTES les phrases SQL de la table equipement.
    // Le reste du code ne parle qu'en objets : findAll() renvoie des Equipement, pas des lignes.

    // Les colonnes autorisées pour le tri (voir findAllTries)
    private const TRIS = ['libelle', 'reference', 'type'];

    // Le repository reçoit la connexion PDO : il ne la crée pas lui-même
    public function __construct(private PDO $pdo) {}

    /** Tous les équipements, triés par référence. @return Equipement[] */
    public function findAll(): array
    {
        // Formule 2 : aucune valeur ne vient de l'extérieur, query() suffit
        $lignes = $this->pdo->query('SELECT * FROM equipement ORDER BY reference')->fetchAll();

        // array_map applique la fabrique à chaque ligne : un tableau de lignes devient un tableau d'objets
        return array_map(fn(array $l) => FabriqueEquipement::depuisLigne($l), $lignes);
    }

    /** Un équipement par son id, ou null. */
    public function find(int $id): ?Equipement
    {
        // Formule 4, en trois temps : préparer la phrase avec un marqueur...
        $stmt = $this->pdo->prepare('SELECT * FROM equipement WHERE id = :id');
        // ... l'exécuter en donnant la valeur du marqueur...
        $stmt->execute(['id' => $id]);
        // ... puis lire la ligne trouvée (false si aucune)
        $ligne = $stmt->fetch();
        return $ligne ? FabriqueEquipement::depuisLigne($ligne) : null;
    }

    /** Un équipement par sa référence (PC-01…), ou null s'il n'existe pas. */
    public function findByReference(string $reference): ?Equipement
    {
        // La même formule 4 que find(), sur la colonne reference
        $stmt = $this->pdo->prepare('SELECT * FROM equipement WHERE reference = :reference');
        $stmt->execute(['reference' => $reference]);
        $ligne = $stmt->fetch();
        return $ligne ? FabriqueEquipement::depuisLigne($ligne) : null;
    }

    /** Enregistre un nouvel équipement, quel que soit son type. */
    public function insert(Equipement $e): void
    {
        // Formule 5 : un marqueur par colonne ; jamais l'id, c'est la base qui le choisit
        $stmt = $this->pdo->prepare(
            'INSERT INTO equipement (type, reference, libelle, disponible, os, lumens, sans_fil)
             VALUES (:type, :reference, :libelle, :disponible, :os, :lumens, :sans_fil)'
        );
        // Les trois colonnes propres aux types sont vides par défaut,
        // puis caracteristiques() remplit celle de l'objet (os, lumens ou sans_fil)
        $valeurs = array_merge(
            ['os' => null, 'lumens' => null, 'sans_fil' => null],
            $e->caracteristiques(),
            [
                'type' => $e->type(),
                'reference' => $e->getReference(),
                'libelle' => $e->getLibelle(),
                'disponible' => (int) $e->estDisponible(),
            ],
        );
        $stmt->execute($valeurs);
        $e->attribuerId((int) $this->pdo->lastInsertId());   // le numéro choisi par la base
    }

    /** Enregistre le libellé et la disponibilité d'un équipement déjà en base. */
    public function update(Equipement $e): void
    {
        // Formule 6 : SANS le WHERE, tous les équipements seraient modifiés
        $stmt = $this->pdo->prepare(
            'UPDATE equipement SET libelle = :libelle, disponible = :disponible WHERE id = :id'
        );
        $stmt->execute([
            'libelle' => $e->getLibelle(),
            'disponible' => (int) $e->estDisponible(),   // true devient 1, false devient 0
            'id' => $e->getId(),
        ]);
    }

    /** Supprime un équipement ; renvoie true si une ligne a été supprimée. */
    public function delete(int $id): bool
    {
        // Formule 7 : SANS le WHERE, toute la table serait vidée
        $stmt = $this->pdo->prepare('DELETE FROM equipement WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }

    /**
     * Tous les équipements, triés selon le choix de l'utilisateur (séance 6).
     * Un nom de colonne ne peut pas passer par un marqueur : on le compare à une liste
     * de valeurs autorisées (liste blanche). Ainsi, seule une valeur écrite par nous
     * entre dans la phrase SQL.
     * @return Equipement[]
     */
    public function findAllTries(string $tri = 'libelle', string $sens = 'ASC'): array
    {
        if (!in_array($tri, self::TRIS, true)) {
            $tri = 'libelle';
        }
        $sens = strtoupper($sens) === 'DESC' ? 'DESC' : 'ASC';
        $lignes = $this->pdo->query("SELECT * FROM equipement ORDER BY $tri $sens")->fetchAll();
        return array_map(fn(array $l) => FabriqueEquipement::depuisLigne($l), $lignes);
    }
}
