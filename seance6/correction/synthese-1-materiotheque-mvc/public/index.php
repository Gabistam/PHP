<?php
declare(strict_types=1);

// Le front controller : TOUTES les requêtes du site arrivent dans ce fichier.

// La session : elle garde le message « flash » et le jeton anti-CSRF d'une page à l'autre.
// httponly : le cookie n'est pas lisible en JavaScript ; Lax : il n'est pas envoyé par les formulaires d'autres sites.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

require __DIR__ . '/../vendor/autoload.php';

use App\Controller\{EquipementController, ErreurController};
use App\Core\{Database, Router};
use App\Repository\EquipementRepository;

// 1. Préparer : lire le .env, ouvrir la connexion à la base
Dotenv\Dotenv::createImmutable(dirname(__DIR__))->load();
try {
    $pdo = Database::connexion();
} catch (PDOException $e) {
    exit('Connexion à la base impossible : ' . htmlspecialchars($e->getMessage()));
}

// 2. La table des routes : « méthode + chemin » → [contrôleur, méthode à appeler]
$router = new Router();
$router->get('/', [EquipementController::class, 'index']);
$router->get('/equipements', [EquipementController::class, 'index']);
$router->get('/equipements/nouveau', [EquipementController::class, 'create']);
$router->post('/equipements', [EquipementController::class, 'store']);
$router->get('/equipements/{id}', [EquipementController::class, 'show']);

// 3. La fabrique : comment créer chaque contrôleur, avec le repository dont il a besoin.
//    « use ($pdo) » permet à la fonction d'utiliser la variable $pdo créée plus haut.
$fabrique = function (string $classe) use ($pdo): object {
    return match ($classe) {
        EquipementController::class => new EquipementController(new EquipementRepository($pdo)),
    };
};

// 4. Trouver la route et appeler le contrôleur. Aucune route : page 404.
$trouvee = $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $fabrique);
if (!$trouvee) {
    (new ErreurController())->introuvable();
}
