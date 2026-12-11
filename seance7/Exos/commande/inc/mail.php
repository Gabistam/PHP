<?php
declare(strict_types=1);

/*
 * inc/mail.php : une seule fonction, envoyerMailHtml(), pour envoyer un mail écrit en HTML.
 * En local, mail() confie le mail à Mailpit, qui le garde et l'affiche (http://localhost:8025) :
 * rien ne part vraiment, on peut tester avec de fausses adresses.
 */

// L'expéditeur des mails du site : à adapter d'un projet à l'autre
const EXPEDITEUR_NOM = 'Cafétéria du campus';
const EXPEDITEUR_ADRESSE = 'cafeteria@campus.test';

/**
 * Envoyer un mail en HTML. Renvoie true si le mail a été accepté pour l'envoi.
 *
 * true ne garantit pas que le mail arrivera : seulement que le serveur de mail l'a pris en charge.
 */
function envoyerMailHtml(string $a, string $sujet, string $html): bool
{
    // Les en-têtes : des informations sur le mail, placées avant son contenu
    $entetes = [
        // Un en-tête de mail n'accepte que l'ASCII (pas d'accents) : le nom accentué est encodé,
        // comme le sujet. « Cafétéria » devient =?UTF-8?B?…?=, que la messagerie réaffiche en clair.
        'From' => mb_encode_mimeheader(EXPEDITEUR_NOM, 'UTF-8') . ' <' . EXPEDITEUR_ADRESSE . '>',
        // MIME-Version : obligatoire dès que le mail précise son format avec Content-Type
        'MIME-Version' => '1.0',
        // text/html au lieu de text/plain : la messagerie affiche le contenu comme une page HTML.
        // C'est la seule vraie différence avec le mail texte de la séance 6.
        'Content-Type' => 'text/html; charset=UTF-8',
    ];
    // mail(destinataire, sujet, contenu, en-têtes).
    // Les en-têtes en TABLEAU : PHP 8 refuse alors un retour à la ligne caché dans une valeur,
    // qui permettrait d'ajouter des en-têtes pirates (Bcc: …).
    return mail($a, mb_encode_mimeheader($sujet, 'UTF-8'), $html, $entetes);
}