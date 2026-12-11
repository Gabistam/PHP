// Sans Composer : notre chargeur de classes (il charge aussi helpers.php)
require __DIR__ . '/../src/autoload.php';

use App\Controller\{EquipementController, ErreurController};
use App\Core\{Database, Router};
use App\Repository\EquipementRepository;

// 1. Préparer : lire le .env (sans phpdotenv), ouvrir la connexion à la base
chargerEnv(dirname(__DIR__) . '/.env');