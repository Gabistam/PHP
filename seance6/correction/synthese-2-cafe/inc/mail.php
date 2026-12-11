<?php
declare(strict_types=1);

/**
 * Envoyer un mail en texte simple. Renvoie true si le mail a été accepté pour l'envoi.
 *   $a          : le destinataire
 *   $sujet      : le sujet (les accents sont encodés ici)
 *   $texte      : le corps du message
 *   $repondreA  : l'adresse à qui « Répondre » écrira (facultatif)
 */
function envoyerMail(string $a, string $sujet, string $texte, ?string $repondreA = null): bool
{
    // Les en-têtes : des lignes « Nom: valeur » placées avant le message
    $entetes = [
        'From' => CAFE_EXPEDITEUR,                        // toujours une adresse du site, jamais celle du visiteur
        'Content-Type' => 'text/plain; charset=UTF-8',    // du texte simple, avec des accents
    ];
    if ($repondreA !== null) {
        $entetes['Reply-To'] = $repondreA;   // vérifiée avant par filter_var : elle ne peut pas contenir de retour à la ligne
    }

    // mb_encode_mimeheader() : un sujet avec des accents doit être encodé pour voyager dans les en-têtes
    return mail($a, mb_encode_mimeheader($sujet, 'UTF-8'), $texte, $entetes);
}
