<?php
declare(strict_types=1);

namespace App\Controller;

class ErreurController extends AbstractController
{
    // Appelée par le front controller quand aucune route ne correspond
    public function introuvable(): void
    {
        $this->render('erreur/404', ['titre' => 'Page introuvable'], 404);
    }
}
