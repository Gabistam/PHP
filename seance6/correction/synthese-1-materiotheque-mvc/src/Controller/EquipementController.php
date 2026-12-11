<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\EquipementRepository;
use App\Service\{FabriqueEquipement, ValidateurEquipement};

class EquipementController extends AbstractController
{
    // Le contrôleur reçoit le repository dont il a besoin : il ne crée pas la connexion lui-même
    public function __construct(private EquipementRepository $equipements) {}

    // GET /equipements : la liste du parc
    public function index(): void
    {
        // 1. Demander les données au modèle (des objets Equipement, aucun SQL ici)
        $liste = $this->equipements->findAll();

        // 2. Choisir la vue et lui donner les données
        $this->render('equipement/index', [
            'titre' => 'Le parc',
            'equipements' => $liste,
        ]);
    }

    // GET /equipements/{id} : la fiche d'un équipement
    public function show(int $id): void
    {
        $equipement = $this->equipements->find($id);
        if ($equipement === null) {
            $this->introuvable();
            return;
        }
        $this->render('equipement/show', [
            'titre' => $equipement->getLibelle(),
            'equipement' => $equipement,
        ]);
    }

    // GET /equipements/nouveau : le formulaire vide
    public function create(): void
    {
        $this->render('equipement/form', [
            'titre' => 'Ajouter un équipement',
            'saisie' => [],        // rien n'a encore été tapé
            'erreurs' => [],
        ]);
    }

    // POST /equipements : recevoir le formulaire d'ajout
    public function store(): void
    {
        // 1. Le formulaire vient-il bien de notre site ?
        $this->verifierCsrf();

        // 2. Lire et nettoyer la saisie
        $saisie = $this->lireSaisie();

        // 3. Valider (et vérifier que la référence n'est pas déjà prise)
        $erreurs = (new ValidateurEquipement())->valider($saisie);
        if (!isset($erreurs['reference']) && $this->equipements->findByReference($saisie['reference']) !== null) {
            $erreurs['reference'] = 'Cette référence existe déjà';
        }

        // 4a. Des erreurs : on réaffiche le formulaire, rempli, avec les messages (code 422)
        if ($erreurs !== []) {
            $this->render('equipement/form', [
                'titre' => 'Ajouter un équipement',
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ], 422);
            return;
        }

        // 4b. Tout est bon : l'objet, la base, puis la redirection (Post/Redirect/Get)
        $equipement = FabriqueEquipement::depuisSaisie($saisie);
        $this->equipements->insert($equipement);
        $this->rediriger('/equipements/' . $equipement->getId(), 'Équipement ajouté');
    }

    // Lire les champs du formulaire, sans espaces autour ; ?? '' si un champ manque
    private function lireSaisie(): array
    {
        return [
            'type' => $_POST['type'] ?? '',
            'reference' => strtoupper(trim($_POST['reference'] ?? '')),   // pc-04 devient PC-04
            'libelle' => trim($_POST['libelle'] ?? ''),
            'os' => trim($_POST['os'] ?? ''),
            'lumens' => trim($_POST['lumens'] ?? ''),
            'sans_fil' => isset($_POST['sans_fil']),   // une case non cochée n'est pas envoyée du tout
        ];
    }

    private function introuvable(): void
    {
        $this->render('erreur/404', ['titre' => 'Équipement introuvable'], 404);
    }
}
