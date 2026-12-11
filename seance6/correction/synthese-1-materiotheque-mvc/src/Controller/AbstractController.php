<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Csrf;

// Le parent de tous les contrôleurs : render(), rediriger() et verifierCsrf()
abstract class AbstractController
{
    /**
     * Afficher une vue à l'intérieur du layout.
     *   $vue     : le fichier dans templates/, sans « .php » (ex. 'equipement/index')
     *   $donnees : les variables à donner à la vue (ex. ['equipements' => $liste])
     *   $code    : le code HTTP (200 = tout va bien, 404 = introuvable, 422 = saisie refusée)
     */
    protected function render(string $vue, array $donnees = [], int $code = 200): void
    {
        http_response_code($code);

        // Deux variables disponibles dans toutes les vues et dans le layout
        $flash = $_SESSION['flash'] ?? null;   // le message à afficher une seule fois…
        unset($_SESSION['flash']);             // … on l'efface donc tout de suite
        $csrf = Csrf::jeton();                 // le jeton à recopier dans chaque formulaire

        extract($donnees);

        ob_start();
        require __DIR__ . '/../../templates/' . $vue . '.php';
        $contenu = ob_get_clean();

        require __DIR__ . '/../../templates/layout.php';
    }

    // Envoyer le navigateur vers une autre adresse (le R de Post/Redirect/Get),
    // avec un message « flash » qui s'affichera sur la page suivante
    protected function rediriger(string $chemin, ?string $message = null): void
    {
        if ($message !== null) {
            $_SESSION['flash'] = $message;
        }
        header('Location: ' . $chemin);   // code 302 : « allez plutôt voir à cette adresse »
        exit;                             // on s'arrête : rien d'autre ne doit être envoyé
    }

    // Tout arrêter si le formulaire ne contient pas le bon jeton
    protected function verifierCsrf(): void
    {
        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            http_response_code(403);      // 403 : « interdit »
            exit('Formulaire expiré ou invalide : rechargez la page et recommencez.');
        }
    }
}
