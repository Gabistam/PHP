<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    // Toutes les routes, rangées par méthode HTTP :
    // ['GET' => ['/equipements' => [EquipementController::class, 'index'], …], 'POST' => […]]
    private array $routes = [];

    // Enregistrer une route GET : afficher une page
    public function get(string $chemin, array $action): void
    {
        $this->routes['GET'][$chemin] = $action;
    }

    // Enregistrer une route POST : recevoir un formulaire (séance 7)
    public function post(string $chemin, array $action): void
    {
        $this->routes['POST'][$chemin] = $action;
    }

    /**
     * Chercher la route qui correspond à la requête et appeler la bonne méthode du bon contrôleur.
     * $fabrique : une fonction qui sait créer un contrôleur à partir du nom de sa classe.
     * Renvoie true si une route a répondu, false sinon (le front controller affichera alors une 404).
     */
    public function dispatch(string $methode, string $uri, callable $fabrique): bool
    {
        // 1. Garder seulement le chemin : « /equipements?tri=libelle » devient « /equipements »
        $chemin = parse_url($uri, PHP_URL_PATH);

        // 2. Essayer, une par une, les routes de cette méthode (GET ou POST)
        foreach ($this->routes[$methode] ?? [] as $modele => $action) {
            // {id} veut dire « un nombre » : « /equipements/{id} » devient le motif #^/equipements/(\d+)$#
            // (\d+ = un ou plusieurs chiffres ; ^ et $ = le chemin entier, pas un morceau)
            $motif = '#^' . str_replace('{id}', '(\d+)', $modele) . '$#';

            if (preg_match($motif, $chemin, $morceaux)) {
                // $morceaux[0] = le chemin entier ; $morceaux[1] = le nombre trouvé à la place de {id}
                $parametres = array_map('intval', array_slice($morceaux, 1));   // « 12 » devient 12

                [$classe, $methodeControleur] = $action;          // ex. EquipementController::class, 'show'
                $controleur = $fabrique($classe);                 // ex. new EquipementController(…)
                $controleur->$methodeControleur(...$parametres);  // ex. $controleur->show(12)
                return true;
            }
        }

        return false;   // 3. aucune route ne correspond
    }
}
