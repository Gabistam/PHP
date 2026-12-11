<?php
declare(strict_types=1);

namespace App\Core;

// Le jeton anti-CSRF : un secret par visiteur, rangé dans sa session,
// recopié dans chaque formulaire (champ caché), puis vérifié à la réception.
class Csrf
{
    // Le jeton de ce visiteur ; il est créé la première fois qu'on en a besoin
    public static function jeton(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));   // 64 caractères impossibles à deviner
        }
        return $_SESSION['csrf'];
    }

    // Le jeton reçu avec le formulaire est-il le bon ?
    public static function verifier(?string $recu): bool
    {
        $attendu = $_SESSION['csrf'] ?? '';

        // Refuser si la session n'a pas de jeton, ou si rien n'est reçu :
        // sinon une chaîne vide comparée à une chaîne vide passerait
        if ($attendu === '' || $recu === null || $recu === '') {
            return false;
        }
        return hash_equals($attendu, $recu);   // comparaison prévue pour les secrets
    }
}
